<?php
namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Coupon};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('cart')->with('error', 'Cart is empty!');

        $addresses = auth()->user()->addresses;
        $subtotal  = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        return view('frontend.checkout', compact('cart', 'addresses', 'subtotal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name'   => 'required|string',
            'phone'       => 'required|string',
            'address'     => 'required|string',
            'city'        => 'required|string',
            'state'       => 'required|string',
            'postal_code' => 'required|string',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('cart');

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping = $subtotal >= 100 ? 0 : 10; // Free shipping over $100
        $tax      = $subtotal * 0.08;
        $total    = $subtotal + $shipping + $tax;

        // Apply coupon
        $discount = 0;
        $coupon   = null;
        if ($request->coupon_code) {
            $coupon = Coupon::where('code', $request->coupon_code)
                ->where('is_active', true)
                ->first();
            if ($coupon) {
                $discount = $coupon->type === 'percentage'
                    ? ($subtotal * $coupon->value / 100)
                    : $coupon->value;
                $total -= $discount;
                $coupon->increment('used_count');
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id'              => auth()->id(),
                'subtotal'             => $subtotal,
                'discount'             => $discount,
                'shipping'             => $shipping,
                'tax'                  => $tax,
                'total'                => $total,
                'coupon_id'            => $coupon?->id,
                'payment_method'       => $request->payment_method ?? 'stripe',
                'shipping_name'        => $request->full_name,
                'shipping_phone'       => $request->phone,
                'shipping_address'     => $request->address,
                'shipping_city'        => $request->city,
                'shipping_state'       => $request->state,
                'shipping_postal_code' => $request->postal_code,
                'shipping_country'     => $request->country ?? 'US',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'size'         => $item['size'],
                    'color'        => $item['color'],
                    'quantity'     => $item['quantity'],
                    'price'        => $item['price'],
                    'total'        => $item['price'] * $item['quantity'],
                ]);

                // Reduce stock
                \App\Models\Product::find($item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order placed successfully! Order #' . $order->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}

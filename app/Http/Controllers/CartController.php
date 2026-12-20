<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private const MAX_QTY = 20;

    /** Keranjang disimpan di session: [product_id => jumlah] */
    private function cart(): array
    {
        return session('cart', []);
    }

    /** Daftar item keranjang beserta subtotal; produk yang sudah tidak tersedia dibuang. */
    private function lines(array $cart): array
    {
        $products = Product::with('category')->available()->whereIn('id', array_keys($cart))->get();

        return $products->map(fn (Product $p) => [
            'product' => $p,
            'qty' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ])->all();
    }

    public function index()
    {
        $lines = $this->lines($this->cart());

        return view('cart.index', ['lines' => $lines, 'total' => array_sum(array_column($lines, 'subtotal'))]);
    }

    public function add(Product $product)
    {
        abort_unless($product->is_available, 404);

        $cart = $this->cart();
        $cart[$product->id] = min(self::MAX_QTY, ($cart[$product->id] ?? 0) + 1);
        session(['cart' => $cart]);

        return back()->with('status', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:'.self::MAX_QTY]]);

        $cart = $this->cart();
        if ((int) $data['qty'] === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = (int) $data['qty'];
        }
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        $cart = $this->cart();
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('status', "{$product->name} dihapus dari keranjang.");
    }

    public function checkout(Request $request)
    {
        $lines = $this->lines($this->cart());

        if ($lines === []) {
            return redirect()->route('menu')->with('error', 'Keranjang masih kosong.');
        }

        // Harga selalu diambil dari database saat checkout, bukan dari browser.
        $order = DB::transaction(function () use ($request, $lines) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'customer_name' => $request->user()->name,
                'total' => array_sum(array_column($lines, 'subtotal')),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'quantity' => $line['qty'],
                    'subtotal' => $line['subtotal'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan berhasil dibuat. Terima kasih!');
    }
}

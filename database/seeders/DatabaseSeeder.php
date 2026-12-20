<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Aman dijalankan berulang kali: akun, kategori, dan produk memakai firstOrCreate,
     * data demo pesanan hanya dibuat jika tabel pesanan masih kosong.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedMenu();
        $this->seedDemoOrders();
    }

    private function seedUsers(): void
    {
        // Akun admin default. Segera ganti password-nya setelah web dipublikasikan.
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrator',
            'email' => 'admin@studiosangrai.test',
            'password' => 'admin123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // Akun customer contoh (untuk uji coba login dan data laporan demo)
        foreach ([['budi', 'Budi Santoso'], ['sari', 'Sari Wulandari'], ['andi', 'Andi Pratama']] as [$username, $name]) {
            User::firstOrCreate(['username' => $username], [
                'name' => $name,
                'email' => "{$username}@example.test",
                'password' => 'customer123',
                'role' => User::ROLE_CUSTOMER,
                'is_active' => true,
            ]);
        }
    }

    private function seedMenu(): void
    {
        $kopi = Category::firstOrCreate(['slug' => 'kopi'], ['name' => 'Kopi']);
        $nonkopi = Category::firstOrCreate(['slug' => 'nonkopi'], ['name' => 'Non-kopi']);

        $featured = ['Es Kopi Susu', 'Kopi Gula Aren', 'Manual Brew (V60 / Japanese)'];

        $menu = [
            // [kategori, nama, harga, deskripsi, tag]
            [$kopi, 'Espresso', 18000, 'Satu shot pekat dengan crema tebal. Dasar dari semua minuman kopi kami.', null],
            [$kopi, 'Americano', 20000, 'Espresso dengan air panas. Ringan, bersih, dan mudah dinikmati lama.', null],
            [$kopi, 'Iced Americano', 22000, 'Espresso di atas air dingin dan es batu. Segar dan tidak manis.', null],
            [$kopi, 'Es Kopi Susu', 23000, 'Espresso, susu segar, dan es batu. Pilihan paling aman untuk yang baru mencoba.', null],
            [$kopi, 'Kopi Gula Aren', 24000, 'Kopi susu dengan gula aren cair. Manisnya hangat dan tidak menusuk.', 'Favorit'],
            [$kopi, 'Cappuccino', 25000, 'Espresso, susu panas, dan lapisan busa tebal yang lembut.', null],
            [$kopi, 'Café Latte', 25000, 'Espresso dengan susu banyak. Lembut, creamy, dan menenangkan.', null],
            [$kopi, 'Flat White', 26000, 'Espresso dengan susu mikrofoam tipis. Rasa kopinya lebih terasa daripada latte.', null],
            [$kopi, 'Iced Latte', 26000, 'Latte dingin dengan es batu. Susu dan kopi seimbang.', null],
            [$kopi, 'Mochaccino', 27000, 'Espresso, cokelat, dan susu. Manis cokelat dengan pahit kopi di belakangnya.', null],
            [$kopi, 'Caramel Macchiato', 28000, 'Susu, espresso, dan siraman karamel. Manis dan berlapis.', null],
            [$kopi, 'Hazelnut / Vanilla Latte', 28000, 'Latte dengan sirup hazelnut atau vanilla. Pilih satu saat memesan.', null],
            [$kopi, 'Affogato', 28000, 'Es krim vanilla disiram espresso panas. Dessert sekaligus kopi.', null],
            [$kopi, 'Cold Brew', 30000, 'Diseduh dingin dalam waktu lama. Halus, rendah asam, dan manis alami.', null],
            [$kopi, 'Manual Brew (V60 / Japanese)', 30000, 'Diseduh manual per cangkir, V60 atau Japanese. Cocok untuk menikmati karakter biji.', null],

            [$nonkopi, 'Mineral Water', 10000, 'Air mineral dingin atau suhu ruang.', null],
            [$nonkopi, 'Lemon Tea (Hot / Iced)', 18000, 'Teh dengan perasan lemon. Pilih panas atau dingin.', null],
            [$nonkopi, 'Lychee Tea', 22000, 'Teh dingin dengan rasa leci yang manis dan wangi.', null],
            [$nonkopi, 'Chocolate Latte', 25000, 'Cokelat pekat dengan susu. Manis, hangat, dan tanpa kopi.', null],
            [$nonkopi, 'Taro Latte', 26000, 'Susu dengan keladi ungu. Creamy dengan rasa manis yang lembut.', null],
            [$nonkopi, 'Red Velvet Latte', 26000, 'Susu rasa red velvet berwarna merah pekat, manis dan lembut.', null],
            [$nonkopi, 'Cookies & Cream', 27000, 'Susu dingin dengan remah biskuit cokelat. Tebal dan manis.', null],
            [$nonkopi, 'Matcha Latte', 28000, 'Matcha dengan susu. Sedikit pahit, hijau, dan menenangkan.', null],
            [$nonkopi, 'Peach / Strawberry Mojito', 28000, 'Soda segar dengan mint dan buah. Pilih peach atau strawberry.', null],
        ];

        foreach ($menu as [$category, $name, $price, $description, $tag]) {
            Product::firstOrCreate(['name' => $name], [
                'category_id' => $category->id,
                'description' => $description,
                'price' => $price,
                'tag' => $tag,
                'is_featured' => in_array($name, $featured, true),
                'is_available' => true,
            ]);
        }
    }

    /** Pesanan contoh 30 hari terakhir supaya halaman laporan penjualan langsung terisi. */
    private function seedDemoOrders(): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $customers = User::where('role', User::ROLE_CUSTOMER)->get();
        $products = Product::all();
        if ($customers->isEmpty() || $products->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($customers, $products) {
            for ($day = 29; $day >= 0; $day--) {
                foreach (range(1, random_int(1, 4)) as $i) {
                    $customer = $customers->random();
                    $at = now()->subDays($day)->setTime(random_int(9, 21), random_int(0, 59));

                    $order = new Order([
                        'user_id' => $customer->id,
                        'customer_name' => $customer->name,
                        'total' => 0,
                    ]);
                    // created_at tidak mass-assignable, jadi diisi langsung agar tanggal demo tersebar
                    $order->created_at = $at;
                    $order->updated_at = $at;
                    $order->save();

                    $total = 0;
                    foreach ($products->random(random_int(1, 3)) as $product) {
                        $qty = random_int(1, 3);
                        $order->items()->create([
                            'product_id' => $product->id,
                            'product_name' => $product->name,
                            'price' => $product->price,
                            'quantity' => $qty,
                            'subtotal' => $product->price * $qty,
                        ]);
                        $total += $product->price * $qty;
                    }
                    $order->update(['total' => $total]);
                }
            }
        });
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoffeeShopTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create(['username' => 'boss']);
    }

    private function customer(): User
    {
        return User::factory()->create(['username' => 'pelanggan1']);
    }

    // ---------- Halaman publik & tombol login ----------

    public function test_public_pages_render_and_guest_sees_login_button(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/menu', '/cerita', '/kontak', '/masuk', '/daftar'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/')->assertSee('Masuk')->assertSee('Es Kopi Susu')->assertSee(route('login'), false);
        $this->get('/menu')->assertSee('Kopi Gula Aren')->assertSee('Rp 24.000');
    }

    public function test_hidden_products_are_not_shown_on_menu(): void
    {
        $this->seed(DatabaseSeeder::class);
        Product::where('name', 'Espresso')->update(['is_available' => false]);

        $this->get('/menu')->assertDontSee('Satu shot pekat');
    }

    // ---------- Login & pembeda peran ----------

    public function test_default_admin_can_login_with_username_and_goes_to_admin_panel(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/masuk', ['login' => 'admin', 'password' => 'admin123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_customer_login_goes_home_and_cannot_open_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/masuk', ['login' => 'budi', 'password' => 'customer123'])->assertRedirect(route('home'));
        $this->get('/admin')->assertForbidden();
        $this->get('/admin/produk')->assertForbidden();
        $this->get('/admin/akun')->assertForbidden();
        $this->get('/admin/laporan')->assertForbidden();
    }

    public function test_login_by_email_and_wrong_password_and_inactive_account(): void
    {
        $user = User::factory()->create(['email' => 'a@b.test', 'password' => 'rahasia123']);

        $this->post('/masuk', ['login' => 'A@B.test', 'password' => 'rahasia123'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
        $this->post('/keluar')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/masuk', ['login' => 'a@b.test', 'password' => 'salah'])->assertSessionHasErrors('login');
        $this->assertGuest();

        $user->update(['is_active' => false]);
        $this->post('/masuk', ['login' => 'a@b.test', 'password' => 'rahasia123'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_for_protected_pages(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/keranjang')->assertRedirect(route('login'));
        $this->get('/pesanan')->assertRedirect(route('login'));
    }

    public function test_register_always_creates_customer_even_if_role_is_sent(): void
    {
        $this->post('/daftar', [
            'name' => 'Rina', 'username' => 'Rina_1', 'email' => 'Rina@Example.com',
            'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin',
        ])->assertRedirect(route('home'));

        $user = User::where('username', 'rina_1')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertSame('rina@example.com', $user->email);
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validation(): void
    {
        $this->customer();
        $this->post('/daftar', ['name' => '', 'username' => 'pelanggan1', 'email' => 'x', 'password' => '123', 'password_confirmation' => '1'])
            ->assertSessionHasErrors(['name', 'username', 'email', 'password']);
    }

    // ---------- Customer: keranjang & pesanan ----------

    public function test_customer_can_add_to_cart_checkout_and_see_order(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::where('username', 'budi')->first();
        $espresso = Product::where('name', 'Espresso')->first();
        $latte = Product::where('name', 'Café Latte')->first();
        Order::query()->delete();

        $this->actingAs($user);
        $this->post(route('cart.add', $espresso))->assertRedirect();
        $this->post(route('cart.add', $espresso));
        $this->post(route('cart.add', $latte));
        $this->get('/keranjang')->assertOk()->assertSee('Espresso')->assertSee('Rp 61.000'); // 2x18000 + 25000

        $this->patch(route('cart.update', $latte), ['qty' => 3]);
        $this->get('/keranjang')->assertSee('Rp 111.000');

        $this->post(route('cart.checkout'))->assertRedirect();
        $order = Order::with('items')->firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(111000, $order->total);
        $this->assertCount(2, $order->items);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Café Latte');
        $this->get('/pesanan')->assertOk()->assertSee('#'.$order->id);
        $this->assertEmpty(session('cart', []));
    }

    public function test_customer_cannot_see_other_customers_order_and_empty_checkout_is_rejected(): void
    {
        $other = $this->customer();
        $order = Order::create(['user_id' => $other->id, 'customer_name' => $other->name, 'total' => 1000]);

        $me = User::factory()->create();
        $this->actingAs($me)->get(route('orders.show', $order))->assertNotFound();
        $this->post(route('cart.checkout'))->assertRedirect(route('menu'))->assertSessionHas('error');
    }

    public function test_admin_cannot_use_cart(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs($this->admin())->get('/keranjang')->assertForbidden();
    }

    // ---------- Admin: kategori ----------

    public function test_admin_manages_categories(): void
    {
        $this->actingAs($this->admin());

        $this->post(route('admin.categories.store'), ['name' => 'Makanan Ringan'])->assertRedirect();
        $cat = Category::where('slug', 'makanan-ringan')->firstOrFail();
        $this->get('/admin/kategori')->assertOk()->assertSee('Makanan Ringan');

        $this->post(route('admin.categories.store'), ['name' => 'Makanan Ringan'])->assertSessionHasErrors('name');
        $this->post(route('admin.categories.store'), ['name' => 'Makanan-Ringan'])->assertSessionHasErrors('name'); // slug bentrok

        $this->put(route('admin.categories.update', $cat), ['name' => 'Snack'])->assertRedirect();
        $this->assertSame('snack', $cat->fresh()->slug);

        $this->delete(route('admin.categories.destroy', $cat))->assertRedirect();
        $this->assertModelMissing($cat);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs($this->admin());
        $kopi = Category::where('slug', 'kopi')->first();

        $this->delete(route('admin.categories.destroy', $kopi))->assertSessionHas('error');
        $this->assertModelExists($kopi);
    }

    // ---------- Admin: produk ----------

    public function test_admin_manages_products(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs($this->admin());
        $cat = Category::where('slug', 'kopi')->first();

        $this->get('/admin/produk')->assertOk()->assertSee('Espresso');
        $this->get('/admin/produk/create')->assertOk();

        $this->post(route('admin.products.store'), [
            'category_id' => $cat->id, 'name' => 'Kopi Tubruk', 'description' => 'Klasik.', 'price' => 15000,
            'tag' => 'Baru', 'is_available' => 1, 'is_featured' => 0,
        ])->assertRedirect(route('admin.products.index'));

        $p = Product::where('name', 'Kopi Tubruk')->firstOrFail();
        $this->assertSame(15000, $p->price);
        $this->assertTrue($p->is_available);
        $this->get('/menu')->assertSee('Kopi Tubruk');

        $this->get(route('admin.products.edit', $p))->assertOk()->assertSee('Kopi Tubruk');
        $this->put(route('admin.products.update', $p), [
            'category_id' => $cat->id, 'name' => 'Kopi Tubruk', 'price' => 17000, 'tag' => '', 'is_available' => 0,
        ])->assertRedirect();
        $p->refresh();
        $this->assertSame(17000, $p->price);
        $this->assertNull($p->tag);
        $this->assertFalse($p->is_available);
        $this->get('/menu')->assertDontSee('Kopi Tubruk');

        $this->post(route('admin.products.store'), ['category_id' => 999, 'name' => '', 'price' => -5])
            ->assertSessionHasErrors(['category_id', 'name', 'price']);

        $this->get('/admin/produk?q=tubruk')->assertSee('Kopi Tubruk')->assertDontSee('Espresso');

        $this->delete(route('admin.products.destroy', $p))->assertRedirect();
        $this->assertModelMissing($p);
    }

    public function test_deleting_product_keeps_sales_history(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs($this->admin());
        Order::query()->delete();
        $buyer = User::where('username', 'budi')->first();
        $p = Product::where('name', 'Espresso')->first();
        $order = Order::create(['user_id' => $buyer->id, 'customer_name' => $buyer->name, 'total' => 18000]);
        $order->items()->create(['product_id' => $p->id, 'product_name' => 'Espresso', 'price' => 18000, 'quantity' => 1, 'subtotal' => 18000]);

        $this->delete(route('admin.products.destroy', $p))->assertRedirect();
        $this->assertSame('Espresso', $order->items()->first()->product_name);
        $this->get('/admin/laporan')->assertOk()->assertSee('Espresso');
    }

    // ---------- Admin: laporan ----------

    public function test_sales_report_totals_and_date_filter(): void
    {
        $this->actingAs($this->admin());
        $u = $this->customer();

        $make = function (int $daysAgo, int $total, int $qty) use ($u) {
            $at = now()->subDays($daysAgo);
            $o = new Order(['user_id' => $u->id, 'customer_name' => $u->name, 'total' => $total]);
            $o->created_at = $at;
            $o->updated_at = $at;
            $o->save();
            $o->items()->create(['product_name' => 'Espresso', 'price' => intdiv($total, $qty), 'quantity' => $qty, 'subtotal' => $total]);
        };
        $make(1, 36000, 2);
        $make(2, 18000, 1);
        $make(60, 500000, 5); // di luar 30 hari terakhir

        $this->get('/admin/laporan')->assertOk()
            ->assertSee('Rp 54.000')      // total 30 hari
            ->assertSee('Rp 27.000')      // rata-rata
            ->assertDontSee('Rp 554.000');

        $from = now()->subDays(61)->toDateString();
        $this->get('/admin/laporan?dari='.$from.'&sampai='.now()->toDateString())->assertSee('Rp 554.000');

        $this->get('/admin/laporan?dari=2026-12-10&sampai=2026-12-01')->assertSessionHasErrors('sampai');
    }

    public function test_dashboard_renders_with_demo_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('username', 'admin')->first())->get('/admin')->assertOk()->assertSee('Pesanan terbaru');
        $this->get('/admin/laporan')->assertOk()->assertSee('Produk terlaris');
    }

    // ---------- Admin: akun ----------

    public function test_admin_manages_accounts(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->get('/admin/akun')->assertOk()->assertSee('boss');
        $this->get('/admin/akun/create')->assertOk();

        $this->post(route('admin.users.store'), [
            'name' => 'Kasir Satu', 'username' => 'Kasir1', 'email' => 'kasir@x.test', 'password' => 'kasirkasir', 'role' => 'admin', 'is_active' => 1,
        ])->assertRedirect(route('admin.users.index'));
        $kasir = User::where('username', 'kasir1')->firstOrFail();
        $this->assertTrue($kasir->isAdmin());

        // ubah peran + reset password
        $this->put(route('admin.users.update', $kasir), [
            'name' => 'Kasir Satu', 'username' => 'kasir1', 'email' => 'kasir@x.test', 'password' => 'passwordbaru', 'role' => 'customer', 'is_active' => 1,
        ])->assertRedirect();
        $kasir->refresh();
        $this->assertSame('customer', $kasir->role);
        $this->assertTrue(\Hash::check('passwordbaru', $kasir->password));

        // password kosong = tidak berubah
        $hash = $kasir->password;
        $this->put(route('admin.users.update', $kasir), ['name' => 'Kasir 1', 'username' => 'kasir1', 'email' => 'kasir@x.test', 'password' => '', 'role' => 'customer', 'is_active' => 1]);
        $this->assertSame($hash, $kasir->fresh()->password);

        $this->put(route('admin.users.update', $kasir), ['name' => 'X', 'username' => 'boss', 'email' => 'kasir@x.test', 'role' => 'customer'])->assertSessionHasErrors('username');

        $this->delete(route('admin.users.destroy', $kasir))->assertRedirect();
        $this->assertModelMissing($kasir);
    }

    public function test_admin_cannot_delete_or_demote_self_and_last_admin_is_protected(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');
        $this->assertModelExists($admin);

        $this->put(route('admin.users.update', $admin), ['name' => $admin->name, 'username' => 'boss', 'email' => $admin->email, 'role' => 'customer', 'is_active' => 1])
            ->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->isAdmin());

        $this->put(route('admin.users.update', $admin), ['name' => $admin->name, 'username' => 'boss', 'email' => $admin->email, 'role' => 'admin', 'is_active' => 0])
            ->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->is_active);

        // admin kedua dibuat -> admin kedua tidak boleh dihapus jika ia satu-satunya selain... (admin pertama masih ada, boleh)
        $second = User::factory()->admin()->create();
        $this->delete(route('admin.users.destroy', $second))->assertSessionHas('status');
    }

    public function test_deleting_customer_keeps_their_orders(): void
    {
        $this->actingAs($this->admin());
        $u = $this->customer();
        $order = Order::create(['user_id' => $u->id, 'customer_name' => 'Pelanggan Satu', 'total' => 5000]);

        $this->delete(route('admin.users.destroy', $u))->assertRedirect();
        $order->refresh();
        $this->assertNull($order->user_id);
        $this->assertSame('Pelanggan Satu', $order->customer_name);
    }

    public function test_demo_orders_are_spread_over_30_days(): void
    {
        $this->seed(DatabaseSeeder::class);

        $days = Order::get()->map(fn ($o) => $o->created_at->toDateString())->unique()->count();
        $this->assertGreaterThanOrEqual(25, $days);
    }

    public function test_seeder_is_idempotent_and_keeps_changed_admin_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        User::where('username', 'admin')->first()->update(['password' => 'gantibaru123']);
        $orders = Order::count();

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('username', 'admin')->count());
        $this->assertSame(24, Product::count());
        $this->assertSame($orders, Order::count());
        $this->assertTrue(\Hash::check('gantibaru123', User::where('username', 'admin')->first()->password));
    }
}

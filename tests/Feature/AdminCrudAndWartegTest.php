<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use App\Models\Warteg;
use Database\Seeders\FoodSeeder;
use Database\Seeders\WartegSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudAndWartegTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->seed([FoodSeeder::class, WartegSeeder::class]);
    }

    private function admin(): User
    {
        return (new User)->forceFill(['name' => 'admin', 'email' => 'a@a.test', 'password' => 'pass', 'is_admin' => true]);
    }

    public function test_non_admin_user_is_refused(): void
    {
        $user = User::create(['name' => 'budi', 'email' => 'b@b.test', 'password' => 'secret']);

        $this->post('/admin/login', ['username' => 'budi', 'password' => 'secret'])->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->actingAs($user)->get('/admin/menu')->assertForbidden();
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_log_in(): void
    {
        $this->admin()->save();
        $this->post('/admin/login', ['username' => 'admin', 'password' => 'pass'])->assertRedirect(route('admin.orders'));
    }

    public function test_menu_text_and_featured_come_from_database(): void
    {
        // Demo data stays: featured items and descriptions are seeded and editable.
        $this->get('/menu/tempe-orek')->assertOk()->assertSee('Orek Tempe')->assertSee('Tempe iris dengan kecap manis');
        $this->get('/')->assertOk()->assertSee('Nasi Ayam Goreng')->assertSee('Telur Balado');

        Food::where('slug', 'tempe-orek')->update(['name' => 'Tempe Orek Spesial', 'description' => 'Baru.']);
        Food::where('slug', 'telur-balado')->update(['featured' => false]);
        Food::where('slug', 'rendang-daging')->update(['featured' => true]);

        $this->get('/menu/tempe-orek')->assertSee('Tempe Orek Spesial')->assertSee('Baru.')->assertDontSee('Tempe iris');
        $this->get('/')->assertSee('Rendang Daging')->assertDontSee('Telur Balado');
    }

    public function test_cart_quantity_is_capped(): void
    {
        $this->post('/piring/tambah/tempe-orek', ['quantity' => 30])->assertSessionHas('status');
        $this->post('/piring/tambah/tempe-orek')->assertSessionHas('error');
        $this->assertSame(30, session('plate.items')['tempe-orek']);
    }

    public function test_history_keeps_name_after_menu_is_deleted(): void
    {
        $this->post('/piring/tambah/tahu-isi');
        $this->post('/piring/warteg', ['warteg_id' => Warteg::first()->id]);
        $this->post('/piring/pesan', ['name' => 'Budi', 'phone' => '08123456789']);

        Food::where('slug', 'tahu-isi')->delete();
        $this->get('/profil/riwayat')->assertOk()->assertSee('Tahu Isi');
    }

    public function test_quiz_result_without_quiz_redirects(): void
    {
        $this->get('/kuesioner/hasil')->assertRedirect(route('quiz.show'));
    }

    private function foodPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayam Penyet', 'cat' => 'hewani', 'price' => 13000, 'taste' => 'pedas',
            'spicy' => 2, 'kcal' => 300, 'veg' => '0',
        ], array_fill_keys(Food::NUTRIENTS, 1), $overrides);
    }

    public function test_guest_cannot_reach_admin_crud(): void
    {
        $this->get('/admin/menu')->assertRedirect(route('admin.login'));
        $this->get('/admin/warteg')->assertRedirect(route('admin.login'));
        $this->delete('/admin/menu/1')->assertRedirect(route('admin.login'));
        $this->assertDatabaseHas('foods', ['id' => 1]);
    }

    public function test_admin_food_crud(): void
    {
        $this->actingAs(tap($this->admin())->save());

        $this->get('/admin/menu')->assertOk()->assertSee('Orek Tempe')->assertSee('Unggulan');
        $this->get('/admin/menu/create')->assertOk();

        $this->post('/admin/menu', $this->foodPayload(['santan' => '1']))->assertRedirect('/admin/menu');
        $food = Food::where('slug', 'ayam-penyet')->firstOrFail();
        $this->assertTrue($food->santan);
        $this->assertFalse($food->veg);

        // Duplicate name is rejected.
        $this->post('/admin/menu', $this->foodPayload())->assertSessionHasErrors('name');

        $this->get("/admin/menu/{$food->id}/edit")->assertOk()->assertSee('Ayam Penyet');
        $this->put("/admin/menu/{$food->id}", $this->foodPayload(['name' => 'Ayam Penyet Super', 'price' => 15000]))
            ->assertRedirect('/admin/menu');
        $food->refresh();
        $this->assertSame('Ayam Penyet Super', $food->name);
        $this->assertSame('ayam-penyet', $food->slug, 'slug must stay stable');
        $this->assertFalse($food->santan, 'unchecked box must clear the flag');

        $this->get('/menu/ayam-penyet')->assertOk()->assertSee('Ayam Penyet Super');

        $this->delete("/admin/menu/{$food->id}")->assertRedirect('/admin/menu');
        $this->assertModelMissing($food);
    }

    public function test_admin_warteg_crud(): void
    {
        $this->actingAs(tap($this->admin())->save());

        $this->get('/admin/warteg')->assertOk()->assertSee('Warteg Saji Rasa');

        $this->post('/admin/warteg', [
            'name' => 'Warteg Baru', 'area' => 'Kebon Jeruk', 'latitude' => -6.19, 'longitude' => 106.77, 'is_open' => '1',
        ])->assertRedirect('/admin/warteg');
        $w = Warteg::where('name', 'Warteg Baru')->firstOrFail();
        $this->assertTrue($w->is_open);

        $this->post('/admin/warteg', ['name' => 'X', 'area' => 'Y', 'latitude' => 200, 'longitude' => 0])
            ->assertSessionHasErrors('latitude');

        $this->put("/admin/warteg/{$w->id}", [
            'name' => 'Warteg Baru', 'area' => 'Kebon Jeruk', 'latitude' => -6.19, 'longitude' => 106.77,
        ])->assertRedirect('/admin/warteg');
        $this->assertFalse($w->fresh()->is_open);
        $this->get('/admin/warteg'); // consume the flash message
        $this->get('/warteg')->assertOk()->assertDontSee('Warteg Baru')->assertSee('Warteg Saji Rasa');

        $this->delete("/admin/warteg/{$w->id}")->assertRedirect('/admin/warteg');
        $this->assertModelMissing($w);
    }

    public function test_cart_requires_warteg_and_order_records_it(): void
    {
        $this->post('/piring/tambah/tempe-orek')->assertRedirect();

        $this->get('/piring')->assertOk()->assertSee('Pilih Warteg Terdekat')->assertSee('Warteg Dapur Pagi');

        // Checkout is blocked until a warteg is chosen.
        $this->get('/piring/checkout')->assertRedirect(route('plate.show'));

        $closed = Warteg::create(['name' => 'Tutup', 'area' => 'A', 'latitude' => 0, 'longitude' => 0, 'is_open' => false]);
        $this->post('/piring/warteg', ['warteg_id' => $closed->id])->assertSessionHasErrors('warteg_id');

        $w = Warteg::where('name', 'Warteg Dapur Pagi')->firstOrFail();
        $this->post('/piring/warteg', ['warteg_id' => $w->id])->assertSessionHasNoErrors();
        $this->get('/piring/checkout')->assertOk()->assertSee('Warteg Dapur Pagi');

        $this->post('/piring/pesan', ['name' => 'Budi', 'phone' => '08123456789'])
            ->assertRedirect(route('plate.confirmation'));
        $this->get('/piring/konfirmasi')->assertOk()->assertSee('Warteg Dapur Pagi');

        $order = Order::firstOrFail();
        $this->assertSame($w->id, $order->warteg_id);
        $this->assertSame('Warteg Dapur Pagi', $order->warteg_name);

        // Deleting the warteg keeps the order and its name snapshot.
        $w->delete();
        $order->refresh();
        $this->assertNull($order->warteg_id);
        $this->assertSame('Warteg Dapur Pagi', $order->warteg_name);
    }
}

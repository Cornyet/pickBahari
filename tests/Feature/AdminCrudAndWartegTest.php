<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use App\Models\Warteg;
use App\Support\BranchCatalog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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

    private function admin(?Warteg $warteg = null): User
    {
        return (new User)->forceFill(['name' => 'admin', 'email' => 'a@a.test', 'password' => 'pass', 'is_admin' => true, 'warteg_id' => ($warteg ?? Warteg::firstOrFail())->id]);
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
        $this->withSession(['plate.warteg' => Warteg::first()->id]);
        $this->post('/piring/tambah/tempe-orek', ['quantity' => 30])->assertSessionHas('status');
        $this->post('/piring/tambah/tempe-orek')->assertSessionHas('error');
        $this->assertSame(30, session('plate.items')['tempe-orek']);
    }

    public function test_history_keeps_name_after_menu_is_deleted(): void
    {
        $this->post('/piring/warteg', ['warteg_id' => Warteg::first()->id, 'food' => 'tahu-isi']);
        $this->post('/piring/pesan', ['name' => 'Budi', 'phone' => '08123456789']);

        Food::where('slug', 'tahu-isi')->delete();
        $this->get('/pesanan')->assertOk()->assertSee('Tahu Isi');
    }

    public function test_quiz_result_without_quiz_redirects(): void
    {
        $this->get('/kuesioner/hasil')->assertRedirect(route('quiz.show'));
    }

    private function foodPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayam Penyet', 'cat' => 'hewani', 'price' => 13000, 'taste' => 'pedas',
            'spicy' => 2, 'kcal' => 300, 'veg' => '0', 'nutrition_manual' => '1',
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

        $this->get("/admin/menu/{$food->id}/edit")->assertOk()->assertSee('Ayam Penyet');
        $this->put("/admin/menu/{$food->id}", $this->foodPayload(['name' => 'Ayam Penyet Super', 'price' => 15000]))
            ->assertRedirect('/admin/menu');
        $food->refresh();
        $this->assertSame('Ayam Penyet Super', $food->name);
        $this->assertSame('ayam-penyet', $food->slug, 'slug must stay stable');
        $this->assertFalse($food->santan, 'unchecked box must clear the flag');

        $this->get('/menu/ayam-penyet')->assertOk()->assertSee('Ayam Penyet Super');

        $this->delete("/admin/menu/{$food->id}")->assertRedirect('/admin/menu');
        $this->assertModelExists($food);
        $this->get('/admin/menu?terhapus=1')->assertSee('Ayam Penyet Super');
        $this->post("/admin/menu/{$food->id}/pulihkan")->assertRedirect('/admin/menu');
        $this->get('/admin/menu')->assertSee('Ayam Penyet Super');
    }

    public function test_registration_creates_a_branch_and_restricts_admin_to_it(): void
    {
        $other = Warteg::firstOrFail();
        $data = [
            'name' => 'Warteg Baru', 'area' => 'Kebon Jeruk', 'latitude' => -6.19, 'longitude' => 106.77,
            'is_open' => '1', 'username' => 'mitra-demo', 'password' => 'password-demo', 'password_confirmation' => 'password-demo',
        ];
        $this->from('/admin/daftar')->post('/admin/daftar', array_replace($data, ['latitude' => 200]))
            ->assertSessionHasErrors('latitude');
        $this->post('/admin/daftar', $data)->assertRedirect('/admin/warteg');
        $branch = Warteg::where('name', 'Warteg Baru')->firstOrFail();
        $this->assertTrue($branch->is_open);
        $this->get('/admin/warteg')->assertOk()->assertSee('Warteg Baru')->assertDontSee($other->name);
        $this->get("/admin/warteg/{$other->id}/edit")->assertNotFound();
        $this->put("/admin/warteg/{$branch->id}", array_replace($data, ['is_open' => '0']))
            ->assertRedirect('/admin/warteg');
        $this->assertFalse($branch->fresh()->is_open);
    }

    public function test_cart_requires_warteg_and_order_records_it(): void
    {
        $this->postJson('/piring/tambah/tempe-orek')->assertStatus(409)->assertJsonStructure(['picker']);
        $this->assertEmpty(session('plate.items'));
        $this->get('/piring/pilih-warteg?food=tempe-orek')->assertOk()->assertSee('Warteg Dapur Pagi');
        $this->get('/piring/checkout')->assertRedirect(route('plate.show'));

        $closed = Warteg::create(['name' => 'Tutup', 'area' => 'A', 'latitude' => 0, 'longitude' => 0, 'is_open' => false]);
        $this->post('/piring/warteg', ['warteg_id' => $closed->id])->assertSessionHas('error');

        $w = Warteg::where('name', 'Warteg Dapur Pagi')->firstOrFail();
        $this->post('/piring/warteg', ['warteg_id' => $w->id, 'food' => 'tempe-orek'])->assertSessionHasNoErrors();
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

    public function test_branch_change_requires_confirmation_and_keeps_available_food(): void
    {
        [$first, $second] = Warteg::limit(2)->get();
        $food = Food::where('slug', 'telur-balado')->firstOrFail();
        BranchCatalog::set($second->id, $food->id, ['is_available' => false]);
        $this->withSession(['plate.warteg' => $first->id, 'plate.items' => ['telur-balado' => 1, 'tempe-orek' => 1]]);
        $this->post('/piring/warteg', ['warteg_id' => $second->id])->assertSessionHas('error')
            ->assertSessionHas('plate.warteg', $first->id);
        $this->post('/piring/warteg', ['warteg_id' => $second->id, 'confirm_remove' => 1])
            ->assertSessionHas('plate.items', ['tempe-orek' => 1]);
        $this->get('/menu')->assertSee('Habis di cabang ini');
        $this->postJson('/piring/tambah/telur-balado')->assertStatus(409);
        $this->get('/piring/pilih-warteg?food=telur-balado')->assertSee($first->name)->assertDontSee($second->name);
    }

    public function test_admin_menu_photo_automatic_estimate_and_scope(): void
    {
        Storage::fake('local');
        Http::fake();
        [$first, $second] = Warteg::limit(2)->get();
        $this->actingAs(tap($this->admin($first))->save());
        $this->post('/admin/menu', [
            'name' => 'Lauk Foto', 'cat' => 'hewani', 'price' => 9000, 'taste' => 'gurih', 'spicy' => 0,
            'image' => UploadedFile::fake()->createWithContent('lauk.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aQ1sAAAAASUVORK5CYII=')),
        ])->assertRedirect('/admin/menu');
        $food = Food::where('slug', 'lauk-foto')->firstOrFail();
        $this->assertSame($first->id, $food->warteg_id);
        $this->assertSame('estimate', $food->nutrition_source);
        Storage::disk('local')->assertExists($food->image_path);
        $this->get('/menu/lauk-foto/foto')->assertOk();
        $original = Food::where('slug', 'telur-balado')->firstOrFail();
        $this->put("/admin/menu/{$original->id}", $this->foodPayload(['name' => 'Telur Cabang']))
            ->assertRedirect('/admin/menu');
        $copy = Food::where('source_food_id', $original->id)->firstOrFail();
        $this->assertSame('Telur Balado', $original->fresh()->name);
        $this->assertSame('manual', $copy->nutrition_source);
        $this->actingAs($this->admin($second));
        $this->get("/admin/menu/{$food->id}/edit")->assertNotFound();
        $this->patch("/admin/menu/{$food->id}/stok", ['available' => 0])->assertNotFound();
    }

    public function test_quiz_results_and_profile_email(): void
    {
        $this->post('/kuesioner', ['appetite'=>'full', 'taste'=>'pedas', 'pantang'=>'bebas', 'budget'=>25000])
            ->assertRedirect('/kuesioner/hasil');
        $this->get('/kuesioner/hasil')->assertOk()->assertSee('Paket Nasi Telur Balado')->assertSee('Acak Lauk');
        $this->from('/profil')->post('/profil', ['email' => '  pembeli+demo@example.com  '])
            ->assertRedirect('/profil')->assertSessionHas('customer.email', 'pembeli+demo@example.com');
        $this->from('/profil')->post('/profil', ['email' => 'invalid'])->assertSessionHasErrors('email');
        $this->get('/profil/riwayat')->assertRedirect('/pesanan');
    }

    public function test_random_plate_keeps_existing_cart_items_and_quantity_limit(): void
    {
        $branch = Warteg::firstOrFail();
        $this->withSession([
            'plate.warteg' => $branch->id,
            'plate.items' => ['es-teh-manis' => 2, 'telur-balado' => 30],
            'plate.note' => 'Sambal pisah',
            'random.result' => ['lauk' => 'telur-balado', 'sayur' => 'tumis-kangkung'],
        ]);

        $this->post('/acak/tambah')->assertRedirect('/piring')
            ->assertSessionHas('plate.items', [
                'es-teh-manis' => 2, 'telur-balado' => 30, 'nasi-putih' => 1, 'tumis-kangkung' => 1,
            ])->assertSessionHas('plate.note', 'Sambal pisah');

        $this->get('/piring')->assertOk()->assertSee('Acak Lauk')->assertSee('data-auto-dismiss', false);
    }

    public function test_catalog_shows_all_menu_sections_without_disclosures(): void
    {
        $this->get('/menu')->assertOk()->assertSee('Menu unggulan')->assertSee('Menu lainnya')
            ->assertSee('Acak Lauk')->assertSee('Tahu Goreng Bumbu Kuning')
            ->assertDontSee('<details', false);
    }

    public function test_admin_can_close_and_reopen_only_their_own_warteg(): void
    {
        [$branch, $other] = Warteg::limit(2)->get();
        $this->actingAs(tap($this->admin($branch))->save());
        $this->patch("/admin/warteg/{$other->id}/status", ['is_open' => 0])->assertNotFound();
        $this->patch("/admin/warteg/{$branch->id}/status", ['is_open' => 0])->assertRedirect('/admin/warteg');
        $this->assertFalse($branch->fresh()->is_open);

        $this->get('/piring/pilih-warteg')->assertOk()->assertSee($branch->name)->assertSee('branch-status-closed', false);
        $this->post('/piring/warteg', ['warteg_id' => $branch->id])->assertSessionHas('error');
        $this->patch("/admin/warteg/{$branch->id}/status", ['is_open' => 1])->assertRedirect('/admin/warteg');
        $this->assertTrue($branch->fresh()->is_open);
        $this->post('/piring/warteg', ['warteg_id' => $branch->id])->assertSessionHas('plate.warteg', $branch->id);
    }
}

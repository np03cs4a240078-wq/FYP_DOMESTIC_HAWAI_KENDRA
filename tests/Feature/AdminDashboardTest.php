<?php

namespace Tests\Feature;

use App\Models\Flight;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\FlightSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->is_admin = true;
        $user->save();

        return $user;
    }

    private function flightData(array $overrides = []): array
    {
        return array_merge([
            'airline' => 'Buddha Air',
            'flight_number' => 'u4-999',
            'origin' => 'KTM',
            'destination' => 'PKR',
            'departure_time' => '09:00',
            'arrival_time' => '09:30',
            'distance_km' => 146,
            'base_fare_npr' => 6500,
            'seats_available' => 12,
        ], $overrides);
    }

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertSee('Administrator sign in');
    }

    public function test_passengers_cannot_open_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_passengers_cannot_sign_in_through_the_admin_login(): void
    {
        $user = User::factory()->create();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_seeded_admin_can_sign_in_and_see_the_dashboard(): void
    {
        $this->seed([FlightSeeder::class, AdminSeeder::class]);

        $this->post('/admin/login', ['email' => 'admin@hawaikendra.com', 'password' => 'admin123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Flights by airline')
            ->assertSee('Routes and fares')
            ->assertSee('Buddha Air');
    }

    public function test_admins_logging_in_from_the_home_page_go_to_the_dashboard(): void
    {
        $admin = $this->admin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admins_can_list_add_edit_and_delete_flights(): void
    {
        $this->seed(FlightSeeder::class);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/flights')->assertOk()->assertSee('U4-300');
        $this->get('/admin/flights?origin=KTM&destination=PKR')->assertOk();
        $this->get('/admin/flights/create')->assertOk();

        $this->post('/admin/flights', $this->flightData())->assertRedirect(route('admin.flights.index'));
        $flight = Flight::where('flight_number', 'U4-999')->firstOrFail();

        $this->get("/admin/flights/{$flight->id}/edit")->assertOk()->assertSee('U4-999');
        $this->put("/admin/flights/{$flight->id}", $this->flightData(['flight_number' => 'U4-999', 'seats_available' => 3]))
            ->assertRedirect(route('admin.flights.index'));
        $this->assertSame(3, $flight->fresh()->seats_available);

        $this->delete("/admin/flights/{$flight->id}")->assertRedirect(route('admin.flights.index'));
        $this->assertModelMissing($flight);
    }

    public function test_flight_validation_rejects_bad_input(): void
    {
        $this->seed(FlightSeeder::class);

        $this->actingAs($this->admin())
            ->post('/admin/flights', $this->flightData([
                'flight_number' => 'U4-300',
                'destination' => 'KTM',
                'arrival_time' => '08:00',
            ]))
            ->assertSessionHasErrors(['flight_number', 'destination', 'arrival_time']);
    }

    public function test_admins_can_manage_passenger_accounts(): void
    {
        $admin = $this->admin();
        $passenger = User::factory()->create(['name' => 'Sita Sharma']);

        $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('Sita Sharma');
        $this->get('/admin/users?role=passenger&search=Sita')->assertOk()->assertSee('Sita Sharma');
        $this->get("/admin/users/{$passenger->id}/edit")->assertOk();

        $this->put("/admin/users/{$passenger->id}", [
            'name' => 'Sita Sharma',
            'email' => $passenger->email,
            'is_admin' => '1',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertTrue($passenger->fresh()->is_admin);

        $this->delete("/admin/users/{$passenger->id}")->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($passenger);
    }

    public function test_admins_cannot_lock_themselves_out(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/admin/users/{$admin->id}", ['name' => $admin->name, 'email' => $admin->email, 'is_admin' => '0'])
            ->assertSessionHasErrors('is_admin');
        $this->delete("/admin/users/{$admin->id}")->assertSessionHasErrors('user');

        $this->assertTrue($admin->fresh()->is_admin);
    }
}

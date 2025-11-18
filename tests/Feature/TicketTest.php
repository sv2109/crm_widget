<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    protected function ensureRoleExists(string $name): Role
    {
        return Role::firstOrCreate(['name' => $name]);
    }

    protected function createUserWithRole(string $roleName = 'admin', array $attributes = []): User
    {
        $this->ensureRoleExists($roleName);

        $user = User::factory()->create($attributes);
        $user->assignRole($roleName);

        return $user;
    }

    public function test_api_creates_customer_and_ticket_when_customer_does_not_exist(): void
    {
        $payload = [
            'name' => 'New Customer',
            'email' => 'new-customer@example.com',
            'phone' => '+380636789000',
            'subject' => 'Test subject',
            'message' => 'Test ticket body',
        ];

        $this->assertDatabaseMissing('customers', ['email' => $payload['email']]);

        $response = $this->postJson('/api/ticket/store', $payload);
        $response->assertStatus(201);

        $this->assertDatabaseHas('customers', [
            'email' => $payload['email'],
            'name' => $payload['name'],
        ]);

        $customer = Customer::where('email', $payload['email'])->firstOrFail();

        $this->assertDatabaseHas('tickets', [
            'customer_id' => $customer->id,
            'subject' => $payload['subject'],
        ]);
    }

    public function test_api_creates_ticket_for_existing_customer_without_duplication(): void
    {
        $customer = Customer::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $payload = [
            'name' => 'Ignored Name',
            'email' => $customer->email,
            'subject' => 'Existing customer ticket',
            'message' => 'Some body',
        ];

        $response = $this->postJson('/api/ticket/store', $payload);

        $response->assertStatus(201);

        $this->assertEquals(1, Customer::where('email', $customer->email)->count());

        $this->assertDatabaseHas('tickets', [
            'customer_id' => $customer->id,
            'subject' => $payload['subject'],
        ]);
    }

    public function test_api_returns_ticket_statistics(): void
    {
        $customer = Customer::factory()->create();

        Ticket::factory()->create(['customer_id' => $customer->id, 'created_at' => now()->subDays(15)]);
        Ticket::factory()->create(['customer_id' => $customer->id, 'created_at' => now()->subDays(5)]);
        Ticket::factory()->create(['customer_id' => $customer->id, 'created_at' => now()]);

        $response = $this->getJson('/api/ticket/statistics');

        $response->assertOk();

        $json = $response->json();

        $this->assertEquals(1, $json['last_day'] ?? null);
        $this->assertEquals(2, $json['last_week'] ?? null);
        $this->assertEquals(3, $json['last_month'] ?? null);
    }

    public function test_dashboard_is_accessible_for_admin(): void
    {
        $admin = $this->createUserWithRole('admin');

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
    }

    public function test_dashboard_is_accessible_for_manager(): void
    {
        $manager = $this->createUserWithRole('manager');

        $response = $this->actingAs($manager)->get('/dashboard');

        $response->assertOk();
    }

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_ticket_page(): void
    {
        $admin = $this->createUserWithRole('admin');

        $customer = Customer::factory()->create();

        $ticket = Ticket::factory()->create([
            'customer_id' => $customer->id,
            'subject' => 'Ticket subject',
        ]);

        $response = $this->actingAs($admin)->get("/tickets/{$ticket->id}");

        $response
            ->assertOk()
            ->assertSee('Ticket subject');
    }

    public function test_guest_is_redirected_when_viewing_ticket_page(): void
    {
        $customer = Customer::factory()->create();
        $ticket = Ticket::factory()->create(['customer_id' => $customer->id]);

        $response = $this->get("/tickets/{$ticket->id}");

        $response->assertRedirect('/login');
    }

    public function test_admin_can_update_ticket_status(): void
    {
        $admin = $this->createUserWithRole('admin');

        $customer = Customer::factory()->create();
        $ticket = Ticket::factory()->create([
            'customer_id' => $customer->id,
            'status' => TicketStatus::New,
        ]);

        $response = $this->actingAs($admin)->patch("/tickets/{$ticket->id}/status", [
            'status' => TicketStatus::Done->value,
        ]);
        // dd($response);
        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::Done->value,
        ]);
    }

    public function test_guest_cannot_update_ticket_status(): void
    {
        $customer = Customer::factory()->create();
        $ticket = Ticket::factory()->create(['customer_id' => $customer->id, 'status' => TicketStatus::New]);

        $response = $this->patch("/tickets/{$ticket->id}/status", [
            'status' => TicketStatus::Done->value,
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::New->value,
        ]);
    }
}

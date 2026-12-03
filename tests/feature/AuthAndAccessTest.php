<?php

use CodeIgniter\Test\FeatureTestTrait;
use Tests\Support\Tiketin\TiketinTestCase;

/**
 * Autentikasi & RBAC (PRD 3, 4.1).
 *
 * @internal
 */
final class AuthAndAccessTest extends TiketinTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
        config('Filters')->globals['before'] = []; // CSRF diuji terpisah (e2e)
    }

    private function as(int $id, string $role): array
    {
        return ['user' => ['id' => $id, 'name' => 'T', 'email' => 't@t', 'role' => $role]];
    }

    /** Akses ditolak: CI4 bisa melempar PageNotFoundException atau mengembalikan 404. */
    private function assertDenied(callable $request): void
    {
        try {
            $r = $request();
            $r->assertStatus(404);
        } catch (\CodeIgniter\Exceptions\PageNotFoundException) {
            $this->assertTrue(true);
        }
    }

    public function testPublicPagesLoad(): void
    {
        $r = $this->get('/');
        $r->assertOK();
        $r->assertSee('Event Populer');
        $this->get('events')->assertOK();
        $r = $this->get('events/konser-harmoni-nusantara-2027');
        $r->assertOK();
        $r->assertSee('VIP');
    }

    public function testUnpublishedEventHiddenFromPublic(): void
    {
        $this->assertDenied(fn () => $this->get('events/hackathon-kampus-2027'));
    }

    public function testLoginWithValidCredentials(): void
    {
        $r = $this->post('auth/login', ['email' => 'customer@tiketin.test', 'password' => 'password123']);
        $r->assertRedirectTo(base_url('customer/dashboard'));
        $r->assertSessionHas('user');
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $r = $this->post('auth/login', ['email' => 'customer@tiketin.test', 'password' => 'salah']);
        $r->assertRedirect();
        $r->assertSessionMissing('user');
        $r->assertSessionHas('error', 'Email atau password salah.');
    }

    public function testRegisterCreatesCustomerWithHashedPassword(): void
    {
        $this->post('auth/register', ['name' => 'Baru Daftar', 'email' => 'baru@test.id', 'password' => 'rahasia123', 'password_confirm' => 'rahasia123'])
            ->assertRedirectTo(base_url('login'));
        $u = $this->db->table('users')->where('email', 'baru@test.id')->get()->getRowArray();
        $this->assertSame(4, (int) $u['role_id']);
        $this->assertTrue(password_verify('rahasia123', $u['password']));
    }

    public function testGuestRedirectedToLogin(): void
    {
        $this->get('customer/dashboard')->assertRedirectTo(base_url('login'));
        $this->get('admin/dashboard')->assertRedirectTo(base_url('login'));
    }

    public function testCustomerCannotOpenAdmin(): void
    {
        $this->assertDenied(fn () => $this->withSession($this->as(5, 'customer'))->get('admin/dashboard'));
    }

    public function testOrganizerCannotManageUsers(): void
    {
        $this->assertDenied(fn () => $this->withSession($this->as(2, 'organizer'))->get('admin/users'));
    }

    public function testOrganizerCannotOpenOthersEvent(): void
    {
        $this->withSession($this->as(2, 'organizer'))->get('admin/events/1')->assertOK();
        $this->assertDenied(fn () => $this->withSession($this->as(2, 'organizer'))->get('admin/events/3'));
    }

    public function testInactiveUserLosesAccess(): void
    {
        $this->db->table('users')->where('id', 5)->update(['status' => 'inactive']);
        $this->withSession($this->as(5, 'customer'))->get('customer/dashboard')->assertRedirectTo(base_url('login'));
    }

    public function testCustomerCannotSeeOthersBooking(): void
    {
        $b = $this->paidBooking();
        $this->withSession($this->as(5, 'customer'))->get('customer/bookings/' . $b['booking_code'])->assertOK();
        $this->assertDenied(fn () => $this->withSession($this->as(6, 'customer'))->get('customer/bookings/' . $b['booking_code']));
    }

    public function testWebhookEndpointRejectsBadSignature(): void
    {
        $this->withHeaders(['X-Signature' => 'bad', 'Content-Type' => 'application/json'])
            ->withBody('{"event_id":"e1","reference":"x","status":"paid","amount":1}')
            ->post('webhooks/payment')->assertStatus(401);
    }
}

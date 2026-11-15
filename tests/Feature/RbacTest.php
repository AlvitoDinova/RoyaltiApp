<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RbacTest extends TestCase
{
    protected User $user;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::where('email', 'user@royalti.app')->firstOrFail();
        $this->admin = User::where('email', 'admin@royalti.app')->firstOrFail();
    }

    /**
     * Test 1: User Login & Redirect to Reports Center.
     */
    public function test_user_login_redirects_to_reports(): void
    {
        $response = $this->post('/login', [
            'email'    => 'user@royalti.app',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('reports.index'));
        $this->assertAuthenticatedAs($this->user);
    }

    /**
     * Test 2: Authenticated User visiting /login redirects to /reports.
     */
    public function test_authenticated_user_visiting_login_redirects_to_reports(): void
    {
        $response = $this->actingAs($this->user)->get('/login');
        $response->assertRedirect(route('reports.index'));
    }

    /**
     * Test 3: User can access Laporan and Royalty Calculator pages.
     */
    public function test_user_can_access_reports_and_calculator(): void
    {
        $reportsResp = $this->actingAs($this->user)->get('/reports');
        $reportsResp->assertOk();

        $calcResp = $this->actingAs($this->user)->get('/calculator');
        $calcResp->assertOk();

        $exportPdfResp = $this->actingAs($this->user)->get('/reports/export-pdf?type=executive');
        $exportPdfResp->assertOk();
    }

    /**
     * Test 4: User Sidebar only displays Laporan and Royalty Calculator.
     */
    public function test_user_sidebar_only_displays_allowed_menus(): void
    {
        $response = $this->actingAs($this->user)->get('/reports');
        $response->assertOk();

        // Allowed items
        $response->assertSee('<span>Laporan</span>', false);
        $response->assertSee('<span>Royalty Calculator</span>', false);

        // Forbidden items in sidebar
        $response->assertDontSee('<span>Dashboard</span>', false);
        $response->assertDontSee('<span>Composer</span>', false);
        $response->assertDontSee('<span>Asset Lagu</span>', false);
        $response->assertDontSee('<span>Kontrak</span>', false);
        $response->assertDontSee('<span>Invoice</span>', false);
        $response->assertDontSee('<span>Royalti</span>', false);
        $response->assertDontSee('<span>Activity Log</span>', false);
        $response->assertDontSee('<span>User Management</span>', false);
        $response->assertDontSee('id="notificationDropdown"', false);
    }

    /**
     * Test 5: User is Forbidden (HTTP 403) from accessing admin pages.
     */
    public function test_user_is_forbidden_from_admin_pages(): void
    {
        $forbiddenUrls = [
            '/',
            '/dashboard',
            '/composers',
            '/composers/create',
            '/assets',
            '/assets/create',
            '/contracts',
            '/contracts/create',
            '/invoices',
            '/invoices/create',
            '/royalties',
            '/royalties/create',
            '/activity-logs',
            '/users',
            '/users/create',
        ];

        foreach ($forbiddenUrls as $url) {
            $resp = $this->actingAs($this->user)->get($url);
            $resp->assertForbidden();
            $resp->assertSee('403 - Akses Ditolak');
            $resp->assertSee('Kembali ke Laporan');
            $resp->assertSee('Royalty Calculator');
        }
    }

    /**
     * Test 6: User cannot access restricted backend POST endpoints.
     */
    public function test_user_cannot_access_restricted_backend_endpoints(): void
    {
        $this->actingAs($this->user)->post('/composers', [])->assertForbidden();
        $this->actingAs($this->user)->post('/assets', [])->assertForbidden();
        $this->actingAs($this->user)->post('/contracts', [])->assertForbidden();
        $this->actingAs($this->user)->post('/invoices', [])->assertForbidden();
        $this->actingAs($this->user)->post('/royalties', [])->assertForbidden();
        $this->actingAs($this->user)->post('/users', [])->assertForbidden();
        $this->actingAs($this->user)->post('/notifications/mark-read', [])->assertForbidden();
    }

    /**
     * Test 7: Admin Login & Full Access.
     */
    public function test_admin_login_and_full_access(): void
    {
        $loginResp = $this->post('/login', [
            'email'    => 'admin@royalti.app',
            'password' => 'password123',
        ]);
        $loginResp->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        $adminUrls = [
            '/',
            '/dashboard',
            '/composers',
            '/assets',
            '/contracts',
            '/invoices',
            '/royalties',
            '/activity-logs',
            '/calculator',
            '/reports',
            '/users',
        ];

        foreach ($adminUrls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk();
        }
    }

    /**
     * Test 8: Admin Sidebar displays all modules.
     */
    public function test_admin_sidebar_displays_all_menus(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertOk();

        $response->assertSee('<span>Dashboard</span>', false);
        $response->assertSee('<span>Composer</span>', false);
        $response->assertSee('<span>Asset Lagu</span>', false);
        $response->assertSee('<span>Kontrak</span>', false);
        $response->assertSee('<span>Invoice</span>', false);
        $response->assertSee('<span>Royalti</span>', false);
        $response->assertSee('<span>Activity Log</span>', false);
        $response->assertSee('<span>Laporan</span>', false);
        $response->assertSee('<span>Royalty Calculator</span>', false);
        $response->assertSee('<span>User Management</span>', false);
        $response->assertSee('id="notificationDropdown"', false);
    }

    /**
     * Test 9: Unauthenticated guest redirected to login.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $guestUrls = ['/', '/dashboard', '/reports', '/calculator', '/users', '/composers'];

        foreach ($guestUrls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
}

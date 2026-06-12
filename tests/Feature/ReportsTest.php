<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Livewire\Livewire;
use App\Livewire\Laporan\Reports;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_reports()
    {
        $response = $this->get(route('reports'));
        $response->assertRedirect('/login');
    }

    public function test_unauthorized_user_role_cannot_access_reports()
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'email' => 'kasir@bakery.com',
            'password' => bcrypt('password')
        ]);

        $response = $this->actingAs($user)->get(route('reports'));
        $response->assertStatus(403);
    }

    public function test_authorized_user_can_access_reports()
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'admin@bakery.com',
            'password' => bcrypt('password')
        ]);

        $response = $this->actingAs($user)->get(route('reports'));
        $response->assertStatus(200);
    }

    public function test_authorized_user_can_export_pdf()
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'admin@bakery.com',
            'password' => bcrypt('password')
        ]);

        Livewire::actingAs($user)
            ->test(Reports::class)
            ->call('exportPdf')
            ->assertFileDownloaded();
    }

    public function test_authorized_user_can_export_excel()
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
            'email' => 'admin@bakery.com',
            'password' => bcrypt('password')
        ]);

        Livewire::actingAs($user)
            ->test(Reports::class)
            ->call('exportExcel')
            ->assertFileDownloaded();
    }
}

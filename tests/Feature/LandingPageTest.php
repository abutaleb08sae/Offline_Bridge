<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_root_renders_clean_landing_page_without_removed_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('OfflineBridge')
            ->assertSee('What OfflineBridge handles in your lab')
            ->assertSee('How the system works')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertDontSee('How to sign in')
            ->assertDontSee('EXTERNAL CDN USAGE')
            ->assertDontSee('MASTER HOST IP')
            ->assertDontSee('System Infrastructure Status');
    }

    public function test_authenticated_admin_and_student_still_render_their_dashboards_at_root(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Master Dashboard Overview');

        $this->actingAs($student)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Student Lab Workspace');
    }
}

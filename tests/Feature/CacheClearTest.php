<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Media;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/** The Admins-only "Clear cache" button, and image addresses that change when an image does. */
class CacheClearTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role): AdminUser
    {
        return AdminUser::create(['name' => ucfirst($role), 'email' => "{$role}@example.com", 'password' => 'correct-horse-battery', 'role' => $role]);
    }

    public function test_an_admin_can_clear_the_cache_and_the_stored_lookups_are_emptied(): void
    {
        Cache::put('lookup', 'old', 600);
        $this->actingAs($this->person('admin'));

        $this->post('/admin/cache/clear')->assertRedirect()->assertSessionHas('status');

        $this->assertNull(Cache::get('lookup'));
    }

    public function test_an_editor_cannot_clear_the_cache_or_see_the_button(): void
    {
        Cache::put('lookup', 'old', 600);
        $this->actingAs($this->person('editor'));

        $this->post('/admin/cache/clear')->assertForbidden();
        $this->assertSame('old', Cache::get('lookup'));
        $this->get('/admin')->assertOk()->assertDontSee('Clear cache');
    }

    public function test_an_admin_sees_the_button_on_the_dashboard(): void
    {
        $this->actingAs($this->person('admin'));

        $this->get('/admin')->assertOk()->assertSee('Clear cache');
    }

    public function test_image_addresses_carry_the_time_the_image_changed(): void
    {
        $media = Media::create(['directory' => '2026/12/test', 'width' => 800, 'height' => 450, 'variants' => [400, 800], 'is_placeholder' => false, 'alt' => '']);

        $this->assertMatchesRegularExpression('#/2026/12/test/800\.webp\?v=\d+$#', $media->url());
        $this->assertMatchesRegularExpression('#/2026/12/test/400\.webp\?v=\d+ 400w, .*/800\.webp\?v=\d+ 800w$#', $media->srcset());
    }
}

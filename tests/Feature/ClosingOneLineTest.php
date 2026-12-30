<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The three reassurances in the closing section stay on one line on a phone (landing pages). */
class ClosingOneLineTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_page_definitions_switch_it_on(): void
    {
        foreach ([['35-small-group-tours', 'small-group-tours'], ['36-escorted-tours', 'escorted-tours'], ['37-group-tours', 'group-tours']] as [$file, $slug]) {
            $closing = (require database_path("seeders/pages/{$file}.php"))(fn () => 0)[$slug]['sections']['closing'];

            $this->assertTrue($closing['one_line_on_phone'], $slug);
            $this->assertCount(3, $closing['trust'], $slug);
        }
    }

    public function test_the_migration_sets_it_on_existing_pages_and_keeps_a_staff_choice(): void
    {
        $make = function (string $slug, array $data) {
            $page = Page::create(['slug' => $slug, 'title' => $slug, 'seo_title' => $slug]);

            return $page->sections()->create(['key' => 'closing', 'sort_order' => 1, 'is_active' => true, 'data' => $data]);
        };
        $small = $make('small-group-tours', ['heading' => 'x']);
        $escorted = $make('escorted-tours', ['heading' => 'x', 'one_line_on_phone' => false]);

        (require database_path('migrations/2026_12_30_000016_closing_one_line_on_landing_pages.php'))->up();

        $this->assertTrue($small->fresh()->data['one_line_on_phone']);
        $this->assertFalse($escorted->fresh()->data['one_line_on_phone']);
    }
}

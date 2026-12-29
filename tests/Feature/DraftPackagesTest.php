<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** The four packages copied from the old site (December 2026) wait in the admin, unpublished. */
class DraftPackagesTest extends TestCase
{
    use RefreshDatabase;

    private const SLUGS = [
        'highlands-isles-ancient-wonders-2' => ['days' => 12, 'regular' => 5499, 'price' => 4345],
        'a-journey-through-britain-castles-coastlines-culture' => ['days' => 9, 'regular' => 5499, 'price' => 3345],
        'scenic-britain-castles-countryside-culture' => ['days' => 7, 'regular' => 4398, 'price' => 2695],
        'grand-journey-through-britain-ireland' => ['days' => 14, 'regular' => 6459, 'price' => 4795],
    ];

    private function rows(): array
    {
        return collect(File::json(database_path('seeders/data/packages.json')))->keyBy('slug')->only(array_keys(self::SLUGS))->all();
    }

    public function test_the_four_rows_are_unpublished_drafts_with_the_old_pages_details(): void
    {
        $rows = $this->rows();
        $this->assertCount(4, $rows);

        foreach (self::SLUGS as $slug => $expected) {
            $row = $rows[$slug];
            $this->assertTrue($row['draft'], "$slug must stay a draft");
            $this->assertNull($row['home_position']);
            $this->assertNull($row['listing_position']);
            $this->assertSame($expected['days'], $row['days']);
            $this->assertCount($expected['days'], $row['itinerary']);
            $this->assertSame($expected['regular'], $row['regular_price']);
            $this->assertSame($expected['price'], $row['price']);
            $this->assertNotEmpty($row['description']);
            $this->assertNotEmpty($row['highlights']);
            $this->assertNotEmpty($row['overnights']);
            $this->assertCount(4, $row['card']['perks']);
        }
    }

    public function test_every_photo_the_rows_use_is_saved_in_the_project(): void
    {
        $key = fn (string $path) => preg_replace('/(-\d+x\d+|-scaled)$/', '', preg_replace('/\.(jpe?g|png|webp|gif)$/', '', strtolower($path)));
        $have = collect(File::allFiles(database_path('seeders/media')))
            ->map(fn ($file) => $key(str_replace('\\', '/', $file->getRelativePathname())))->flip();

        foreach ($this->rows() as $slug => $row) {
            $sources = collect([$row['hero_image'], $row['card_image'], $row['map_image']])->merge(collect($row['itinerary'])->pluck('images')->flatten())->filter();
            foreach ($sources as $source) {
                $this->assertTrue($have->has($key($source)), "$slug is missing the photo $source");
            }
        }
    }

    public function test_a_draft_is_in_the_admin_list_but_not_on_the_website_until_it_is_published(): void
    {
        $row = $this->rows()['scenic-britain-castles-countryside-culture'];
        $package = Package::create(['slug' => $row['slug'], 'title' => $row['title'], 'summary' => 'Summary', 'description' => $row['description'], 'is_published' => false, 'price' => $row['price']]);
        $this->actingAs(AdminUser::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']));

        $this->get('/admin/packages')->assertOk()->assertSee($row['title']);
        $this->get("/admin/packages/{$package->id}/edit")->assertOk()->assertSee($row['title']);
        $this->get('/package/'.$row['slug'])->assertNotFound();
        $this->assertStringNotContainsString('/package/'.$row['slug'].'<', $this->get('/sitemap.xml')->getContent());

        $this->patch("/admin/packages/{$package->id}/toggle", ['field' => 'is_published']);

        $this->get('/package/'.$row['slug'])->assertOk();
    }
}

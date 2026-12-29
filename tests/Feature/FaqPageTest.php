<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Faq;
use App\Models\Page;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** The FAQs page copies the old site's 22 questions in 5 categories. */
class FaqPageTest extends TestCase
{
    use RefreshDatabase;

    private function rows(): array
    {
        return json_decode(file_get_contents(database_path('seeders/data/faqs.json')), true);
    }

    private function seedPage(array $rows): void
    {
        $this->withoutVite();
        $page = Page::create(['slug' => 'faqs', 'title' => 'FAQs', 'seo_title' => 'FAQs']);
        $page->sections()->create(['key' => 'faq_list', 'sort_order' => 1, 'is_active' => true, 'data' => ['type' => 'faq-list', 'heading' => 'Frequently Asked Questions', 'text' => 'Intro']]);
        foreach ($rows as $order => $row) {
            Faq::create(['category' => $row['category'], 'question' => $row['question'], 'answer' => HtmlSanitizer::clean($row['answer']), 'sort_order' => $order + 1, 'is_active' => true]);
        }
    }

    public function test_the_data_file_has_22_questions_in_5_categories_in_order(): void
    {
        $rows = $this->rows();

        $this->assertCount(22, $rows);
        $this->assertSame(['General Information', 'Booking & Payments', 'Tours & Itineraries', 'Travel Requirements', 'On Tour'], array_values(array_unique(array_column($rows, 'category'))));
        $this->assertSame('Who are Dream Trips Scotland designed for?', $rows[0]['question']);
        $this->assertSame('Can I extend my stay in Scotland after the tour?', $rows[21]['question']);
    }

    public function test_the_page_shows_numbered_questions_under_their_categories(): void
    {
        $this->seedPage($this->rows());

        $html = $this->get('/faqs')->assertOk()->getContent();

        foreach (['General Information', 'Booking &amp; Payments', 'Tours &amp; Itineraries', 'Travel Requirements', 'On Tour'] as $category) {
            $this->assertStringContainsString('>'.$category.'</h3>', $html);
        }
        $this->assertStringContainsString('1. Who are Dream Trips Scotland designed for?', $html);
        $this->assertStringContainsString('22. Can I extend my stay in Scotland after the tour?', $html);
        $this->assertLessThan(strpos($html, '4. How do I book a tour'), strpos($html, '3. Why should I book'));
        // The first question of each category starts open: 5 in all.
        $this->assertSame(5, preg_match_all('/<details class="group border border-\[#e1e6eb\] bg-white"\s+open\s*>/', $html));
    }

    public function test_bold_and_italic_in_answers_survive_and_the_structured_data_is_plain_text(): void
    {
        $this->seedPage($this->rows());

        $html = $this->get('/faqs')->getContent();

        $this->assertStringContainsString('<strong>Self-Drive Tours</strong>', $html);
        $this->assertStringContainsString('<em>Isles and Glens</em>', $html);
        $this->assertStringContainsString('Self-Drive Tours (custom road trips', $html);
        $this->assertStringNotContainsString('\u003Cstrong\u003E', $html);
    }

    public function test_an_old_plain_text_answer_is_still_escaped(): void
    {
        $this->seedPage([]);
        Faq::create(['question' => 'Plain?', 'answer' => 'Tom & <script>alert(1)</script>', 'sort_order' => 1, 'is_active' => true]);

        $html = $this->get('/faqs')->getContent();

        $this->assertStringNotContainsString('<script>alert(1)', $html);
        $this->assertStringContainsString('Tom &amp; &lt;script&gt;', $html);
    }

    public function test_staff_can_set_a_category_and_formatting_in_the_admin_and_scripts_are_removed(): void
    {
        $this->seedPage([]);
        $this->actingAs(AdminUser::create(['name' => 'Editor', 'email' => 'editor@example.com', 'password' => 'correct-horse-battery', 'role' => 'editor']));

        $this->post('/admin/content/faqs', [
            'category' => 'On Tour', 'question' => 'Wi-Fi?', 'answer' => '<p>Yes, <strong>mostly</strong>.<script>alert(1)</script></p>', 'sort_order' => 1, 'is_active' => '1',
        ])->assertRedirect();

        $faq = Faq::firstOrFail();
        $this->assertSame('On Tour', $faq->category);
        $this->assertStringContainsString('<strong>mostly</strong>', $faq->answer);
        $this->assertStringNotContainsString('script', $faq->answer);
    }

    public function test_the_migration_replaces_the_old_questions_and_leaves_them_in_the_trash(): void
    {
        DB::table('faqs')->delete();
        $old = Faq::create(['question' => 'How do I book?', 'answer' => 'Old', 'sort_order' => 1, 'is_active' => true]);
        $same = Faq::create(['question' => 'Do I need travel insurance?', 'answer' => 'Old', 'sort_order' => 2, 'is_active' => true]);
        $page = Page::create(['slug' => 'faqs', 'title' => 'FAQs', 'seo_title' => 'FAQs']);
        $page->sections()->create(['key' => 'faq_list', 'sort_order' => 1, 'is_active' => true, 'data' => ['heading' => 'Frequently Asked Questions', 'text' => 'Answers taken from our Terms and Conditions, where you can read the full details.']]);

        $migration = require database_path('migrations/2026_12_30_000012_faq_categories_and_reference_faqs.php');
        $migration->up();
        $migration->up(); // running it again changes nothing

        $this->assertSame(22, Faq::count());
        $this->assertSame(2, Faq::onlyTrashed()->count());
        $this->assertTrue(Faq::onlyTrashed()->whereKey($old->id)->exists());
        $this->assertTrue(Faq::onlyTrashed()->whereKey($same->id)->exists());
        $this->assertNull(Faq::where('category', null)->first());
        $this->assertSame('Helpful answers to your most common Scotland travel questions, all in one place.', $page->sections()->first()->fresh()->data['text']);
    }

    public function test_the_migration_leaves_an_empty_table_for_the_seeder(): void
    {
        DB::table('faqs')->delete();

        (require database_path('migrations/2026_12_30_000012_faq_categories_and_reference_faqs.php'))->up();

        $this->assertSame(0, Faq::withTrashed()->count());
    }
}

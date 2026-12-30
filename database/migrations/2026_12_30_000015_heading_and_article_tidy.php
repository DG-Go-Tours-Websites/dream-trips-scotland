<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * SEO tidy-up on an existing database (the seeders only fill an empty one):
 *  - article section headings become h2 (they sat under the page title as h3);
 *  - the Luxury and Private Tours opening headings lose their full stop, the thank-you heading loses
 *    its stray spaces and the FAQs heading names the topic.
 * Every change applies only where the text is still the original, so staff edits are kept.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('articles')->get(['id', 'body']) as $article) {
            $body = (string) $article->body;
            if (stripos($body, '<h3') === false || stripos($body, '<h2') !== false) {
                continue;
            }

            $new = preg_replace(['/<h3(\s|>)/i', '/<\/h3>/i'], ['<h2$1', '</h2>'], $body);
            DB::table('articles')->where('id', $article->id)->update(['body' => $new]);
        }

        $this->change('luxury-tours', 'hero', 'highlight', 'Discerning Traveler.', 'Discerning Traveler');
        $this->change('private-tours', 'hero', 'highlight', 'Crafted for You.', 'Crafted for You');
        $this->change('thank-you', 'thank_you', 'heading', 'Tapadh leat ( Thank You )', 'Tapadh leat (Thank You)');
        $this->change('faqs', 'hero', 'heading', 'Your Questions,', 'Your Scotland Tour Questions,');
    }

    public function down(): void
    {
        // Nothing to undo: the old wording and heading levels were only a mistake.
    }

    private function change(string $slug, string $key, string $field, string $from, string $to): void
    {
        $page = DB::table('pages')->where('slug', $slug)->first();
        if (! $page) {
            return;
        }

        $row = DB::table('page_sections')->where('page_id', $page->id)->where('key', $key)->first();
        $data = $row ? (json_decode($row->data, true) ?: []) : [];
        if (! $row || ($data[$field] ?? null) !== $from) {
            return;
        }

        $data[$field] = $to;
        DB::table('page_sections')->where('id', $row->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    }
};

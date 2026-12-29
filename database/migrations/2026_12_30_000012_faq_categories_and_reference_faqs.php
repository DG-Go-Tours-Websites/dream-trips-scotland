<?php

use App\Models\Faq;
use App\Support\HtmlSanitizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The FAQs page copies the old site's 22 questions in 5 categories. Adds the category column,
 * moves the earlier questions to the Trash (staff can restore them) and adds the 22. An empty
 * table (a fresh install) is left to the seeder, and a database that already has categorised
 * questions is not touched again.
 */
return new class extends Migration
{
    private const OLD_INTRO = 'Answers taken from our Terms and Conditions, where you can read the full details.';

    private const NEW_INTRO = 'Helpful answers to your most common Scotland travel questions, all in one place.';

    public function up(): void
    {
        if (! Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('category', 120)->nullable()->after('id');
            });
        }

        if (! DB::table('faqs')->exists()) {
            return;
        }

        $rows = json_decode(file_get_contents(database_path('seeders/data/faqs.json')), true);
        if (Faq::withTrashed()->whereNotNull('category')->exists()) {
            return;
        }

        Faq::query()->get()->each->delete();
        foreach ($rows as $order => $row) {
            Faq::create([
                'category' => $row['category'],
                'question' => $row['question'],
                'answer' => HtmlSanitizer::clean($row['answer']),
                'sort_order' => $order + 1,
                'is_active' => true,
            ]);
        }

        $page = DB::table('pages')->where('slug', 'faqs')->first();
        $section = $page ? DB::table('page_sections')->where('page_id', $page->id)->where('key', 'faq_list')->first() : null;
        $data = $section ? (json_decode($section->data, true) ?: []) : [];
        if ($section && ($data['text'] ?? null) === self::OLD_INTRO) {
            $data['text'] = self::NEW_INTRO;
            DB::table('page_sections')->where('id', $section->id)->update(['data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
        }
    }

    public function down(): void
    {
        // The earlier questions are in the Trash; nothing to undo automatically.
    }
};

<?php

namespace Database\Seeders;

use App\Models\QuizStep;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;

/** The hero survey, with the wording and options of the previous site. */
class QuizSeeder extends Seeder
{
    public function run(MediaLibrary $media): void
    {
        // Seed only once so that edits made in the admin are never overwritten.
        if (QuizStep::exists()) {
            return;
        }

        $numbers = [...array_map(fn ($n) => [(string) $n, (string) $n], range(1, 20)), ['21+', '21+']];
        $flag = fn (string $source, string $name) => $media->fromSource($source, "{$name} flag", 50, 50)->id;

        // key => [question, type, options as [label, value, icon, media_id]]
        $steps = [
            'destination' => ['Would you like to visit Scotland or Ireland?', 'tiles', [
                ['Scotland', 'Scotland', 'flag', $flag('2026/10/scotland', 'Scotland')],
                ['Ireland', 'Ireland', 'flag', $flag('2026/10/ireland', 'Ireland')],
            ]],
            'season' => ['What time of year do you want to travel?', 'tiles', [
                ['Spring', 'Spring', 'flower'], ['Summer', 'Summer', 'sun'],
                ['Autumn', 'Autumn', 'leaf'], ['Winter', 'Winter', 'snow'],
            ]],
            'travel_style' => ['What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', 'Coach', 'bus'], ['Driving yourself', 'Self-drive', 'car'],
                ['With a tour guide driving', 'Private-chauffeur', 'wheel'], ["Don't know", 'Other', 'question'],
            ]],
            'group_size' => ['How many people are in your group?', 'select', $numbers],
            'nights' => ['How many nights do you want to stay for?', 'select', $numbers],
            'flights' => ['Have you flights booked?', 'tiles', [
                ['Yes', 'Yes', 'check-circle'], ['No', 'No', 'x-circle'],
            ]],
            'budget' => ['Have you a budget in mind for your trip?', 'tiles', [
                ['1k pp', '1k pp', 'money-1'], ['2k pp', '2k pp', 'money-2'], ['3k pp', '3k pp', 'money-3'],
            ]],
            'likelihood' => ['How likely are you to come to Ireland or Scotland?', 'tiles', [
                ["I'm 80% sure I'm going", 'Im 80 sure Im going', 'thumbs-up'], ["I'm 50/50", 'Im 50-50', 'scale'],
                ['Unsure just researching', 'Unsure just researching', 'search'],
            ]],
        ];

        $order = 0;
        foreach ($steps as $key => [$question, $type, $options]) {
            $step = QuizStep::create(['key' => $key, 'question' => $question, 'type' => $type, 'sort_order' => ++$order]);

            foreach ($options as $position => $option) {
                $step->options()->create([
                    'label' => $option[0],
                    'value' => $option[1],
                    'icon' => $option[2] ?? null,
                    'media_id' => $option[3] ?? null,
                    'sort_order' => $position + 1,
                ]);
            }
        }
    }
}

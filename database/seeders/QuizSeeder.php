<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizStep;
use App\Services\MediaLibrary;
use Illuminate\Database\Seeder;

/** The hero survey, with the wording, options and icons of the previous site. */
class QuizSeeder extends Seeder
{
    /** The original site's option icons (seed media 2026/12/quiz/{name}), with their alt text. */
    private const ICONS = [
        'spring' => 'Spring flowers', 'summer' => 'Summer beach', 'autumn' => 'Autumn leaves', 'winter' => 'Winter snowflake',
        'coach' => 'Coach', 'self-drive' => 'Car', 'chauffeur' => 'Steering wheel', 'dont-know' => 'Question mark',
        'yes' => 'Yes', 'no' => 'No', 'budget-1k' => '1k per person', 'budget-2k' => '2k per person', 'budget-3k' => '3k per person',
        'sure-80' => '80 per cent sure', 'sure-50' => '50/50', 'unsure' => 'Unsure',
    ];

    /** Option value => icon file, for a survey that already exists. Only options with no image are filled. */
    private const BY_VALUE = [
        'Spring' => 'spring', 'Summer' => 'summer', 'Autumn' => 'autumn', 'Winter' => 'winter',
        'Coach' => 'coach', 'Self-drive' => 'self-drive', 'Private-chauffeur' => 'chauffeur', 'Other' => 'dont-know',
        'Yes' => 'yes', 'No' => 'no', '1k pp' => 'budget-1k', '2k pp' => 'budget-2k', '3k pp' => 'budget-3k',
        'Im 80 sure Im going' => 'sure-80', 'Im 50-50' => 'sure-50', 'Unsure just researching' => 'unsure',
    ];

    public function run(MediaLibrary $media): void
    {
        // Seed only once so that edits made in the admin are never overwritten.
        if (QuizStep::withTrashed()->exists()) {
            $this->addIcons($media);

            return;
        }

        $numbers = [...array_map(fn ($n) => [(string) $n, (string) $n], range(1, 20)), ['21+', '21+']];
        $icon = fn (string $name) => $media->fromSource("2026/12/quiz/{$name}", self::ICONS[$name], 50, 50)->id;
        $flag = fn (string $source, string $name) => $media->fromSource($source, "{$name} flag", 50, 50)->id;

        // key => [question, type, options as [label, value, icon, media_id]]
        $steps = [
            'destination' => ['Would you like to visit Scotland or Ireland?', 'tiles', [
                ['Scotland', 'Scotland', 'flag', $flag('2026/10/scotland', 'Scotland')],
                ['Ireland', 'Ireland', 'flag', $flag('2026/10/ireland', 'Ireland')],
            ]],
            'season' => ['What time of year do you want to travel?', 'tiles', [
                ['Spring', 'Spring', 'flower', $icon('spring')], ['Summer', 'Summer', 'sun', $icon('summer')],
                ['Autumn', 'Autumn', 'leaf', $icon('autumn')], ['Winter', 'Winter', 'snow', $icon('winter')],
            ]],
            'travel_style' => ['What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', 'Coach', 'bus', $icon('coach')], ['Driving yourself', 'Self-drive', 'car', $icon('self-drive')],
                ['With a tour guide driving', 'Private-chauffeur', 'wheel', $icon('chauffeur')], ["Don't know", 'Other', 'question', $icon('dont-know')],
            ]],
            'group_size' => ['How many people are in your group?', 'select', $numbers],
            'nights' => ['How many nights do you want to stay for?', 'select', $numbers],
            'flights' => ['Have you flights booked?', 'tiles', [
                ['Yes', 'Yes', 'check-circle', $icon('yes')], ['No', 'No', 'x-circle', $icon('no')],
            ]],
            'budget' => ['Have you a budget in mind for your trip?', 'tiles', [
                ['1k pp', '1k pp', 'money-1', $icon('budget-1k')], ['2k pp', '2k pp', 'money-2', $icon('budget-2k')], ['3k pp', '3k pp', 'money-3', $icon('budget-3k')],
            ]],
            'likelihood' => ['How likely are you to come to Ireland or Scotland?', 'tiles', [
                ["I'm 80% sure I'm going", 'Im 80 sure Im going', 'thumbs-up', $icon('sure-80')], ["I'm 50/50", 'Im 50-50', 'scale', $icon('sure-50')],
                ['Unsure just researching', 'Unsure just researching', 'search', $icon('unsure')],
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

    private function addIcons(MediaLibrary $media): void
    {
        $ids = QuizStep::whereIn('key', ['season', 'travel_style', 'flights', 'budget', 'likelihood'])->pluck('id');

        foreach (self::BY_VALUE as $value => $name) {
            QuizOption::whereNull('media_id')->whereIn('quiz_step_id', $ids)->where('value', $value)
                ->update(['media_id' => $media->fromSource("2026/12/quiz/{$name}", self::ICONS[$name], 50, 50)->id]);
        }
    }
}

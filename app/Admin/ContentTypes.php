<?php

namespace App\Admin;

use App\Models\Article;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Partner;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\TourType;

/**
 * The simple lists edited by Admin\ContentController. To add a field, add it here (and to
 * the database); the list and the form are built from this description.
 *
 * Field keys: name, label, type (see the admin field component), rules, help, options, required.
 */
class ContentTypes
{
    public static function all(): array
    {
        $active = ['name' => 'is_active', 'label' => 'Show on the website', 'type' => 'checkbox'];
        $order = ['name' => 'sort_order', 'label' => 'Position', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:100000'], 'help' => 'Lower numbers come first.'];
        $image = fn (string $name = 'media_id', string $label = 'Image') => ['name' => $name, 'label' => $label, 'type' => 'media', 'rules' => ['nullable', 'integer', 'exists:media,id']];
        $text = fn (string $name, string $label, bool $required = false, int $max = 255) => ['name' => $name, 'label' => $label, 'type' => 'text', 'required' => $required, 'rules' => [$required ? 'required' : 'nullable', 'string', "max:{$max}"]];
        $area = fn (string $name, string $label, bool $required = false, int $max = 5000) => ['type' => 'textarea'] + $text($name, $label, $required, $max);
        $seo = [
            $text('seo_title', 'Search title'),
            $area('meta_description', 'Search description', false, 500),
            ['name' => 'noindex', 'label' => 'Hide from search engines', 'type' => 'checkbox'],
        ];

        return [
            'tour-types' => [
                'label' => 'Tour types', 'singular' => 'tour type', 'model' => TourType::class, 'title' => 'name', 'order' => true,
                'columns' => ['slug' => 'Address'],
                'fields' => [
                    $text('name', 'Name', true),
                    ['name' => 'slug', 'label' => 'Address', 'type' => 'slug', 'from' => 'name', 'locked' => true, 'help' => 'The page address, for example self-drive. It cannot be changed later.'],
                    $text('packages_heading', 'Heading above its packages', true),
                    $area('packages_intro', 'Introduction above its packages'),
                    $text('tagline', 'Line on the home page card'),
                    $text('best_for', '"Best for" line'),
                    $image(label: 'Home page card image'),
                    $order, $active,
                ],
            ],
            'destinations' => [
                'label' => 'Destinations', 'singular' => 'destination', 'model' => Destination::class, 'title' => 'name', 'order' => true,
                'columns' => ['slug' => 'Filter value'],
                'fields' => [
                    $text('name', 'Name', true),
                    ['name' => 'slug', 'label' => 'Filter value', 'type' => 'slug', 'from' => 'name', 'help' => 'Used in the package list address. Leave blank to make it from the name.'],
                    $order,
                ],
            ],
            'articles' => [
                'label' => 'Articles', 'singular' => 'article', 'model' => Article::class, 'title' => 'title', 'order' => false,
                'columns' => ['slug' => 'Address', 'published_on' => 'Date', 'is_published' => 'Published'],
                'fields' => [
                    $text('title', 'Title', true),
                    ['name' => 'slug', 'label' => 'Address', 'type' => 'slug', 'from' => 'title', 'not_in' => Page::class, 'help' => 'Changing the address breaks links to the old one.'],
                    ['name' => 'published_on', 'label' => 'Date', 'type' => 'date', 'rules' => ['nullable', 'date']],
                    $image(),
                    $area('excerpt', 'Short summary', false, 500),
                    ['name' => 'body', 'label' => 'Text', 'type' => 'richtext', 'rules' => ['nullable', 'string', 'max:100000']],
                    ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox'],
                    ...$seo,
                ],
            ],
            'testimonials' => [
                'label' => 'Testimonials', 'singular' => 'testimonial', 'model' => Testimonial::class, 'title' => 'name', 'order' => true,
                'columns' => ['context' => 'Shown on', 'is_active' => 'Shown'],
                'group' => 'context',
                'fields' => [
                    ['name' => 'context', 'label' => 'Shown on', 'type' => 'select', 'required' => true, 'options' => self::testimonialContexts()],
                    $text('name', 'Name', true),
                    $text('trip', 'Trip (line under the name)'),
                    $text('title', 'Review title'),
                    $text('date_label', 'Date as shown', false, 60),
                    $area('quote', 'Review, in the guest\'s own words', true),
                    ['name' => 'rating', 'label' => 'Stars', 'type' => 'select', 'required' => true, 'options' => [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1']],
                    $image(label: 'Photo (only with permission)'),
                    $order, $active,
                ],
            ],
            'team' => [
                'label' => 'Staff', 'singular' => 'staff member', 'model' => TeamMember::class, 'title' => 'name', 'order' => true,
                'columns' => ['page' => 'Page', 'is_active' => 'Shown'],
                'group' => 'page',
                'fields' => [
                    ['name' => 'page', 'label' => 'Page', 'type' => 'select', 'required' => true, 'options' => ['meet-the-team' => 'Meet The Team', 'travel-agents' => 'Travel Agents']],
                    $text('name', 'Name', true),
                    $area('bio', 'About them'),
                    ['help' => 'Shown in a pop-up when a visitor presses "See More" on the card. Leave a blank line between paragraphs. Empty: no button.'] + $area('details', 'Full story (See More)', max: 8000),
                    $image(label: 'Photo'),
                    $order, $active,
                ],
            ],
            'partners' => [
                'label' => 'Partners', 'singular' => 'partner', 'model' => Partner::class, 'title' => 'name', 'order' => true,
                'columns' => ['is_active' => 'Shown'],
                'fields' => [
                    $text('name', 'Name', true),
                    ['name' => 'url', 'label' => 'Website', 'type' => 'url', 'rules' => ['nullable', 'url:http,https', 'max:255']],
                    $image(label: 'Logo'),
                    $order, $active,
                ],
            ],
            'faqs' => [
                'label' => 'FAQs', 'singular' => 'question', 'model' => Faq::class, 'title' => 'question', 'order' => true,
                'columns' => ['category' => 'Category', 'is_active' => 'Shown'],
                'fields' => [
                    $text('category', 'Category', false, 120) + ['help' => 'The heading the question sits under on the FAQs page. Questions with the same category are grouped, in position order.'],
                    $text('question', 'Question', true),
                    ['type' => 'richtext'] + $area('answer', 'Answer', true),
                    $order, $active,
                ],
            ],
        ];
    }

    public static function testimonialContexts(): array
    {
        return [
            'home' => 'Home page',
            'self-drive' => 'Self Drive page',
            'chauffeur' => 'Chauffeur Driven page',
            'coach' => 'Coach tour pages',
            'small-group' => 'About Us page',
            'stories' => 'Dated reviews (group and help pages)',
            'customers' => 'Review cards (group, help and package pages)',
            'agents' => 'Travel Agents page',
        ];
    }
}

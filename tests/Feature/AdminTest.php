<?php

namespace Tests\Feature;

use App\Admin\ContentTypes;
use App\Models\AdminUser;
use App\Models\Article;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\TourType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = AdminUser::create(['name' => 'Staff', 'email' => 'staff@example.com', 'password' => 'correct-horse-battery']);
    }

    public function test_every_admin_address_requires_signing_in(): void
    {
        $checked = 0;
        foreach (Route::getRoutes() as $route) {
            $name = (string) $route->getName();
            if (! str_starts_with($name, 'admin.') || str_starts_with($name, 'admin.login') || in_array($name, ['admin.two-factor', 'admin.two-factor.verify', 'admin.passkey.options', 'admin.passkey.login'], true)) {
                continue;
            }
            $address = '/'.preg_replace(['/\{type\}/', '/\{[a-z]+\}/'], ['faqs', '1'], $route->uri());
            $method = $route->methods()[0];

            $response = $this->call($method, $address, ['_token' => csrf_token()]);

            // Route model binding may answer 404 for a record that does not exist: also a refusal.
            $this->assertContains($response->status(), [302, 404], "{$method} {$address}");
            if ($response->status() === 302) {
                $response->assertRedirect(route('admin.login'));
            }
            $checked++;
        }

        $this->assertGreaterThan(50, $checked);
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_signing_in_and_out(): void
    {
        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($this->admin);
        $this->assertNotNull($this->admin->fresh()->last_login_at);

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_repeated_wrong_passwords_are_blocked_even_for_the_right_one(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => 'staff@example.com', 'password' => 'correct-horse-battery'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_every_screen_opens(): void
    {
        $this->actingAs($this->admin);
        $enquiry = $this->enquiry();
        $package = Package::create(['title' => 'Tour', 'slug' => 'tour']);
        $package->itineraryDays()->create(['title' => 'Day 1']);
        $media = Media::create(['alt' => 'Photo', 'width' => 10, 'height' => 10, 'is_placeholder' => true, 'source' => 'a/b']);
        $page = Page::create(['slug' => 'home', 'title' => 'Home']);
        $page->sections()->create(['key' => 'features', 'data' => ['items' => [['icon' => 'phone', 'title' => 'A', 'text' => 'B']], 'image' => $media->id, 'shared' => 'home.features']]);
        QuizStep::create(['key' => 'season', 'question' => 'When?'])->options()->create(['label' => 'Summer', 'value' => 'Summer']);

        $addresses = ['/admin', '/admin/enquiries', "/admin/enquiries/{$enquiry->id}", '/admin/packages', '/admin/packages/create',
            "/admin/packages/{$package->id}/edit", '/admin/pages', "/admin/pages/{$page->id}/edit", '/admin/survey', '/admin/media',
            "/admin/media/{$media->id}/edit", '/admin/media/picker', '/admin/settings', '/admin/users', '/admin/users/create', "/admin/users/{$this->admin->id}/edit"];

        foreach (ContentTypes::all() as $type => $config) {
            $addresses[] = "/admin/content/{$type}";
            $addresses[] = "/admin/content/{$type}/create";
        }

        foreach ($addresses as $address) {
            $this->get($address)->assertOk();
        }
    }

    public function test_the_inbox_filters_updates_exports_and_deletes_enquiries(): void
    {
        $this->actingAs($this->admin);
        $ada = $this->enquiry(['first_name' => 'Ada', 'source' => 'google']);
        $this->enquiry(['first_name' => '=cmd', 'email' => 'other@example.com', 'status' => 'won']);

        $this->get('/admin/enquiries?status=new&source=google&q=ada')->assertSee('Ada')->assertDontSee('other@example.com');

        $this->patch("/admin/enquiries/{$ada->id}", ['status' => 'quoted'])->assertSessionHasNoErrors();
        $this->post("/admin/enquiries/{$ada->id}/notes", ['body' => 'Rang them'])->assertSessionHasNoErrors();
        $this->assertSame('quoted', $ada->fresh()->status);
        $this->assertSame($this->admin->id, $ada->notes()->sole()->admin_user_id);

        $csv = $this->get('/admin/enquiries/export')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=cmd", $csv);        // not run as a formula
        $this->assertStringContainsString("'+12125550147", $csv);
        $this->assertStringContainsString('Exact consent wording', $csv);
        $this->assertStringContainsString('Rang them', $csv);

        $this->delete("/admin/enquiries/{$ada->id}")->assertRedirect(route('admin.enquiries.index'));
        $this->assertModelMissing($ada);
        $this->assertDatabaseCount('enquiry_notes', 0);
    }

    public function test_each_form_exports_its_own_csv_with_its_own_columns(): void
    {
        $this->actingAs($this->admin);
        $this->enquiry(['form_name' => 'Hero quiz', 'first_name' => 'Zoë', 'created_at' => '2026-12-01 09:00:00', 'quiz_answers' => [
            ['key' => 'season', 'question' => 'What time of year?', 'answer' => 'Summer, maybe autumn'],
            ['key' => 'budget', 'question' => 'Have you a budget?', 'answer' => '£2k pp'],
        ]]);
        $this->enquiry(['form_name' => 'Contact page', 'first_name' => 'Seán', 'created_at' => '2026-12-02 09:00:00',
            'special_request' => "Line one, with a comma\nLine \"two\" — 日本語"]);
        $this->enquiry(['form_name' => 'Contact page', 'first_name' => 'Old', 'created_at' => '2025-01-01 09:00:00', 'status' => 'won']);
        $today = now()->format('Y-m-d');

        // The list has a form filter, and the export panel a button per form.
        $this->get('/admin/enquiries?form=Hero+quiz')->assertSee('Zoë')->assertDontSee('Seán')
            ->assertSee('Export to CSV…')->assertSee('name="form" value="Contact page"', false);

        $response = $this->get('/admin/enquiries/export?form=Contact+page&token=abc123xyz9');
        $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertHeader('content-disposition', "attachment; filename=contact-page-form-enquiries-{$today}.csv")
            ->assertCookie('export_token', 'abc123xyz9', false);
        $csv = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);

        $rows = $this->csvRows($csv);
        $this->assertSame(['ID', 'Received (UTC)', 'Status', 'Form', 'First name', 'Last name', 'Email', 'Phone'], array_slice($rows[0], 0, 8));
        $this->assertContains('Message / special request', $rows[0]);
        $this->assertNotContains('What time of year?', $rows[0]); // survey questions only in the quiz file
        $this->assertNotContains('Travel date', $rows[0]);        // no contact enquiry has one
        $this->assertCount(3, $rows);                             // header and the two contact enquiries
        $sean = collect($rows)->first(fn ($row) => ($row[4] ?? '') === 'Seán');
        $sean = array_combine($rows[0], $sean);
        $this->assertSame("Line one, with a comma\nLine \"two\" — 日本語", $sean['Message / special request']);
        $this->assertSame('New', $sean['Status']);

        // Dates and other filters narrow the file.
        $this->assertCount(2, $this->csvRows($this->get('/admin/enquiries/export?form=Contact+page&from=2026-12-01&to=2026-12-31')->streamedContent()));
        $this->assertCount(2, $this->csvRows($this->get('/admin/enquiries/export?form=Contact+page&status=won')->streamedContent()));

        // The quiz file has a column per survey question.
        $response = $this->get('/admin/enquiries/export?form=Hero+quiz')
            ->assertHeader('content-disposition', "attachment; filename=hero-quiz-form-enquiries-{$today}.csv");
        $quiz = $this->csvRows($response->streamedContent());
        $row = array_combine($quiz[0], $quiz[1]);
        $this->assertSame(['Summer, maybe autumn', '£2k pp', 'Zoë'], [$row['What time of year?'], $row['Have you a budget?'], $row['First name']]);
        $this->assertNotContains('Message / special request', $quiz[0]);

        // No form chosen: every enquiry, under the general name.
        $response = $this->get('/admin/enquiries/export')->assertHeader('content-disposition', "attachment; filename=enquiries-{$today}.csv");
        $this->assertCount(4, $this->csvRows($response->streamedContent()));
    }

    /** Parse a CSV download (quoted values may hold line breaks), without its BOM. */
    private function csvRows(string $csv): array
    {
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, preg_replace('/^\xEF\xBB\xBF/', '', $csv));
        rewind($stream);
        $rows = [];
        while (($row = fgetcsv($stream, escape: '')) !== false) {
            $rows[] = $row;
        }

        return $rows;
    }

    public function test_the_sign_in_screen_shows_the_form_with_a_password_toggle_and_errors(): void
    {
        $this->get('/admin/login')->assertOk()
            ->assertSee('Welcome back')->assertSee('data-login', false)->assertSee('id="toggle-password"', false)
            ->assertSee('name="remember"', false);

        $this->from('/admin/login')->post('/admin/login', ['email' => 'nobody@example.com', 'password' => 'wrong-password-123'])
            ->assertRedirect('/admin/login')->assertSessionHasErrors('email');
        $this->followingRedirects()->post('/admin/login', ['email' => 'nobody@example.com', 'password' => 'wrong-password-123'])->assertSee('role="alert"', false)->assertSee('nobody@example.com');
    }

    public function test_a_package_can_be_added_edited_and_duplicated(): void
    {
        $this->actingAs($this->admin);
        $media = Media::create(['alt' => 'Old', 'width' => 10, 'height' => 10]);
        $form = [
            'title' => 'Glen Tour', 'slug' => '', 'currency' => 'usd', 'review_noun' => 'Reviews', 'price' => 999,
            'description' => '<p onclick="x()">Hello <script>bad()</script><a href="javascript:alert(1)">link</a></p>',
            'highlights' => "One\n\n Two ", 'is_published' => '1', 'is_featured' => '0', 'noindex' => '0',
            'gallery' => [['media_id' => $media->id, 'alt' => 'A glen']],
            'itinerary' => [['title' => 'Day 1', 'body' => 'Go', 'media_ids' => [$media->id]]],
            'faqs' => [['question' => 'Why?', 'answer' => 'Because']],
            'form_complete' => '1',
        ];

        $this->post('/admin/packages', $form)->assertSessionHasNoErrors();
        $package = Package::sole();
        $this->assertSame('glen-tour', $package->slug);
        $this->assertSame('USD', $package->currency);
        $this->assertSame(['One', 'Two'], $package->highlights);
        $this->assertSame('<p>Hello link</p>', $package->description);
        $this->assertSame('A glen', $media->fresh()->alt);
        $this->assertSame([$media->id], $package->itineraryDays()->sole()->media_ids);
        $this->get('/package/glen-tour')->assertSee('Day 1')->assertSee('Because');

        $this->put("/admin/packages/{$package->id}", ['price' => 1099, 'itinerary' => [], 'gallery' => [['media_id' => $media->id, 'alt' => '']]] + $form)
            ->assertSessionHasErrors('gallery.0.alt');
        $this->put("/admin/packages/{$package->id}", ['price' => 1099, 'itinerary' => []] + $form)->assertSessionHasNoErrors();
        $this->assertSame(1099, $package->fresh()->price);
        $this->assertSame(0, $package->itineraryDays()->count());

        $this->post("/admin/packages/{$package->id}/duplicate")->assertRedirect();
        $copy = Package::where('slug', 'glen-tour-copy')->sole();
        $this->assertFalse($copy->is_published);
        $this->assertSame(1, $copy->faqs()->count());

        $this->patch("/admin/packages/{$copy->id}/toggle", ['field' => 'is_published']);
        $this->assertTrue($copy->fresh()->is_published);

        $this->delete("/admin/packages/{$copy->id}");
        $this->assertSoftDeleted($copy);
    }

    public function test_the_edit_button_opens_a_filled_form_and_saving_changes_the_same_package(): void
    {
        $this->actingAs($this->admin);
        $photo = Media::create(['alt' => 'Loch', 'width' => 10, 'height' => 10]);
        $package = Package::create([
            'title' => 'Loch Tour', 'slug' => 'loch-tour', 'price' => 1500, 'regular_price' => 1800, 'currency' => 'USD',
            'review_noun' => 'Reviews', 'is_published' => true, 'inclusions' => ['Hotels'], 'exclusions' => ['Flights'],
            'hero_media_id' => $photo->id,
        ]);
        $package->itineraryDays()->create(['title' => 'Day 1 Arrive', 'body' => 'Meet the guide', 'media_ids' => [$photo->id], 'sort_order' => 1]);

        // The list has an Edit button beside View, Duplicate and Delete.
        $this->get('/admin/packages')->assertOk()
            ->assertSee('href="'.route('admin.packages.edit', $package).'"', false)
            ->assertSeeInOrder(['>Edit<', '>View<', '>Duplicate<', '>Delete<'], false);

        // The form is filled with what is saved, and has Cancel.
        $this->get(route('admin.packages.edit', $package))->assertOk()
            ->assertSee('value="Loch Tour"', false)->assertSee('value="1800"', false)
            ->assertSee('Hotels')->assertSee('Flights')->assertSee('Day 1 Arrive')->assertSee('Meet the guide')
            ->assertSee('data-discard>Cancel</a>', false);

        $form = [
            'title' => 'Loch Tour Updated', 'slug' => 'loch-tour', 'currency' => 'USD', 'review_noun' => 'Reviews',
            'price' => 1400, 'regular_price' => 1800, 'inclusions' => "Hotels\nBreakfast", 'exclusions' => 'Flights',
            'hero_media_id' => $photo->id, 'is_published' => '1', 'is_featured' => '0', 'noindex' => '0',
            'itinerary' => [['title' => 'Day 1 Arrive in Edinburgh', 'body' => 'New text', 'media_ids' => [$photo->id]]],
            'form_complete' => '1',
        ];

        // A bad value is refused and nothing changes.
        $this->from(route('admin.packages.edit', $package))->put(route('admin.packages.update', $package), ['title' => ''] + $form)
            ->assertRedirect(route('admin.packages.edit', $package))->assertSessionHasErrors('title');
        $this->assertSame('Loch Tour', $package->fresh()->title);

        $this->put(route('admin.packages.update', $package), $form)
            ->assertRedirect(route('admin.packages.edit', $package))
            ->assertSessionHas('status', '“Loch Tour Updated” saved. The changes are live on the website.');

        $this->assertSame(1, Package::count());
        $package->refresh();
        $this->assertSame(['Hotels', 'Breakfast'], $package->inclusions);
        $this->assertSame(1400, $package->price);
        $this->assertSame('New text', $package->itineraryDays()->sole()->body);
        $this->get('/admin/packages')->assertSee('Loch Tour Updated');
        $this->get('/package/loch-tour')->assertOk()->assertSee('Loch Tour Updated')->assertSee('Day 1 Arrive in Edinburgh');
    }

    public function test_content_lists_can_be_edited_and_reordered(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/content/testimonials', ['context' => 'home', 'name' => 'First', 'quote' => 'Good', 'rating' => 5, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->post('/admin/content/testimonials', ['context' => 'home', 'name' => 'Second', 'quote' => 'Great', 'rating' => 4, 'is_active' => 1])->assertSessionHasNoErrors();
        [$first, $second] = Testimonial::orderBy('sort_order')->get()->all();

        $this->patch("/admin/content/testimonials/{$second->id}/move", ['direction' => 'up']);
        $this->assertSame(['Second', 'First'], Testimonial::orderBy('sort_order')->pluck('name')->all());

        $this->put("/admin/content/testimonials/{$first->id}", ['context' => 'nowhere', 'name' => 'First', 'quote' => 'Good', 'rating' => 5])->assertSessionHasErrors('context');
        $this->delete("/admin/content/testimonials/{$first->id}");
        $this->assertSoftDeleted($first);

        // An article cannot take the address of a page.
        Page::create(['slug' => 'about-us', 'title' => 'About']);
        $this->post('/admin/content/articles', ['title' => 'About us', 'slug' => 'about-us'])->assertSessionHasErrors('slug');
        $this->post('/admin/content/articles', ['title' => 'Our Lochs', 'body' => '<h2>Loch</h2><script>x</script>', 'is_published' => 1])->assertSessionHasNoErrors();
        $this->assertSame('<h2>Loch</h2>', Article::sole()->body);

        // A tour type keeps its address once created.
        $this->post('/admin/content/tour-types', ['name' => 'Rail', 'packages_heading' => 'Rail'])->assertSessionHasNoErrors();
        $type = TourType::sole();
        $this->put("/admin/content/tour-types/{$type->id}", ['name' => 'Rail Tours', 'slug' => 'changed', 'packages_heading' => 'Rail'])->assertSessionHasNoErrors();
        $this->assertSame('rail', $type->fresh()->slug);

        $this->get('/admin/content/nonsense')->assertNotFound();
    }

    public function test_every_page_in_the_list_has_an_edit_button_that_opens_its_editor(): void
    {
        $this->actingAs($this->admin);
        $about = Page::create(['slug' => 'about-us', 'title' => 'About']);
        $contact = Page::create(['slug' => 'contact-us', 'title' => 'Contact']);

        $list = $this->get('/admin/pages')->assertOk();

        foreach ([$about, $contact] as $page) {
            $list->assertSee('<a class="btn btn-small" href="'.route('admin.pages.edit', $page).'">Edit', false);
            $this->get("/admin/pages/{$page->id}/edit")->assertOk()->assertSee($page->title);
        }
    }

    public function test_page_wording_can_be_changed_without_changing_a_sections_structure(): void
    {
        $this->actingAs($this->admin);
        $page = Page::create(['slug' => 'about-us', 'title' => 'About']);
        $section = $page->sections()->create(['key' => 'story', 'data' => [
            'type' => 'split', 'heading' => 'Old', 'image' => 5, 'paragraphs' => ['One', 'Two'], 'image_side' => 'left',
        ]]);

        $this->put("/admin/pages/{$page->id}", [
            'title' => 'About', 'seo_title' => 'New search title', 'noindex' => '0', 'form_complete' => '1',
            'sections' => [$section->id => ['is_active' => '1', 'sort_order' => 3, 'data' => [
                'type' => 'hacked', 'heading' => 'New <b>heading</b>', 'image' => '', 'extra' => 'ignored',
                'paragraphs' => [1001 => 'Two', 0 => 'One changed', 1002 => 'Three'],
            ]]],
        ])->assertSessionHasNoErrors();

        $this->assertSame('New search title', $page->fresh()->seo_title);
        $this->assertSame(3, $section->fresh()->sort_order);
        $this->assertSame([
            'type' => 'split', 'heading' => 'New heading', 'image' => null,
            'paragraphs' => ['Two', 'One changed', 'Three'], 'image_side' => 'left',
        ], $section->fresh()->data);
    }

    public function test_the_survey_can_be_edited(): void
    {
        $this->actingAs($this->admin);

        $this->post('/admin/survey/steps', ['new' => ['question' => 'How many dogs?', 'type' => 'tiles']])->assertSessionHasNoErrors();
        $step = QuizStep::sole();
        $this->assertFalse($step->is_active);

        $this->post("/admin/survey/steps/{$step->id}/options", ["new{$step->id}" => ['label' => 'One', 'icon' => 'flag']])->assertSessionHasNoErrors();
        $option = $step->options()->sole();
        $this->put("/admin/survey/options/{$option->id}", ["option{$option->id}" => ['label' => 'Just one', 'icon' => '', 'is_active' => 1]]);
        $this->put("/admin/survey/steps/{$step->id}", ["step{$step->id}" => ['question' => 'Dogs?', 'type' => 'select', 'is_active' => 1]]);

        $this->assertSame(['Just one', 'One'], [$option->fresh()->label, $option->fresh()->value]);
        $this->assertSame(['how_many_dogs', 'Dogs?', true], [$step->fresh()->key, $step->fresh()->question, $step->fresh()->is_active]);

        $this->delete("/admin/survey/steps/{$step->id}");
        $this->assertSoftDeleted($step);
    }

    public function test_images_are_checked_resized_and_kept_while_used(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $this->post('/admin/media', ['files' => [UploadedFile::fake()->create('shell.php', 5, 'application/x-php')]])->assertSessionHasErrors('files.0');
        $this->post('/admin/media', ['files' => [UploadedFile::fake()->create('fake.jpg', 5, 'text/plain')]])->assertSessionHasErrors('files.0');

        $this->postJson('/admin/media', ['files' => [UploadedFile::fake()->image('Loch Ness.jpg', 1000, 600)]])
            ->assertOk()->assertJsonPath('items.0.alt', 'Loch Ness');
        $media = Media::sole();
        $this->assertSame([480, 640, 800, 1000], $media->variants);
        Storage::disk('public')->assertExists("{$media->directory}/480.webp");

        $package = Package::create(['title' => 'Tour', 'slug' => 'tour', 'card_media_id' => $media->id]);
        $this->delete("/admin/media/{$media->id}")->assertSessionHas('error');
        $this->assertModelExists($media);

        $package->delete();
        $this->delete("/admin/media/{$media->id}")->assertRedirect(route('admin.media.index'));
        // In the Trash the files stay, so it can come back.
        $this->assertSoftDeleted($media);
        Storage::disk('public')->assertExists("{$media->directory}/480.webp");
    }

    public function test_settings_are_validated(): void
    {
        $this->actingAs($this->admin);
        $form = [
            'brand_name' => 'Brand', 'legal_name' => 'Legal Ltd', 'phone' => '+1 800 555 0100', 'email' => 'a@example.com',
            'default_seo_title' => 'Title', 'default_meta_description' => 'Description',
        ];

        $this->put('/admin/settings', ['gtm_id' => '<script>', 'notification_emails' => 'a@example.com, nope'] + $form)
            ->assertSessionHasErrors(['gtm_id', 'notification_emails']);
        $this->put('/admin/settings', ['gtm_id' => 'GTM-ABC1234'] + $form)->assertSessionHasNoErrors();
        $this->assertSame('GTM-ABC1234', Setting::find('gtm_id')->value);
    }

    public function test_user_accounts_are_protected(): void
    {
        $this->actingAs($this->admin);

        $this->delete("/admin/users/{$this->admin->id}")->assertSessionHas('error');
        $this->post('/admin/users', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors('password');
        $this->post('/admin/users', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'A-long-password-1!', 'password_confirmation' => 'A-long-password-1!'])
            ->assertSessionHasNoErrors();
        $other = AdminUser::where('email', 'new@example.com')->sole();
        $this->assertTrue(Hash::check('A-long-password-1!', $other->password));

        // Editing without a password keeps the old one.
        $this->put("/admin/users/{$other->id}", ['name' => 'Renamed', 'email' => 'new@example.com'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('A-long-password-1!', $other->fresh()->password));

        $this->delete("/admin/users/{$other->id}")->assertSessionHas('status');
        $this->assertModelMissing($other);
    }

    private function enquiry(array $values = []): Enquiry
    {
        return Enquiry::create($values + [
            'form_name' => 'Contact page', 'first_name' => 'Sam', 'last_name' => 'Lee', 'email' => 'sam@example.com',
            'phone' => '+12125550147', 'phone_country' => 'US', 'consent' => true, 'consent_text' => 'Exact consent wording',
            'consent_version' => '1', 'consented_at' => now(),
        ]);
    }
}

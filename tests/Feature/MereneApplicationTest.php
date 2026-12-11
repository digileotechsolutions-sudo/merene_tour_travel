<?php

namespace Tests\Feature;

use App\Models\ConsultationRequest;
use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PDO;
use Tests\TestCase;

class MereneApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_preserves_main_content_and_assets(): void
    {
        $response = $this->get('/');
        $response
            ->assertOk()
            ->assertSee('Planning to Travel')
            ->assertSee('Poppins', false)
            ->assertSee('destinations')
            ->assertSee('/blog', false)
            ->assertSee('/gallery', false)
            ->assertSee('data-hero-carousel', false)
            ->assertSee('data-carousel-next', false)
            ->assertSee('about-us.jpeg', false)
            ->assertSee('flags/ke.png', false)
            ->assertSee('Rome')
            ->assertSee('Turkey')
            ->assertSee('Saudi Arabia');

        $images = File::files(public_path('IMG'));
        $this->assertCount(15, $images);
        $this->assertFileExists(public_path('about-us.jpeg'));
        foreach ($images as $image) {
            $response->assertSee('IMG/'.rawurlencode($image->getFilename()), false);
        }
    }

    public function test_search_engines_can_discover_public_pages(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $baseUrl = rtrim((string) config('app.url'), '/');

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.$baseUrl.'/sitemap.xml');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.$baseUrl.'/</loc>', false)
            ->assertSee('<loc>'.$baseUrl.'/destinations/rome</loc>', false)
            ->assertDontSee('<loc>'.$baseUrl.'/admin', false);

        $this->get('/blog?campaign=summer')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.$baseUrl.'/blog">', false)
            ->assertDontSee('campaign=summer', false);
    }

    public function test_nonproduction_robots_prevent_search_indexing(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee("User-agent: *\nDisallow: /\n");
    }

    public function test_blog_page_shows_admin_managed_posts_and_an_empty_state(): void
    {
        $this->get('/blog')
            ->assertOk()
            ->assertSee('Travel insights and stories')
            ->assertSee('No articles have been published yet.')
            ->assertSee('Poppins', false);

        SiteContent::query()->create([
            'kind' => 'blog',
            'title' => 'Preparing for your first trip',
            'body' => "Keep your documents ready.\n<script>alert('not executable')</script>",
        ]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('Preparing for your first trip')
            ->assertSee('Keep your documents ready.')
            ->assertDontSee("<script>alert('not executable')</script>", false);
    }

    public function test_site_sections_have_standalone_pages_and_destination_links_prefill_contact(): void
    {
        $this->get('/about')->assertOk()->assertSee('Your Trusted Travel Partner in Nairobi');
        $this->get('/services')->assertOk()->assertSee('International Flight Booking');
        $this->get('/destinations')
            ->assertOk()
            ->assertSee('Dubai')
            ->assertSee('Rome')
            ->assertSee('Turkey')
            ->assertSee('Saudi Arabia');
        $this->get('/gallery')->assertOk()->assertSee('A Little Inspiration for the Road');
        $this->get('/visa-assistance')->assertOk()->assertSee('Guidance for Your Visa Preparation');
        foreach ([
            '/services/flight-booking' => 'International Flight Booking',
            '/services/hotel-reservations' => 'Hotel Reservations',
            '/services/travel-consultation' => 'Travel Consultation',
            '/destinations/dubai' => 'Travel to Dubai',
            '/destinations/united-kingdom' => 'Travel to United Kingdom',
            '/destinations/canada' => 'Travel to Canada',
            '/destinations/united-states' => 'Travel to United States',
            '/destinations/france' => 'Travel to France',
            '/destinations/australia' => 'Travel to Australia',
            '/destinations/rome' => 'Travel to Rome',
            '/destinations/turkey' => 'Travel to Turkey',
            '/destinations/saudi-arabia' => 'Travel to Saudi Arabia',
        ] as $path => $heading) {
            $this->get($path)->assertOk()->assertSee($heading);
        }
        $this->get('/contact?destination=Turkey')
            ->assertOk()
            ->assertSee('flags/ke.png', false)
            ->assertSee('value="Turkey"', false)
            ->assertSee('data-flag="tr" selected', false);
        $this->get('/destinations/rome')
            ->assertOk()
            ->assertSee('destination=Italy', false);
        $this->get('/contact?destination=Canada&assistance=Hotel%20reservations')
            ->assertOk()
            ->assertSee('value="Canada"', false)
            ->assertSee('data-flag="ca" selected', false)
            ->assertSee('Assistance requested: Hotel reservations');
        $this->get('/contact?destination=Other%20country')
            ->assertOk()
            ->assertSee('id="contact-other-country-field"', false)
            ->assertSee('name="otherCountry"', false);
    }

    public function test_consultation_submission_persists_the_legacy_fields(): void
    {
        $this->post('/consultations', [
            'name' => '  Alex Example ',
            'email' => 'alex@example.com',
            'country' => 'Canada',
            'help' => "Phone: +254 700 000 000\nAssistance: Visa assistance",
        ])->assertRedirect('/consultation-received.html');

        $this->get('/consultation-received.html')->assertOk()->assertSee('Poppins', false);
        $this->assertDatabaseHas('consultation_requests', [
            'name' => 'Alex Example',
            'email' => 'alex@example.com',
            'country_of_interest' => 'Canada',
            'help_needed' => "Phone: +254 700 000 000\nAssistance: Visa assistance",
        ]);
        $this->assertSame(1, ConsultationRequest::query()->count());
    }

    public function test_country_flags_are_shown_without_changing_form_values(): void
    {
        $countries = [
            'Kenya' => 'ke',
            'United Arab Emirates' => 'ae',
            'United Kingdom' => 'gb',
            'Canada' => 'ca',
            'United States' => 'us',
            'France' => 'fr',
            'Australia' => 'au',
            'Germany' => 'de',
            'Italy' => 'it',
            'Poland' => 'pl',
            'Romania' => 'ro',
            'Saudi Arabia' => 'sa',
            'Turkey' => 'tr',
            'Qatar' => 'qa',
        ];
        $home = $this->get('/')->assertOk();
        $contact = $this->get('/contact')->assertOk();

        foreach ($countries as $country => $flag) {
            $this->assertFileExists(public_path('flags/'.$flag.'.png'));
            if ($country !== 'Kenya') {
                $home->assertSee('value="'.$country.'"', false)
                    ->assertSee('data-flag="'.$flag.'"', false)
                    ->assertSee($country);
                $contact->assertSee('value="'.$country.'"', false)
                    ->assertSee('data-flag="'.$flag.'"', false)
                    ->assertSee($country);
            }
        }
        $this->get('/destinations')->assertOk()->assertSee('flags/sa.png', false);
        $this->get('/contact?destination=Turkey')->assertOk()->assertSee('flags/tr.png', false);

        $this->post('/consultations', [
            'name' => 'Taylor Example',
            'email' => 'taylor@example.com',
            'country' => 'Turkey',
            'help' => 'Travel enquiry',
        ])->assertRedirect('/consultation-received.html');

        $this->assertDatabaseHas('consultation_requests', [
            'country_of_interest' => 'Turkey',
        ]);
    }

    public function test_other_country_requires_a_specific_country(): void
    {
        $this->from('/')->post('/consultations', [
            'name' => 'Alex Example',
            'email' => 'alex@example.com',
            'country' => 'Other country',
            'help' => 'Travel enquiry',
        ])->assertSessionHasErrors('otherCountry');

        $this->assertSame(0, ConsultationRequest::query()->count());
    }

    public function test_admin_login_and_role_protection(): void
    {
        $administrator = User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
            'is_admin' => true,
        ]);

        $this->get('/login')->assertOk()->assertSee('Poppins', false);
        $this->get('/admin')->assertRedirect('/login');
        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
        ])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Consultation requests')->assertSee('Poppins', false);

        $staff = User::query()->create([
            'name' => 'Regular user',
            'email' => 'staff@example.com',
            'password' => 'another-strong-password-123',
            'is_admin' => false,
        ]);
        $this->actingAs($staff)->get('/admin')->assertForbidden();
        $this->assertNotSame('a-strong-password-123', $administrator->fresh()->password);
    }

    public function test_admin_can_upload_and_serve_a_gallery_image(): void
    {
        Storage::fake('local');
        $administrator = User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
            'is_admin' => true,
        ]);
        $source = base_path('public/IMG/WhatsApp Image 2026-12-10 at 15.04.21.jpeg');
        $image = new UploadedFile($source, 'gallery.jpg', 'image/jpeg', UPLOAD_ERR_OK, true);

        $this->actingAs($administrator)->post('/admin/content', [
            'kind' => 'gallery',
            'action' => 'save',
            'title' => 'Nairobi',
            'image' => $image,
        ])->assertRedirect('/admin');

        $item = SiteContent::query()->firstOrFail();
        $this->assertSame('image/jpeg', $item->mime);
        $this->assertNull($item->media);
        Storage::disk('local')->assertExists($item->storage_path);
        $this->get('/media/'.$item->id)->assertOk()->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_admin_can_edit_a_blog_post(): void
    {
        $administrator = User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
            'is_admin' => true,
        ]);
        $post = SiteContent::query()->create([
            'kind' => 'blog',
            'title' => 'Old title',
            'body' => 'Old text',
        ]);

        $this->actingAs($administrator)->get('/admin')
            ->assertOk()
            ->assertSee('Blog posts')
            ->assertSee('Old title');
        $this->post('/admin/content', [
            'kind' => 'blog',
            'action' => 'save',
            'id' => $post->id,
            'title' => 'Updated title',
            'body' => 'Updated text',
        ])->assertRedirect('/admin');

        $this->assertDatabaseHas('site_content', [
            'id' => $post->id,
            'title' => 'Updated title',
            'body' => 'Updated text',
        ]);
        $this->get('/blog')->assertSee('Updated title')->assertSee('Updated text');
    }

    public function test_admin_can_replace_an_uploaded_gallery_image(): void
    {
        Storage::fake('local');
        $administrator = User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => 'a-strong-password-123',
            'is_admin' => true,
        ]);
        $oldPath = 'content/old-gallery-image.jpg';
        Storage::disk('local')->put($oldPath, 'old image');
        $item = SiteContent::query()->create([
            'kind' => 'gallery',
            'title' => 'Old gallery title',
            'body' => '',
            'mime' => 'image/jpeg',
            'storage_path' => $oldPath,
        ]);
        $source = base_path('public/IMG/WhatsApp Image 2026-12-10 at 15.04.21.jpeg');
        $image = new UploadedFile($source, 'replacement.jpg', 'image/jpeg', UPLOAD_ERR_OK, true);

        $this->actingAs($administrator)->get('/admin')
            ->assertOk()
            ->assertSee('Replace image (optional)');
        $this->post('/admin/content', [
            'kind' => 'gallery',
            'action' => 'save',
            'id' => $item->id,
            'title' => 'Updated gallery title',
            'image' => $image,
        ])->assertRedirect('/admin');

        $updated = $item->fresh();
        $this->assertSame('Updated gallery title', $updated->title);
        $this->assertNotSame($oldPath, $updated->storage_path);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($updated->storage_path);
    }

    public function test_legacy_import_preserves_ids_and_is_idempotent(): void
    {
        $legacyPath = tempnam(sys_get_temp_dir(), 'merene-legacy-');
        $this->assertNotFalse($legacyPath);
        $this->beforeApplicationDestroyed(static function () use ($legacyPath): void {
            DB::purge('legacy');
            if (is_file($legacyPath)) {
                unlink($legacyPath);
            }
        });

        $legacy = new PDO('sqlite:'.$legacyPath);
        $legacy->exec('CREATE TABLE consultation_requests (id INTEGER PRIMARY KEY, created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP, name TEXT NOT NULL, email TEXT NOT NULL, country_of_interest TEXT NOT NULL, help_needed TEXT NOT NULL)');
        $legacy->exec("INSERT INTO consultation_requests (id, created_at, name, email, country_of_interest, help_needed) VALUES (41, '2026-01-02 03:04:05', 'Imported User', 'import@example.com', 'France', 'Legacy notes')");
        $legacy->exec("CREATE TABLE site_content (id INTEGER PRIMARY KEY AUTOINCREMENT, kind TEXT NOT NULL, title TEXT NOT NULL, body TEXT NOT NULL DEFAULT '', mime TEXT, media BLOB)");
        $legacy->exec("CREATE UNIQUE INDEX one_poster ON site_content(kind) WHERE kind='poster'");
        $legacy->exec("INSERT INTO site_content (id, kind, title, body, mime, media) VALUES (73, 'gallery', 'Imported image', '', 'image/jpeg', X'010203')");
        unset($legacy);

        $this->assertSame(0, Artisan::call('merene:import-legacy', ['path' => $legacyPath]));
        $this->assertSame(0, Artisan::call('merene:import-legacy', ['path' => $legacyPath]));

        $this->assertDatabaseHas('consultation_requests', [
            'id' => 41,
            'created_at' => '2026-01-02 03:04:05',
            'name' => 'Imported User',
        ]);
        $this->assertDatabaseHas('site_content', [
            'id' => 73,
            'title' => 'Imported image',
            'media' => hex2bin('010203'),
        ]);
        $this->assertSame(1, DB::table('consultation_requests')->count());
        $this->assertSame(1, DB::table('site_content')->count());

        DB::table('consultation_requests')->where('id', 41)->update(['name' => 'New target request']);
        $this->assertNotSame(0, Artisan::call('merene:import-legacy', ['path' => $legacyPath]));
        $this->assertStringContainsString('conflicts with different target data', Artisan::output());
        $this->assertSame('New target request', DB::table('consultation_requests')->where('id', 41)->value('name'));

        $source = new PDO('sqlite:'.$legacyPath);
        $source->exec("INSERT INTO consultation_requests (name, email, country_of_interest, help_needed) VALUES ('Source still writable', 'source@example.com', 'Kenya', 'test')");
        $this->assertSame(2, (int) $source->query('SELECT COUNT(*) FROM consultation_requests')->fetchColumn());
    }
}

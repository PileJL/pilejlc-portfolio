<?php

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\PersonalInfo;
use App\Models\Project;
use App\Models\SocialLink;
use App\Models\TechStack;
use App\Models\User;
use App\Support\Media;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    config(['filesystems.media' => 'public']);
    Storage::fake('public');
});

test('seeder fills every section without images', function () {
    $this->seed(PortfolioSeeder::class);

    $certificates = Certificate::count();

    expect(PersonalInfo::count())->toBe(1)
        ->and(Experience::count())->toBeGreaterThan(0)
        ->and(TechStack::count())->toBeGreaterThan(0)
        ->and(Project::count())->toBeGreaterThan(0)
        ->and($certificates)->toBeGreaterThan(0)
        ->and(SocialLink::count())->toBeGreaterThan(0);

    expect(PersonalInfo::current()->display_pic_path)->toBeNull()
        ->and(Certificate::whereNotNull('image_path')->count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();

    // sort_order is assigned per group, in seed order
    expect(TechStack::where('category', 'tools')->ordered()->pluck('sort_order')->all())->toBe(range(1, TechStack::where('category', 'tools')->count()));

    // re-running never duplicates content
    $this->seed(PortfolioSeeder::class);
    expect(Certificate::count())->toBe($certificates);
});

test('public pages render database content', function () {
    $this->seed(PortfolioSeeder::class);

    $this->get('/')->assertOk()
        ->assertSee('JL Pile')
        ->assertSee('mailto:pilejlc@gmail.com', false)
        ->assertSee('Octagon Express Group')
        ->assertSee('FitGate')
        ->assertSee('LinkedIn')
        ->assertSee('Google AI Essentials')
        ->assertDontSee('Problem Solving (Basic)'); // only the first two certificates

    $this->get(route('certificates'))->assertOk()
        ->assertSee('Problem Solving (Basic)')
        ->assertSee('Bicol IT Students Congress 2024');
    $this->get(route('tech-stack'))->assertOk()->assertSee('Docker Hub / Desktop');
    $this->get(route('experiences'))->assertOk()->assertSee('Lead Technologist');
});

test('home page shows two projects and the projects page shows all', function () {
    Project::create(['name' => 'First Project']);
    Project::create(['name' => 'Second Project']);
    Project::create(['name' => 'Third Project']);

    $this->get('/')->assertOk()
        ->assertSee('First Project')
        ->assertSee('Second Project')
        ->assertDontSee('Third Project')
        ->assertSee(route('projects'), false);

    $this->get(route('projects'))->assertOk()
        ->assertSee('First Project')
        ->assertSee('Third Project');
});

test('pages render with an empty database', function () {
    $this->get('/')->assertOk()->assertDontSee('Send Email');
    $this->get(route('certificates'))->assertOk();
    $this->get(route('tech-stack'))->assertOk();
    $this->get(route('experiences'))->assertOk();
    $this->get(route('projects'))->assertOk();
});

test('edit pages require login', function () {
    $this->get(route('edit'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())->get(route('edit'))->assertOk();
});

test('renaming does not create a second personal info row', function () {
    PersonalInfo::create(['name' => 'JL Pile']);

    Livewire::test('edit.personal-info')->set('form.name', 'New Name')->assertHasNoErrors();

    expect(PersonalInfo::count())->toBe(1)
        ->and(PersonalInfo::current()->name)->toBe('New Name');

    Livewire::test('edit.personal-info')->assertSet('form.name', 'New Name');
});

test('personal info autosave validates before saving', function () {
    PersonalInfo::create(['name' => 'JL Pile']);

    Livewire::test('edit.personal-info')
        ->set('form.name', '')->assertHasErrors('form.name')
        ->set('form.email', 'not-an-email')->assertHasErrors('form.email')
        ->set('form.email', 'me@example.com')->assertHasNoErrors('form.email');

    expect(PersonalInfo::current())
        ->name->toBe('JL Pile')
        ->email->toBe('me@example.com');
});

test('display picture upload replaces the old file', function () {
    Livewire::test('inputs.display-picture')->set('photo', UploadedFile::fake()->image('a.jpg'));
    $first = PersonalInfo::current()->display_pic_path;

    Livewire::test('inputs.display-picture')->set('photo', UploadedFile::fake()->image('b.jpg'));
    $second = PersonalInfo::current()->display_pic_path;

    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);
});

test('experiences can be added, edited with validation, reordered and deleted', function () {
    Livewire::test('edit.experiences')
        ->set('job_title', 'Dev')
        ->set('time_rendered', '2024')
        ->set('company_name', 'Acme')
        ->call('save')
        ->assertHasNoErrors();

    $first = Experience::first();
    $second = Experience::create(['job_title' => 'Lead', 'time_rendered' => '2025', 'company_name' => 'Beta']);

    // editing fills the same form, then Update saves it
    Livewire::test('edit.experiences')
        ->call('edit', $first->id)
        ->assertSet('job_title', 'Dev')
        ->set('company_website', 'not a url')->call('save')->assertHasErrors('company_website')
        ->set('company_website', '')->set('job_title', 'Senior Dev')->call('save')->assertHasNoErrors()
        ->assertSet('editingId', null);

    expect($first->fresh())->job_title->toBe('Senior Dev')->company_website->toBeNull();
    expect(Experience::count())->toBe(2);

    Livewire::test('edit.experiences')->call('sort', $second->id, 0);
    expect(Experience::ordered()->pluck('id')->all())->toBe([$second->id, $first->id]);

    Livewire::test('edit.experiences')->call('delete', $first->id);
    expect(Experience::count())->toBe(1);
});

test('certificates can be added, edited, re-imaged and deleted', function () {
    // an image is optional
    Livewire::test('edit.certificates')
        ->set('name', 'No Image')->set('platform', 'Udemy')
        ->call('save')->assertHasNoErrors();
    expect(Certificate::first()->image_path)->toBeNull();

    // the public pages render certificates without an image
    $this->get(route('certificates'))->assertOk()->assertSee('No Image');

    Livewire::test('edit.certificates')
        ->set('name', 'Cert')->set('platform', 'Udemy')
        ->set('image', UploadedFile::fake()->image('cert.png'))
        ->call('save')->assertHasNoErrors();

    Certificate::where('name', 'No Image')->delete();
    $certificate = Certificate::first();
    $oldPath = $certificate->image_path;
    Storage::disk('public')->assertExists($oldPath);

    // editing without a new image keeps the current one
    Livewire::test('edit.certificates')
        ->call('edit', $certificate->id)
        ->assertSet('name', 'Cert')
        ->set('platform', 'Coursera')
        ->call('save')->assertHasNoErrors();

    expect($certificate->fresh())->platform->toBe('Coursera')->image_path->toBe($oldPath);

    // replacing the image deletes the old file
    Livewire::test('edit.certificates')
        ->call('edit', $certificate->id)
        ->set('image', UploadedFile::fake()->image('new.png'))
        ->call('save');

    $newPath = $certificate->fresh()->image_path;
    Storage::disk('public')->assertMissing($oldPath);

    Livewire::test('edit.certificates')->call('delete', $certificate->id);
    expect(Certificate::count())->toBe(0);
    Storage::disk('public')->assertMissing($newPath);
});

test('tech stack sorts within its category and moves to the end when recategorised', function () {
    $laravel = TechStack::create(['name' => 'Laravel', 'category' => 'main']);
    $php = TechStack::create(['name' => 'PHP', 'category' => 'main']);
    $figma = TechStack::create(['name' => 'Figma', 'category' => 'tools']);

    Livewire::test('edit.tech-stack')->call('sort', $php->id, 0);
    expect(TechStack::where('category', 'main')->ordered()->pluck('name')->all())->toBe(['PHP', 'Laravel']);

    Livewire::test('edit.tech-stack')
        ->call('edit', $laravel->id)
        ->set('category', 'tools')
        ->call('save')->assertHasNoErrors();

    expect(TechStack::where('category', 'tools')->ordered()->pluck('name')->all())->toBe(['Figma', 'Laravel']);

    Livewire::test('edit.tech-stack')->set('name', 'X')->set('category', 'bogus')->call('save')->assertHasErrors('category');
});

test('projects and social links can be managed', function () {
    Livewire::test('edit.projects')
        ->set('name', 'FitGate')->set('link', 'nope')->call('save')->assertHasErrors('link')
        ->set('link', 'https://fitgate.test')->call('save')->assertHasNoErrors();

    expect(Project::first())->name->toBe('FitGate')->description->toBeNull();

    Livewire::test('edit.social-links')
        ->set('name', 'GitHub')->set('icon', 'github')->set('url', 'https://github.com/x')
        ->call('save')->assertHasNoErrors();

    Livewire::test('edit.social-links')
        ->set('name', 'Blog')->set('icon', 'bogus')->set('url', 'https://x.test')
        ->call('save')->assertHasErrors('icon');

    $social = SocialLink::first();
    Livewire::test('edit.social-links')->call('edit', $social->id)->set('name', 'GH')->call('save');
    expect($social->fresh()->name)->toBe('GH');

    Livewire::test('edit.social-links')->call('delete', $social->id);
    expect(SocialLink::count())->toBe(0);
});

test('uploaded images are served through the media route without a session', function () {
    Storage::disk('public')->put('certificates/abc123.png', 'png-bytes');
    $certificate = Certificate::create(['name' => 'Cert', 'platform' => 'X', 'image_path' => 'certificates/abc123.png']);

    expect($certificate->image_url)->toBe(route('media', ['path' => 'certificates/abc123.png']));

    $response = $this->get($certificate->image_url)->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeaderMissing('Set-Cookie');
    expect($response->streamedContent())->toBe('png-bytes');
    expect($response->headers->get('Cache-Control'))->toContain('immutable');

    $this->get('/media/certificates/missing.png')->assertNotFound();
    $this->get('/media/other/abc123.png')->assertNotFound();
    $this->get('/media/certificates/..%2F.env')->assertNotFound();
});

test('uploads are shrunk and converted to webp, keeping transparency', function () {
    Livewire::test('inputs.display-picture')->set('photo', UploadedFile::fake()->image('big.jpg', 3000, 2000));

    $path = PersonalInfo::current()->display_pic_path;
    expect($path)->toStartWith('display-pictures/')->toEndWith('.webp');
    [$width, $height, $type] = getimagesizefromstring(Storage::disk('public')->get($path));
    expect([$width, $height, $type])->toBe([800, 533, IMAGETYPE_WEBP]);

    // A transparent PNG stays transparent.
    $png = imagecreatetruecolor(100, 100);
    imagesavealpha($png, true);
    imagefill($png, 0, 0, imagecolorallocatealpha($png, 0, 0, 0, 127));
    $file = UploadedFile::fake()->createWithContent('logo.png', (function () use ($png) {
        ob_start();
        imagepng($png);

        return ob_get_clean();
    })());

    $stored = Media::store($file, 'certificates');
    $image = imagecreatefromstring(Storage::disk('public')->get($stored));
    expect(imagesx($image))->toBe(100)
        ->and((imagecolorat($image, 50, 50) >> 24) & 0x7F)->toBe(127);
});

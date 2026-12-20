<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationImageTest extends TestCase
{
    use RefreshDatabase;

    private const PAYLOAD = ['code' => 'x', 'name' => 'Aplikasi X', 'is_active' => '1',
        'environments' => ['production' => ['base_url' => 'https://x.test', 'is_active' => '1']]];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_image_can_be_uploaded_replaced_and_removed(): void
    {
        $disk = Storage::disk('public');
        $this->post('/applications', self::PAYLOAD + ['image' => UploadedFile::fake()->image('a.png')])->assertSessionHasNoErrors();
        $app = Application::firstOrFail();
        $first = $app->image_path;
        $disk->assertExists($first);
        foreach (['/home', '/applications', "/applications/{$app->id}/edit"] as $page) {
            $this->get($page)->assertOk()->assertSee("storage/{$first}", false);
        }

        // Simpan tanpa memilih file tidak menghapus gambar
        $this->put("/applications/{$app->id}", self::PAYLOAD)->assertSessionHasNoErrors();
        $this->assertSame($first, $app->fresh()->image_path);

        $this->put("/applications/{$app->id}", self::PAYLOAD + ['image' => UploadedFile::fake()->image('b.jpg')])->assertSessionHasNoErrors();
        $second = $app->fresh()->image_path;
        $this->assertNotSame($first, $second);
        $disk->assertMissing($first);
        $disk->assertExists($second);

        $this->put("/applications/{$app->id}", self::PAYLOAD + ['remove_image' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($app->fresh()->image_path);
        $disk->assertMissing($second);
        $this->get('/home')->assertOk()->assertSee('app-cover-icon', false)->assertDontSee('app-cover-image', false);
    }

    public function test_deleting_application_deletes_image(): void
    {
        $this->post('/applications', self::PAYLOAD + ['image' => UploadedFile::fake()->image('a.webp')]);
        $app = Application::firstOrFail();
        $this->delete("/applications/{$app->id}");
        Storage::disk('public')->assertMissing($app->image_path);
    }

    public function test_invalid_files_are_rejected_and_nothing_is_stored(): void
    {
        $files = [
            UploadedFile::fake()->createWithContent('x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'),
            UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'),
            UploadedFile::fake()->image('besar.png')->size(2049),
        ];
        foreach ($files as $file) {
            $this->post('/applications', self::PAYLOAD + ['image' => $file])->assertSessionHasErrors('image');
        }
        // Error di bagian lain juga tidak meninggalkan file
        $this->post('/applications', ['environments' => [], 'image' => UploadedFile::fake()->image('a.png')] + self::PAYLOAD)->assertSessionHasErrors('environments');
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame(0, Application::count());
    }
}

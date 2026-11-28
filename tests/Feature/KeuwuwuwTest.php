<?php

namespace Tests\Feature;

use App\Models\GallerySetting;
use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KeuwuwuwTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic settings
        GallerySetting::set('gallery_title', 'KEUWUWUW');
        GallerySetting::set('gallery_tagline', 'little moments, big memories.');
        GallerySetting::set('require_moderation', '0');
        GallerySetting::set('max_upload_size_mb', '15');
    }

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('KEUWUWUW');
        $response->assertSee('little moments');
        $response->assertSee('Explore Gallery');
        $response->assertSee('Upload Your Photo');
    }

    public function test_gallery_page_loads_with_photos(): void
    {
        Storage::fake('public');
        $photo = Photo::create([
            'file_path' => 'photos/test.jpg',
            'uploader_name' => 'Rose',
            'caption' => 'A sweet memory test',
            'status' => 'approved',
            'file_size' => 1024,
            'mime_type' => 'image/jpeg',
            'is_featured' => true,
        ]);

        $response = $this->get('/gallery');

        $response->assertStatus(200);
        $response->assertSee('Collected Moments');
        $response->assertSee('Rose');
        $response->assertSee('A sweet memory test');
    }

    public function test_photo_show_ajax_returns_json(): void
    {
        $photo = Photo::create([
            'file_path' => 'photos/test.jpg',
            'uploader_name' => 'Clara',
            'caption' => 'Sunset dreams',
            'status' => 'approved',
            'file_size' => 2048,
            'mime_type' => 'image/jpeg',
        ]);

        $response = $this->getJson("/photos/{$photo->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $photo->id,
            'uploader_name' => 'Clara',
            'caption' => 'Sunset dreams',
        ]);
    }

    public function test_upload_page_loads(): void
    {
        $response = $this->get('/upload');

        $response->assertStatus(200);
        $response->assertSee('Add a little moment');
        $response->assertSee('Drop your photo here');
    }

    public function test_guest_can_upload_photo(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('my_memory.jpg', 600, 800);

        $response = $this->post('/upload', [
            'photo' => $file,
            'uploader_name' => 'Belle',
            'caption' => 'Golden sunset over the lake ♡',
        ]);

        $response->assertRedirect('/upload');
        $this->assertDatabaseHas('photos', [
            'uploader_name' => 'Belle',
            'caption' => 'Golden sunset over the lake ♡',
            'status' => 'approved',
        ]);

        $photo = Photo::first();
        Storage::disk('public')->assertExists($photo->file_path);
    }

    public function test_upload_with_moderation_enabled_sets_status_pending(): void
    {
        GallerySetting::set('require_moderation', '1');
        Storage::fake('public');

        $file = UploadedFile::fake()->image('pending_photo.png', 400, 400);

        $response = $this->post('/upload', [
            'photo' => $file,
            'uploader_name' => 'Guest',
            'caption' => 'Awaiting review',
        ]);

        $response->assertRedirect('/upload');
        $this->assertDatabaseHas('photos', [
            'uploader_name' => 'Guest',
            'status' => 'pending',
        ]);
    }

    public function test_qr_code_page_and_image_endpoint(): void
    {
        $response = $this->get('/qr');
        $response->assertStatus(200);
        $response->assertSee('Your Gallery QR Code');

        $imageResponse = $this->get('/qr/image');
        $imageResponse->assertStatus(200);
        $imageResponse->assertHeader('Content-Type', 'image/png');
        $this->assertNotEmpty($imageResponse->getContent());
    }

    public function test_admin_authentication_and_protection(): void
    {
        $admin = User::create([
            'name' => 'Admin Curator',
            'email' => 'admin@keuwuwuw.com',
            'password' => Hash::make('keuwuwuw123'),
        ]);

        // Unauthenticated access to /admin redirects to login
        $unauthResponse = $this->get('/admin');
        $unauthResponse->assertRedirect('/admin/login');

        // Login with correct credentials
        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@keuwuwuw.com',
            'password' => 'keuwuwuw123',
        ]);
        $loginResponse->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        // Access dashboard as authenticated admin
        $dashboardResponse = $this->actingAs($admin)->get('/admin');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Curator Dashboard');
    }

    public function test_admin_can_approve_and_delete_photo(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@keuwuwuw.com',
            'password' => Hash::make('password'),
        ]);

        Storage::fake('public');
        $photo = Photo::create([
            'file_path' => 'photos/review_test.jpg',
            'uploader_name' => 'Sarah',
            'caption' => 'A memory for review',
            'status' => 'pending',
            'file_size' => 500,
        ]);

        // Approve
        $approveResponse = $this->actingAs($admin)->post("/admin/photos/{$photo->id}/approve");
        $approveResponse->assertRedirect();
        $this->assertDatabaseHas('photos', [
            'id' => $photo->id,
            'status' => 'approved',
        ]);

        // Delete
        $deleteResponse = $this->actingAs($admin)->delete("/admin/photos/{$photo->id}");
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('photos', [
            'id' => $photo->id,
        ]);
    }
}

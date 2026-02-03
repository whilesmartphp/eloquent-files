<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Whilesmart\Files\Models\File;
use Workbench\App\Models\User;

class FileUploadTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_can_upload_image(): void
    {
        $user = $this->createUser();

        $file = UploadedFile::fake()->image('test-image.jpg', 640, 480);

        $response = $this->actingAs($user)->postJson('/api/files', [
            'file' => $file,
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filename',
                    'original_name',
                    'url',
                    'mime_type',
                    'size',
                    'metadata',
                    'created_at',
                ],
            ]);

        $this->assertDatabaseHas('files', [
            'owner_id' => $user->id,
            'original_name' => 'test-image.jpg',
        ]);
    }

    public function test_cannot_upload_non_image(): void
    {
        $user = $this->createUser();

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->postJson('/api/files', [
            'file' => $file,
        ]);

        $response->assertStatus(422);
    }

    public function test_can_list_uploads(): void
    {
        $user = $this->createUser();

        File::factory()->count(3)->create([
            'owner_id' => $user->id,
            'owner_type' => User::class,
        ]);

        $response = $this->actingAs($user)->getJson('/api/files');

        $response->assertOk()
            ->assertJsonCount(3, 'data.data');
    }

    public function test_cannot_see_other_users_uploads(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();

        File::factory()->count(2)->create([
            'owner_id' => $otherUser->id,
            'owner_type' => User::class,
        ]);

        File::factory()->create([
            'owner_id' => $user->id,
            'owner_type' => User::class,
        ]);

        $response = $this->actingAs($user)->getJson('/api/files');

        $response->assertOk()
            ->assertJsonCount(1, 'data.data');
    }

    public function test_can_delete_own_upload(): void
    {
        $user = $this->createUser();

        $file = File::factory()->create([
            'owner_id' => $user->id,
            'owner_type' => User::class,
        ]);

        Storage::disk('public')->put($file->path, 'test content');

        $response = $this->actingAs($user)->deleteJson("/api/files/{$file->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('files', ['id' => $file->id]);
    }

    public function test_cannot_delete_other_users_upload(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();

        $file = File::factory()->create([
            'owner_id' => $otherUser->id,
            'owner_type' => User::class,
        ]);

        $response = $this->actingAs($user)->deleteJson("/api/files/{$file->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('files', ['id' => $file->id]);
    }

    public function test_upload_requires_authentication(): void
    {
        $file = UploadedFile::fake()->image('test.jpg');

        $response = $this->postJson('/api/files', [
            'file' => $file,
        ]);

        $response->assertUnauthorized();
    }
}

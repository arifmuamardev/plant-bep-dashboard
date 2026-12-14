<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProtocolLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected string $tempProtocolPath;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard test user
        $this->user = User::factory()->create();

        // Set up temporary protocol path for testing
        $this->tempProtocolPath = storage_path('framework/testing/protocols');
        if (!File::isDirectory($this->tempProtocolPath)) {
            File::makeDirectory($this->tempProtocolPath, 0755, true);
        }

        // Write a mock protocol file
        File::put(
            $this->tempProtocolPath . '/Test_SOP_Document.md',
            "# Test SOP Document\n\nThis is a mock protocol for testing.\n\n> [!NOTE]\n> Dynamic alert mock."
        );

        // Bind testing path
        config(['iot.protocol_path' => $this->tempProtocolPath]);
    }

    protected function tearDown(): void
    {
        // Clean up mock files
        if (File::isDirectory($this->tempProtocolPath)) {
            File::deleteDirectory($this->tempProtocolPath);
        }

        parent::tearDown();
    }

    public function test_guest_cannot_access_protocol_library(): void
    {
        $response = $this->get(route('library.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_protocol_list(): void
    {
        $response = $this->actingAs($this->user)->get(route('library.index'));
        $response->assertStatus(200);
        $response->assertSee('Test SOP Document');
        $response->assertSee('test-sop-document');
    }

    public function test_authenticated_user_can_view_single_protocol(): void
    {
        $response = $this->actingAs($this->user)->get(route('library.show', 'test-sop-document'));
        $response->assertStatus(200);
        $response->assertSee('Test SOP Document');
        
        // Assert markdown rendering works
        $response->assertSee('This is a mock protocol for testing.');
        $response->assertSee('Dynamic alert mock.');
    }



    public function test_invalid_protocol_slug_returns_404(): void
    {
        $response = $this->actingAs($this->user)->get(route('library.show', 'non-existent-protocol'));
        $response->assertStatus(404);
    }
}

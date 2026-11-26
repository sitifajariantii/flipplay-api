<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'title' => 'Demon Slayer', 'category' => 'anime',
            'genres' => ['Action', 'Supernatural'], 'rating' => 8.5,
            'total_units' => 26,
        ], $override);
    }

    public function test_store_media_returns_201(): void
    {
        $this->postJson('/api/media', $this->payload())
            ->assertCreated()
            ->assertJsonPath('data.title', 'Demon Slayer');
    }

    public function test_store_with_empty_title_returns_422(): void
    {
        $this->postJson('/api/media', $this->payload(['title' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('title');
    }

    public function test_duplicate_title_returns_422(): void
    {
        Media::factory()->create(['title' => 'Demon Slayer']);

        $this->postJson('/api/media', $this->payload())
            ->assertStatus(422)
            ->assertJsonValidationErrors('title');
    }

    public function test_show_unknown_media_returns_404(): void
    {
        $this->getJson('/api/media/9999')->assertNotFound();
    }

    public function test_index_can_search_by_title(): void
    {
        Media::factory()->create(['title' => 'Attack on Titan']);
        Media::factory()->create(['title' => 'One Piece']);

        $this->getJson('/api/media?title=attack')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_patch_updates_only_sent_fields(): void
    {
        $media = Media::factory()->create(['title' => 'Old Title']);

        $this->patchJson("/api/media/{$media->id}", ['title' => 'New Title'])
            ->assertOk()
            ->assertJsonPath('data.title', 'New Title');
    }

    public function test_delete_media(): void
    {
        $media = Media::factory()->create();

        $this->deleteJson("/api/media/{$media->id}")->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_add_to_collection_then_duplicate_returns_409(): void
    {
        $user  = User::factory()->create();
        $media = Media::factory()->create();

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertCreated();

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $media->id])
            ->assertStatus(409);
    }

    public function test_add_unknown_media_to_collection_returns_422(): void
    {
        $user = User::factory()->create();

        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => 9999])
            ->assertStatus(422);
    }

    public function test_remove_from_collection(): void
    {
        $user  = User::factory()->create();
        $media = Media::factory()->create();
        $user->media()->attach($media->id);

        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertOk();
        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertNotFound();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Formation;
use App\Models\Publication;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    private function makeFormation(string $id = 'mardi'): Formation
    {
        return Formation::create([
            'id' => $id, 'day' => 'Mardi', 'day_short' => 'MAR', 'time' => '19h30 – 21h30',
            'theme' => 'Profession & Destinée', 'title' => 'Titre', 'subtitle' => 'Sous-titre',
            'color' => '#2563eb', 'color_dark' => '#1e3a8a', 'gradient' => 'linear-gradient(#000,#fff)',
            'badge_accent' => '#d4af37', 'sort_order' => 0,
        ]);
    }

    private function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => 'admin@rehoboth.local', 'password' => 'x']);
    }

    public function test_formations_are_publicly_listed(): void
    {
        $this->makeFormation();

        $this->getJson('/api/formations')
            ->assertOk()
            ->assertJsonPath('data.0.id', 'mardi');
    }

    public function test_liking_a_publication_increments_likes(): void
    {
        $this->makeFormation();
        $pub = Publication::create([
            'formation_id' => 'mardi', 'title' => 'T', 'content' => 'C',
            'author' => 'Rehoboth', 'date' => '2026-06-01', 'type' => 'article', 'likes' => 3,
        ]);

        $this->postJson("/api/publications/{$pub->id}/like")
            ->assertOk()
            ->assertJsonPath('data.likes', 4);

        $this->assertEquals(4, $pub->fresh()->likes);
    }

    public function test_recording_a_view_increments_video_views(): void
    {
        $this->makeFormation();
        $video = Video::create([
            'formation_id' => 'mardi', 'title' => 'V', 'duration' => '1h',
            'url' => '#', 'views' => 10, 'date' => '2026-06-01',
        ]);

        $this->postJson("/api/videos/{$video->id}/view")
            ->assertOk()
            ->assertJsonPath('data.views', 11);

        $this->assertEquals(11, $video->fresh()->views);
    }

    public function test_creating_a_video_requires_authentication(): void
    {
        $this->makeFormation();

        $this->postJson('/api/videos', [
            'formation_id' => 'mardi', 'title' => 'V', 'duration' => '1h', 'date' => '2026-06-01',
        ])->assertStatus(401);
    }

    public function test_admin_can_create_and_delete_a_video(): void
    {
        $this->makeFormation();
        $admin = $this->admin();

        $videoId = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/videos', [
                'formation_id' => 'mardi', 'title' => 'V', 'duration' => '1h', 'date' => '2026-06-01',
            ])->assertCreated()
            ->assertJsonPath('data.title', 'V')
            ->json('data.id');

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/videos/{$videoId}")
            ->assertOk();

        $this->assertDatabaseMissing('videos', ['id' => $videoId]);
    }
}

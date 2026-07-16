<?php

namespace Tests\Feature;

use App\Models\Formation;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegistrationTest extends TestCase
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

    public function test_public_can_register_to_a_formation(): void
    {
        $this->makeFormation();

        $this->postJson('/api/registrations', [
            'nom' => 'Doe', 'prenom' => 'Jane', 'email' => 'jane@example.com', 'formation_id' => 'mardi',
        ])->assertCreated()
            ->assertJsonPath('data.nom', 'Doe')
            ->assertJsonPath('data.formationId', 'mardi')
            ->assertJsonPath('data.badgeDownloaded', false);

        $this->assertDatabaseHas('registrations', ['email' => 'jane@example.com']);
    }

    public function test_registration_requires_valid_fields(): void
    {
        $this->postJson('/api/registrations', [
            'nom' => '', 'prenom' => 'Jane', 'email' => 'pas-un-email', 'formation_id' => 'inexistant',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['nom', 'email', 'formation_id']);
    }

    public function test_uploaded_photo_is_stored_as_a_file_not_in_database(): void
    {
        Storage::fake('public');
        $this->makeFormation();

        // Upload multipart d'un fichier image (et non du base64 en JSON).
        $file = UploadedFile::fake()->image('photo.jpg');

        $this->post('/api/registrations', [
            'nom' => 'Doe', 'prenom' => 'Jane', 'email' => 'jane@example.com',
            'formation_id' => 'mardi', 'photo' => $file,
        ])->assertCreated();

        $registration = Registration::first();
        $this->assertNotNull($registration->photo);
        $this->assertStringStartsWith('registrations/', $registration->photo); // chemin fichier sur le disque public
        Storage::disk('public')->assertExists($registration->photo);
    }

    public function test_registration_rejects_a_non_image_photo(): void
    {
        $this->makeFormation();

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->post('/api/registrations', [
            'nom' => 'Doe', 'prenom' => 'Jane', 'email' => 'jane@example.com',
            'formation_id' => 'mardi', 'photo' => $file,
        ], ['Accept' => 'application/json'])->assertStatus(422)
            ->assertJsonValidationErrors(['photo']);
    }

    public function test_marking_badge_is_public_and_sets_the_flag(): void
    {
        $this->makeFormation();
        $reg = Registration::create([
            'nom' => 'Doe', 'prenom' => 'Jane', 'email' => 'jane@example.com',
            'formation_id' => 'mardi', 'date' => '2026-06-01', 'badge_downloaded' => false,
        ]);

        $this->postJson("/api/registrations/{$reg->id}/badge")
            ->assertOk()
            ->assertJsonPath('data.badgeDownloaded', true);

        $this->assertTrue($reg->fresh()->badge_downloaded);
    }

    public function test_admin_can_delete_a_registration(): void
    {
        $this->makeFormation();
        $reg = Registration::create([
            'nom' => 'Doe', 'prenom' => 'Jane', 'email' => 'jane@example.com',
            'formation_id' => 'mardi', 'date' => '2026-06-01',
        ]);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@rehoboth.local', 'password' => 'x']);

        $this->actingAs($admin, 'sanctum')
            ->deleteJson("/api/registrations/{$reg->id}")
            ->assertOk();

        $this->assertDatabaseMissing('registrations', ['id' => $reg->id]);
    }
}

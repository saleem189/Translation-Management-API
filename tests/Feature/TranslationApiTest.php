<?php

namespace Tests\Feature;

use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    /** @test */
    public function it_can_create_a_translation()
    {
        $tag = Tag::factory()->create(['name' => 'mobile']);

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/translations', [
                'locale' => 'en',
                'key' => 'auth.login.title',
                'content' => 'Login to your account',
                'tags' => [$tag->id],
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'code' => 201,
                'message' => 'Translation created successfully',
            ])
            ->assertJsonStructure([
                'status',
                'code',
                'message',
                'data' => ['id', 'locale', 'key', 'content', 'tags'],
            ]);

        $this->assertDatabaseHas('translations', [
            'locale' => 'en',
            'key' => 'auth.login.title',
        ]);
    }

    /** @test */
    public function it_enforces_unique_locale_key_combination()
    {
        Translation::factory()->create([
            'locale' => 'en',
            'key' => 'auth.login.title',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->postJson('/api/v1/translations', [
                'locale' => 'en',
                'key' => 'auth.login.title',
                'content' => 'Duplicate',
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'code' => 422,
                'message' => 'Validation failed',
            ])
            ->assertJsonValidationErrors(['key']);
    }

    /** @test */
    public function it_can_update_a_translation()
    {
        $translation = Translation::factory()->create([
            'locale' => 'en',
            'key' => 'test.key',
            'content' => 'Original content',
        ]);

        $response = $this->actingAs($this->user, 'sanctum')
            ->putJson("/api/v1/translations/{$translation->id}", [
                'content' => 'Updated content',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'Translation updated successfully',
            ]);

        $this->assertDatabaseHas('translations', [
            'id' => $translation->id,
            'content' => 'Updated content',
        ]);
    }

    /** @test */
    public function it_can_search_translations_by_key()
    {
        Translation::factory()->create(['key' => 'auth.login.title']);
        Translation::factory()->create(['key' => 'auth.register.title']);
        Translation::factory()->create(['key' => 'validation.required']);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/translations?key=auth');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
            ])
            ->assertJsonCount(2, 'data');
    }

    /** @test */
    public function it_can_search_translations_by_tag()
    {
        $mobileTag = Tag::factory()->create(['name' => 'mobile']);
        $webTag = Tag::factory()->create(['name' => 'web']);

        $translation1 = Translation::factory()->create();
        $translation1->tags()->attach($mobileTag);

        $translation2 = Translation::factory()->create();
        $translation2->tags()->attach($webTag);

        $response = $this->actingAs($this->user, 'sanctum')
            ->getJson('/api/v1/translations?tag=mobile');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
            ])
            ->assertJsonCount(1, 'data');
    }

    /** @test */
    public function it_can_delete_a_translation()
    {
        $translation = Translation::factory()->create();

        $response = $this->actingAs($this->user, 'sanctum')
            ->deleteJson("/api/v1/translations/{$translation->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'code' => 200,
                'message' => 'Translation deleted successfully'
            ]);

        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }

    /** @test */
    public function it_requires_authentication_for_creating_translations()
    {
        $response = $this->postJson('/api/v1/translations', [
            'locale' => 'en',
            'key' => 'test.key',
            'content' => 'Test content',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'code' => 401,
                'message' => 'Unauthenticated',
            ]);
    }

    /** @test */
    public function export_endpoint_returns_valid_json()
    {
        Translation::factory()->count(10)->create();

        $response = $this->getJson('/api/v1/translations/export');

        $response->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json');

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertCount(10, $data);
    }
}

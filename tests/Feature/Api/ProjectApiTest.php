<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;

describe('token', function () {
    it('menerbitkan token untuk kredensial benar', function () {
        $user = User::factory()->create();

        $this->postJson('/api/v1/tokens', ['email' => $user->email, 'password' => 'password123', 'device_name' => 'uji'])
            ->assertCreated()
            ->assertJsonStructure(['token', 'token_type']);

        expect($user->tokens()->count())->toBe(1);
    });

    it('menolak kredensial salah dengan 422 JSON', function () {
        $user = User::factory()->create();

        $this->postJson('/api/v1/tokens', ['email' => $user->email, 'password' => 'salah', 'device_name' => 'uji'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    });

    it('mencabut token saat ini', function () {
        $user = User::factory()->create();
        $token = $user->createToken('uji')->plainTextToken;

        $this->withToken($token)->deleteJson('/api/v1/tokens')->assertNoContent();

        expect($user->tokens()->count())->toBe(0);
    });

    it('membatasi pembuatan token lima kali per menit', function () {
        $user = User::factory()->create();
        $payload = ['email' => $user->email, 'password' => 'salah', 'device_name' => 'uji'];

        foreach (range(1, 5) as $i) {
            $this->postJson('/api/v1/tokens', $payload)->assertUnprocessable();
        }

        $this->postJson('/api/v1/tokens', $payload)->assertStatus(429);
    });
});

describe('baca', function () {
    it('menampilkan daftar project terbit dengan paginasi dan Resource', function () {
        Project::factory()->published()->count(12)->create();
        Project::factory()->draft()->create();

        $response = $this->getJson('/api/v1/projects')->assertOk();

        $response->assertJsonCount(10, 'data')
            ->assertJsonStructure(['data' => [['slug', 'title', 'status', 'thumbnail_url']], 'links', 'meta' => ['total', 'per_page']])
            ->assertJsonPath('meta.total', 12);
        expect(collect($response->json('data'))->pluck('status')->unique()->all())->toBe(['published']);
    });

    it('mendukung pencarian, filter, dan sort', function () {
        $web = Category::factory()->create(['slug' => 'web']);
        Project::factory()->published()->create(['title' => 'Bbb Unik', 'category_id' => $web->id]);
        Project::factory()->published()->create(['title' => 'Aaa Unik', 'category_id' => $web->id]);
        Project::factory()->published()->create(['title' => 'Ccc Lain']);

        $this->getJson('/api/v1/projects?search=Unik&category=web&sort=title')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.title', 'Aaa Unik');
    });

    it('membatasi per_page maksimal 50', function () {
        Project::factory()->published()->count(3)->create();

        $this->getJson('/api/v1/projects?per_page=1000')->assertJsonPath('meta.per_page', 50);
    });

    it('menampilkan detail project terbit dan 404 untuk draft', function () {
        $published = Project::factory()->published()->create();
        $draft = Project::factory()->draft()->create();

        $this->getJson("/api/v1/projects/{$published->slug}")->assertOk()->assertJsonPath('data.slug', $published->slug);
        $this->getJson("/api/v1/projects/{$draft->slug}")->assertNotFound();
    });
});

describe('tulis', function () {
    it('menolak permintaan tanpa token dengan 401 JSON', function () {
        $this->postJson('/api/v1/projects', [])->assertUnauthorized()->assertJsonStructure(['message']);
        $this->getJson('/api/v1/projects/mine')->assertUnauthorized();
    });

    it('membuat project sebagai draft milik pemegang token', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/v1/projects', [
            'title' => 'Project Lewat API',
            'description' => 'Dibuat lewat endpoint API.',
            'status' => 'published',
        ])->assertCreated()->assertJsonPath('data.status', 'draft');

        expect(Project::firstWhere('title', 'Project Lewat API')->user_id)->toBe($user->id);
    });

    it('mengembalikan 422 JSON untuk data tidak valid', function () {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/projects', ['title' => 'ab'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'description']);
    });

    it('mengunggah thumbnail lewat API', function () {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create());

        $this->post('/api/v1/projects', [
            'title' => 'Project Dengan Gambar',
            'description' => 'Ada thumbnail di sini.',
            'thumbnail' => UploadedFile::fake()->image('c.jpg', 800, 600),
        ], ['Accept' => 'application/json'])->assertCreated();

        Storage::disk('public')->assertExists(Project::firstWhere('title', 'Project Dengan Gambar')->thumbnail);
    });

    it('mengubah dan menghapus project milik sendiri', function () {
        $user = User::factory()->create();
        $project = Project::factory()->for($user)->create();
        Sanctum::actingAs($user);

        $this->putJson("/api/v1/projects/{$project->slug}", ['title' => $project->title, 'description' => 'Deskripsi baru yang valid.'])
            ->assertOk()->assertJsonPath('data.description', 'Deskripsi baru yang valid.');

        $this->deleteJson("/api/v1/projects/{$project->slug}")->assertNoContent();
        $this->assertSoftDeleted($project);
    });

    it('menolak 403 saat mengubah atau menghapus project orang lain', function () {
        $project = Project::factory()->create();
        Sanctum::actingAs(User::factory()->create());

        $this->putJson("/api/v1/projects/{$project->slug}", ['title' => $project->title, 'description' => 'Deskripsi baru yang valid.'])->assertForbidden();
        $this->deleteJson("/api/v1/projects/{$project->slug}")->assertForbidden();
    });

    it('membiarkan admin menerbitkan lewat API', function () {
        $project = Project::factory()->draft()->create();
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->putJson("/api/v1/projects/{$project->slug}", [
            'title' => $project->title, 'description' => 'Deskripsi baru yang valid.', 'status' => 'published',
        ])->assertOk()->assertJsonPath('data.status', 'published');
    });

    it('menampilkan project sendiri semua status lewat /projects/mine', function () {
        $user = User::factory()->create();
        $draft = Project::factory()->draft()->for($user)->create();
        $other = Project::factory()->create();
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/projects/mine')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', $draft->slug);
        expect($other->exists)->toBeTrue();
    });
});

describe('rate limit', function () {
    it('mengembalikan 429 JSON dengan Retry-After setelah 60 permintaan per menit', function () {
        foreach (range(1, 60) as $i) {
            $this->getJson('/api/v1/projects')->assertOk();
        }

        $this->getJson('/api/v1/projects')
            ->assertStatus(429)
            ->assertHeader('Retry-After')
            ->assertJsonStructure(['message', 'retry_after']);
    });

    it('menghitung limit per pemegang token, bukan per IP', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        foreach (range(1, 60) as $i) {
            $this->getJson('/api/v1/projects')->assertOk();
        }

        $this->getJson('/api/v1/projects')->assertStatus(429);
    });
});

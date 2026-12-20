<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $others = User::where('role', 'user')->get();

        foreach ($this->handmade() as $index => $data) {
            $project = $admin->projects()->make([
                'category_id' => Category::where('name', $data['category'])->value('id'),
                'title' => $data['title'],
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'status' => $data['status'],
                'project_date' => $data['project_date'],
                'is_featured' => $data['is_featured'],
                'project_url' => $data['project_url'],
                'repository_url' => $data['repository_url'],
            ]);
            $project->created_at = now()->subDays($index);
            $project->save();

            $this->attachTags($project, $data['skills'], $data['technologies']);
        }

        $extra = collect()
            ->merge(Project::factory()->count(5)->featured()->create(['user_id' => $admin->id]))
            ->merge(Project::factory()->count(22)->create(['user_id' => $admin->id]))
            ->merge(Project::factory()->count(30)->recycle($others)->create());

        $extra->each(fn (Project $project) => $this->attachRandomTags($project));
    }

    /**
     * @param  list<string>  $skills
     * @param  list<string>  $technologies
     */
    private function attachTags(Project $project, array $skills, array $technologies): void
    {
        $project->skills()->sync(Skill::whereIn('name', $skills)->pluck('id'));
        $project->technologies()->sync(Technology::whereIn('name', $technologies)->pluck('id'));
    }

    private function attachRandomTags(Project $project): void
    {
        $project->skills()->sync(Skill::inRandomOrder()->limit(fake()->numberBetween(1, 3))->pluck('id'));
        $project->technologies()->sync(Technology::inRandomOrder()->limit(fake()->numberBetween(1, 3))->pluck('id'));
    }

    /**
     * Three projects carried over from the old project.
     *
     * @return list<array<string, mixed>>
     */
    private function handmade(): array
    {
        return [
            [
                'title' => 'Aplikasi Pemetaan Sampah Laut (Cleanesia)',
                'short_description' => 'Aplikasi mobile untuk memetakan sampah laut dari laporan warga, dengan API Laravel.',
                'description' => 'Aplikasi mobile untuk pemetaan sampah laut berbasis laporan warga, lengkap dengan peta sebaran dan statistik per wilayah.',
                'status' => ProjectStatus::Published,
                'category' => 'Mobile',
                'project_date' => now()->subMonths(3)->toDateString(),
                'is_featured' => true,
                'project_url' => 'https://example.com/demo/cleanesia',
                'repository_url' => 'https://example.com/repo/cleanesia',
                'skills' => ['Desain Antarmuka', 'Desain Basis Data', 'Pengujian Perangkat Lunak'],
                'technologies' => ['Laravel', 'MySQL', 'Docker'],
            ],
            [
                'title' => 'Website Reservasi Kos (KosKita)',
                'short_description' => 'Website pencarian dan pemesanan kos di sekitar kampus berbasis Laravel.',
                'description' => 'Website untuk mencari dan memesan kos dengan filter harga, fasilitas, serta jarak ke kampus.',
                'status' => ProjectStatus::Published,
                'category' => 'Web',
                'project_date' => now()->subMonths(8)->toDateString(),
                'is_featured' => true,
                'project_url' => 'https://example.com/demo/koskita',
                'repository_url' => null,
                'skills' => ['Pemrograman Web', 'Desain Basis Data', 'Version Control'],
                'technologies' => ['Laravel', 'MySQL', 'Tailwind CSS', 'Vite'],
            ],
            [
                'title' => 'Katalog Film (Movix)',
                'short_description' => 'Katalog film dengan pencarian judul dan filter genre.',
                'description' => 'Katalog film sederhana dengan fitur pencarian judul, filter genre, dan halaman detail setiap film.',
                'status' => ProjectStatus::Draft,
                'category' => 'Web',
                'project_date' => null,
                'is_featured' => false,
                'project_url' => null,
                'repository_url' => 'https://example.com/repo/movix',
                'skills' => ['Pemrograman Web', 'Desain Antarmuka'],
                'technologies' => ['Tailwind CSS', 'Vite'],
            ],
        ];
    }
}

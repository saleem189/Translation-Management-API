<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    /**
     * Seed 100,000+ translation records for performance testing.
     * Uses bulk inserts and chunking for optimal performance.
     */
    public function run(): void
    {
        // Clear existing data to avoid unique constraint violations on re-runs
        $this->command->info('Clearing existing data...');
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        DB::table('tag_translation')->truncate();
        DB::table('translations')->truncate();
        DB::table('tags')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $this->command->info('Creating tags...');

        // Create tags first
        $tags = ['mobile', 'web', 'desktop', 'api', 'admin'];
        foreach ($tags as $tagName) {
            Tag::firstOrCreate(['name' => $tagName]);
        }

        $tagIds = Tag::pluck('id')->toArray();

        $this->command->info('Generating 100,000 translations...');

        $locales = ['en', 'fr', 'es', 'de', 'it'];
        $categories = ['auth', 'validation', 'messages', 'errors', 'ui', 'forms'];
        $actions = ['login', 'logout', 'register', 'submit', 'cancel', 'save', 'delete', 'edit'];

        $batchSize = 1000;
        $totalRecords = 100000;
        $batches = ceil($totalRecords / $batchSize);

        $bar = $this->command->getOutput()->createProgressBar($batches);
        $bar->start();

        // Cache timestamp to avoid memory issues
        $timestamp = now();

        for ($batch = 0; $batch < $batches; $batch++) {
            $translations = [];

            for ($i = 0; $i < $batchSize; $i++) {
                $recordNum = ($batch * $batchSize) + $i;
                if ($recordNum >= $totalRecords) break;

                $locale = $locales[array_rand($locales)];
                $category = $categories[array_rand($categories)];
                $action = $actions[array_rand($actions)];

                $translations[] = [
                    'id' => \Illuminate\Support\Str::uuid(),
                    'locale' => $locale,
                    'key' => "{$category}.{$action}.{$recordNum}",
                    'content' => "Translation content for {$category} {$action} in {$locale} - Record {$recordNum}",
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            // Bulk insert
            DB::table('translations')->insert($translations);

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine();

        // Attach random tags using raw DB inserts to avoid memory issues
        $this->command->info('Attaching tags to sample translations...');

        $sampleSize = 10000;
        $translationIds = DB::table('translations')->limit($sampleSize)->pluck('id')->toArray();

        // Cache timestamp to avoid memory issues with repeated now() calls
        $timestamp = now();

        $pivotData = [];
        foreach ($translationIds as $translationId) {
            $numTags = rand(1, 3);
            $selectedTags = array_rand(array_flip($tagIds), $numTags);
            $selectedTags = is_array($selectedTags) ? $selectedTags : [$selectedTags];

            foreach ($selectedTags as $tagId) {
                $pivotData[] = [
                    'id' => \Illuminate\Support\Str::uuid(),
                    'translation_id' => $translationId,
                    'tag_id' => $tagId,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        // Bulk insert pivot data in chunks
        collect($pivotData)->chunk(1000)->each(function ($chunk) {
            DB::table('tag_translation')->insert($chunk->toArray());
        });

        $this->command->info('Seeding complete!');
    }
}

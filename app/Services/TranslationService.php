<?php

namespace App\Services;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class TranslationService
{
    /**
     * Create a new translation.
     */
    public function create(array $data): Translation
    {
        $translation = Translation::create(Arr::only($data, ['locale', 'key', 'content']));

        if (isset($data['tags'])) {
            $translation->tags()->sync($data['tags']); // Expects tag IDs or handles creation logic if needed
        }

        return $translation;
    }

    /**
     * Update a translation.
     */
    public function update(Translation $translation, array $data): Translation
    {
        $translation->update(Arr::only($data, ['locale', 'key', 'content']));

        if (isset($data['tags'])) {
            $translation->tags()->sync($data['tags']);
        }

        return $translation;
    }

    /**
     * Search translations based on filters.
     */
    public function search(array $filters): LengthAwarePaginator
    {
        $query = Translation::query()->with('tags');

        if (!empty($filters['tag'])) {
            $query->whereHas('tags', function (Builder $q) use ($filters) {
                $q->where('name', $filters['tag']);
            });
        }

        if (!empty($filters['key'])) {
            $query->where('key', 'like', '%' . $filters['key'] . '%');
        }

        if (!empty($filters['content'])) {
            $query->where('content', 'like', '%' . $filters['content'] . '%');
        }

        if (!empty($filters['locale'])) {
            $query->where('locale', $filters['locale']);
        }

        return $query->paginate(50); // Standard pagination
    }
}

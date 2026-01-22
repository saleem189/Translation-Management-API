<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use OpenApi\Attributes as OA;

#[OA\Schema(
    title: "Translation",
    description: "Translation model",
    required: ["locale", "key", "content"],
    properties: [
        new OA\Property(property: "id", type: "string", format: "uuid", example: "550e8400-e29b-41d4-a716-446655440000"),
        new OA\Property(property: "locale", type: "string", example: "en"),
        new OA\Property(property: "key", type: "string", example: "auth.login"),
        new OA\Property(property: "content", type: "string", example: "Login to your account"),
        new OA\Property(property: "tags", type: "array", items: new OA\Items(ref: "#/components/schemas/Tag")),
        new OA\Property(property: "created_at", type: "string", format: "date-time"),
        new OA\Property(property: "updated_at", type: "string", format: "date-time")
    ]
)]
class Translation extends Model
{
    /** @use HasFactory<\Database\Factories\TranslationFactory> */
    use HasFactory, HasUuids;

    protected $fillable = ['locale', 'key', 'content'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class)
            ->using(TagTranslation::class)
            ->withPivot('id')
            ->withTimestamps();
    }
}

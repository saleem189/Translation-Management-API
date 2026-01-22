<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class TagTranslation extends Pivot
{
    use HasUuids;

    protected $table = 'tag_translation';

    public $incrementing = false;

    protected $keyType = 'string';
}

<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class TechStack extends Model
{
    use Sortable;

    /** Category key => display label, in display order. */
    public const CATEGORIES = [
        'main' => 'Main',
        'others' => 'Others',
        'tools' => 'Tools',
    ];

    public function sortGroupColumn(): ?string
    {
        return 'category';
    }
}

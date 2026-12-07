<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class SocialLink extends Model
{
    use Sortable;

    /** Icon key => label. Each key has a Blade component at resources/views/components/icons/{key}.blade.php. */
    public const ICONS = [
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'tiktok' => 'TikTok',
        'instagram' => 'Instagram',
    ];
}

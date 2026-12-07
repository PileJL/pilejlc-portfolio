<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Certificate extends Model
{
    use Sortable;

    protected static function booted(): void
    {
        static::deleted(fn (self $certificate) => Media::delete($certificate->image_path));
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->image_path));
    }
}

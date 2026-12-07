<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class PersonalInfo extends Model
{
    /**
     * The portfolio has exactly one personal info row; create it on first access.
     */
    public static function current(): self
    {
        return static::query()->oldest('id')->first() ?? static::create();
    }

    protected function displayPicUrl(): Attribute
    {
        return Attribute::get(fn () => Media::url($this->display_pic_path));
    }
}

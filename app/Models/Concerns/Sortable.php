<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Manual ordering through a `sort_order` column. New records go to the end of
 * their group; moveTo() is called by the drag-and-drop (wire:sort) handlers.
 */
trait Sortable
{
    public static function bootSortable(): void
    {
        static::creating(function (self $model) {
            if (! $model->sort_order) {
                $model->sort_order = (int) $model->siblings()->max('sort_order') + 1;
            }
        });
    }

    /**
     * Column whose value splits records into separately ordered lists (e.g. tech stack category).
     */
    public function sortGroupColumn(): ?string
    {
        return null;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function siblings(): Builder
    {
        $column = $this->sortGroupColumn();

        return static::query()->when($column, fn (Builder $q) => $q->where($column, $this->{$column}));
    }

    /**
     * Move this record to a zero-based position within its group.
     */
    public function moveTo(int $position): void
    {
        $ids = $this->siblings()->ordered()->whereKeyNot($this->getKey())->pluck('id')->all();

        array_splice($ids, max(0, min($position, count($ids))), 0, [$this->getKey()]);

        foreach ($ids as $index => $id) {
            static::whereKey($id)->update(['sort_order' => $index + 1]);
        }
    }
}

<?php

namespace App\Livewire\Concerns;

use Exception;
use Flux\Flux;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared add / edit / delete / drag-to-sort behaviour for the list sections on /edit.
 *
 * The component declares one public property per editable field, plus:
 *  - recordClass(): the Eloquent model class (must use App\Models\Concerns\Sortable)
 *  - fields(): the editable field names
 *  - rules(): validation rules for those fields
 *  - label(): human name used in toasts, e.g. "Project"
 */
trait EditsSortableRecords
{
    /** Id of the record currently loaded into the form, or null when adding. */
    public ?int $editingId = null;

    /** @return class-string<Model> */
    abstract protected function recordClass(): string;

    /** @return list<string> */
    abstract protected function fields(): array;

    abstract protected function label(): string;

    public function save(): void
    {
        $data = array_map(fn ($value) => $value === '' ? null : $value, $this->validate());

        try {
            $this->persist($data);
            Flux::toast("{$this->label()} saved.", variant: 'success', duration: 2000);
            $this->cancelEdit();
        } catch (Exception $e) {
            Flux::toast(heading: "Failed to save {$this->label()}.", text: $e->getMessage(), variant: 'danger', duration: 4000);
        }
    }

    /**
     * Create or update the record. Override to handle extra data such as file uploads.
     */
    protected function persist(array $data): void
    {
        $this->editingId
            ? $this->findRecord($this->editingId)->update($data)
            : $this->recordClass()::create($data);
    }

    public function edit(int $id): void
    {
        $record = $this->findRecord($id);

        $this->resetValidation();
        $this->editingId = $record->getKey();

        foreach ($this->fields() as $field) {
            $this->{$field} = $record->{$field};
        }
    }

    public function cancelEdit(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', ...$this->fields()]);
    }

    public function delete(int $id): void
    {
        try {
            $this->findRecord($id)->delete();

            if ($this->editingId === $id) {
                $this->cancelEdit();
            }

            Flux::toast("{$this->label()} deleted.", variant: 'success', duration: 2000);
        } catch (Exception $e) {
            Flux::toast(heading: "Failed to delete {$this->label()}.", text: $e->getMessage(), variant: 'danger', duration: 4000);
        }
    }

    /**
     * wire:sort handler: move a record to a new zero-based position within its group.
     */
    public function sort(int $id, int $position): void
    {
        $this->findRecord($id)->moveTo($position);
    }

    protected function findRecord(int $id): Model
    {
        return $this->recordClass()::findOrFail($id);
    }
}

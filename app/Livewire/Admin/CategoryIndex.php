<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CategoryIndex extends Component
{
    public bool $showForm = false;

    public ?int $editingId = null;

    public string $code = '';

    public string $name = '';

    public string $description = '';

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(Category $category): void
    {
        $this->resetValidation();
        $this->editingId = $category->id;
        $this->code = $category->code;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($this->editingId)],
            'name' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Category::updateOrCreate(
            ['id' => $this->editingId],
            [
                'code' => strtoupper($this->code),
                'name' => $this->name,
                'description' => $this->description ?: null,
            ],
        );

        session()->flash('success', 'Kategori berhasil disimpan.');
        $this->resetForm();
    }

    public function delete(Category $category): void
    {
        if ($category->vehicles()->exists()) {
            session()->flash('error', 'Kategori masih memiliki kendaraan dan tidak dapat dihapus.');

            return;
        }

        $category->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->code = '';
        $this->name = '';
        $this->description = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.category-index', [
            'categories' => Category::query()->withCount('vehicles')->orderBy('name')->get(),
        ]);
    }
}

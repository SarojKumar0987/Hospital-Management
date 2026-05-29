<?php

namespace App\Livewire\Departments;

use App\Models\Department;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $editMode = false;
    public ?int $departmentId = null;

    public string $name = '';
    public string $description = '';
    public string $icon = '';
    public bool $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'icon' => 'nullable|string|max:10',
        'is_active' => 'boolean',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['name', 'description', 'icon', 'departmentId']);
        $this->editMode = false;
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $dept = Department::findOrFail($id);
        $this->departmentId = $id;
        $this->name = $dept->name;
        $this->description = $dept->description ?? '';
        $this->icon = $dept->icon ?? '';
        $this->is_active = $dept->is_active;
        $this->editMode = true;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => \Illuminate\Support\Str::slug($this->name),
            'description' => $this->description,
            'icon' => $this->icon,
            'is_active' => $this->is_active,
        ];

        if ($this->editMode) {
            Department::findOrFail($this->departmentId)->update($data);
            session()->flash('success', 'Department updated successfully.');
        } else {
            Department::create($data);
            session()->flash('success', 'Department created successfully.');
        }

        $this->showModal = false;
        $this->reset(['name', 'description', 'icon']);
    }

    public function delete(int $id): void
    {
        Department::findOrFail($id)->delete();
        session()->flash('success', 'Department deleted.');
    }

    public function render()
    {
        return view('livewire.departments.index', [
            'departments' => Department::where('name', 'like', '%' . $this->search . '%')
                ->withCount('doctors')
                ->paginate(10),
        ])->layout('layouts.app');
    }
}

<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class ActivityLogIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $action = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedAction(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.activity-log-index', [
            'logs' => ActivityLog::query()
                ->with('user')
                ->when($this->search, fn ($query) => $query->where('description', 'like', '%'.$this->search.'%'))
                ->when($this->action, fn ($query) => $query->where('action', $this->action))
                ->latest('id')
                ->paginate(20),
            'actions' => ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}

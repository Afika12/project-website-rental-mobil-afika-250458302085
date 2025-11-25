<?php

namespace App\Livewire\Dashboard\Pages\User;

use App\Models\User;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{

    use \Livewire\WithPagination;

    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $search = '';

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function confirmDelete($userId)
    {
        $this->dispatch('setIdSelected', $userId);
        Flux::modal('confirm-delete')->show();
    }

    #[On('delete-confirm-user')]
    public function delete($idSelected)
    {
        if (!$idSelected) {
            Flux::toast(variant: 'error', text: 'Pengguna Tidak Ditemukan');
            return;
        }
        $user = User::find($idSelected);
        $user->delete();

        Flux::modal('confirm-delete')->close();
        Flux::toast(variant: 'success', text: 'Pengguna Berhasil Dihapus');
        $this->dispatch('trigger-updated-users');
    }

    public function showDetail($userId)
    {
        $this->dispatch('setUserIdDetail', $userId);
        Flux::modal('modal-detail-user')->show();
    }

    #[\Livewire\Attributes\Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, fn($query) => $query->where('name', 'like', '%' . $this->search . '%'))
            ->tap(fn($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->paginate(10);
    }


    public function render()
    {
        return view('livewire.dashboard.pages.user.index');
    }
}

<?php

namespace App\Livewire\Components\Modal;

use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmDelete extends Component
{
    public $idSelected;
    public function render()
    {
        return view('livewire.components.modal.confirm-delete');
    }

    #[On('setIdSelected')]
    public function setIdSelected($idSelected)
    {
        $this->idSelected = $idSelected;
    }

    public function delete()
    {
        $this->dispatch('delete-confirm', $this->idSelected);
    }

}

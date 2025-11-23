<?php

namespace App\Livewire\Components\Modal;

use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmDelete extends Component
{
    public $idSelected;
    public $nameItem;
    public function mount($nameItem)
    {
        $this->nameItem = $nameItem;
    }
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
        $this->dispatch("delete-confirm-{$this->nameItem}", $this->idSelected);
    }

}

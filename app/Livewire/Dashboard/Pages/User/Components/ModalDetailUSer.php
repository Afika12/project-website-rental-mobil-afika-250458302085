<?php

namespace App\Livewire\Dashboard\Pages\User\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class ModalDetailUSer extends Component
{
    public $userId;
    public $name;
    public $email;
    public $phone;
    public $role;
    public $bookedCount;
    public $isCompletedProfile;


    #[On('setUserIdDetail')]
    public function setUserIdDetail($userId)
    {
        $user = \App\Models\User::find($userId);
        if ($user){
            $this->userId = $user->id;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone = $user->phone;
            $this->role = $user->role;
            $this->bookedCount = $user->bookings()->count();
            $this->isCompletedProfile = $user->isVerified();
        }
    }
    public function render()
    {
        return view('livewire.dashboard.pages.user.components.modal-detail-u-ser');
    }
}

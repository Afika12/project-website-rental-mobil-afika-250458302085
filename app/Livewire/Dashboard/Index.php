<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Index extends Component
{
    public $user;
    public $isVerifiedProfile;
    public $userRole;


    public $data = [
        ['date' => '2025-11-24', 'visitors' => 267],
        ['date' => '2025-11-23', 'visitors' => 0],
        ['date' => '2025-11-22', 'visitors' => 269],
        ['date' => '2025-11-21', 'visitors' => 267],
    ];


    public function mount()
    {
        $this->loadUser();
        $this->userRole = $this->user->role;
        $this->isVerifiedProfile = $this->user->isVerified();
    }


    public function userCount()
    {
        return User::count();
    }
    public function bookingTodayCount()
    {
        if ($this->user->role == 'admin') {
            return Booking::whereMonth('created_at', date('m'))->count();
        }
        return $this->user->bookings()->count();
    }

    #[Computed()]
    public function promoCount()
    {
        return PromoCode::where('start_date', '>', date('Y-m-d'))
            ->where('end_date', '>', date('Y-m-d'))->count();
    }


    #[Computed()]
    public function latestBookings()
    {
        return Booking::when(
            $this->userRole !== 'admin',
            function ($query) {
                $query->where('user_id', $this->user->id);
            }
        )->with('car', 'user', 'payment')->latest()->limit(10)->get();
    }

    public function loadUser()
    {
        $this->user = auth()->user();
    }

    #[Computed()]
    public function bookeds()
    {
        return $this->user->bookings();
    }
    public function render()
    {
        return view('livewire.dashboard.index');
    }
}

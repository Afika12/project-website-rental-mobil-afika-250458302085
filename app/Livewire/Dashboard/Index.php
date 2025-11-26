<?php

namespace App\Livewire\Dashboard;

use App\Models\Booking;
use App\Models\PromoCode;
use App\Models\Review;
use App\Models\User;
use Carbon\CarbonPeriod;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Index extends Component
{
    public $user;
    public $isVerifiedProfile;
    public $userRole;
    public $bookers = [];


    public function mount()
    {
        $this->loadUser();
        $this->userRole = $this->user->role;
        $this->isVerifiedProfile = $this->user->isVerified();
        $this->loadDataBookers();
    }

    public function loadDataBookers()
    {
        $query = Booking::query()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        if ($this->userRole !== 'admin') {
            $query->where('user_id', $this->user->id);
        }

        $bookings = $query->select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as bookers')
        )
            ->groupBy('date')
            ->get()
            ->keyBy(fn($row) => $row->date);

        $period = CarbonPeriod::create(now()->startOfMonth(), now()->endOfMonth());

        $chartData = [];
        foreach ($period as $date) {
            $formattedDate = $date->format('Y-m-d');
            $chartData[] = [
                'date' => $formattedDate,
                'bookers' => $bookings->get($formattedDate)->bookers ?? 0,
            ];
        }

        // dd($chartData);

        $this->bookers =  array_reverse($chartData);
    }


    #[Computed()]
    public function pendingBookingCount()
    {
        if ($this->user->role == 'admin') {
            return Booking::whereHas('payment', function ($query) {
                $query->where('status', 'PENDING');
            })->count();
        }
        return $this->user->bookings()->whereHas('payment', function ($query) {
            $query->where('status', 'PENDING');
        })->count();
    }



    #[Computed()]

    public function userCount()
    {
        return User::count();
    }

    #[Computed()]
    public function bookingTodayCount()
    {
        if ($this->user->role == 'admin') {
            return Booking::whereMonth('created_at', date('m'))->count();
        }
        return $this->user->bookings()->count();
    }

    #[Computed()]
    public function promoActiveCount()
    {
        return PromoCode::where('start_date', '<=', date('Y-m-d'))
            ->where('end_date', '>=', date('Y-m-d'))->count();
    }

    public function createReview($bookingId)
    {
        $this->dispatch('createReview', $bookingId);
        Flux::modal('modal-create-review')->show();
    }


    #[Computed()]
    public function latestBookings()
    {
        return Booking::when(
            $this->userRole !== 'admin',
            function ($query) {
                $query->where('user_id', $this->user->id);
            }
        )->with('car', 'user', 'payment', 'review')->latest()->limit(10)->get();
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


    #[Computed()]
    public function reviewsCount()
    {
        return Review::when(
            $this->userRole !== 'admin',
            function ($query) {
                $query->where('user_id', $this->user->id);
            }
        )->count();
    }
    public function render()
    {
        return view('livewire.dashboard.index');
    }
}

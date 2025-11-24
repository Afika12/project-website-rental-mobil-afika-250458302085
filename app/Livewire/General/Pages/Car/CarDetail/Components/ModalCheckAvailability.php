<?php

namespace App\Livewire\General\Pages\Car\CarDetail\Components;

use App\Models\Booking;
use App\Models\Car;
use Carbon\CarbonPeriod;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class ModalCheckAvailability extends Component
{
    public $carId;
    public $bookedList = '';


    #[On('checkAvailability')]
    public function loadBookedList($carId)
    {
        $this->carId = $carId;
        $bookings = Booking::where('car_id', $carId)
            ->whereHas('payment', function ($query) {
                $query->whereIn('status', ['PENDING', 'WAITING_REVIEW', 'ACCEPTED', 'FINISHED']);
            })
            ->get(['start_date', 'end_date']);

        $bookedDates = [];
        foreach ($bookings as $booking) {
            $period = CarbonPeriod::create($booking->start_date, $booking->end_date);
            foreach ($period as $date) {
                $bookedDates[] = $date->format('Y-m-d');
            }
        }
        $this->bookedList = implode(',', array_unique($bookedDates));
    }
    public function render()
    {
        return view('livewire.general.pages.car.car-detail.components.modal-check-availability');
    }
}

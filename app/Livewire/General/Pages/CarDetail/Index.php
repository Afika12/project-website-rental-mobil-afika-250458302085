<?php

namespace App\Livewire\General\Pages\CarDetail;

use App\Models\Booking;
use App\Models\Car;
use Carbon\CarbonPeriod;
use Flux\Flux;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Index extends Component
{
    #[Layout('components.layouts.general')]

    public string $slug;
    public $bookedList = [];
    public $startDate;
    public $endDate;
    public $errorBooking = false;
    public $errorMessageSetBooking = '';
    public $totalDays = 0;

    protected $rules = [
        'startDate' => 'required|date',
        'endDate' => 'required|date|after_or_equal:startDate',
    ];


    protected $messages = [
        'startDate.required' => 'Tanggal mulai sewa harus diisi.',
        'endDate.required' => 'Tanggal akhir sewa harus diisi.',
        'endDate.after_or_equal' => 'Tanggal akhir sewa harus setelah tanggal mulai sewa.',
    ];

    public function mount($slug)
    {
        $this->slug = $slug;
        if (!$this->car()) {
            abort(404);
        }
        $this->loadBookedList($this->car()->id);
    }

    public function loadBookedList()
    {
        $carId = $this->car()->id;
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

    public function checkAvailability()
    {
        $this->dispatch('checkAvailability', $this->car()->id);
        Flux::modal('modal-check-availability')->show();
    }

    private function checkDateConflict()
    {
        // Reset errors first
        $this->errorBooking = false;
        $this->errorMessageSetBooking = '';

        // Proceed only if both dates are set
        if (empty($this->startDate) || empty($this->endDate)) {
            return;
        }

        $this->validate();

        // Create a period for the user's selection
        $period = CarbonPeriod::create($this->startDate, $this->endDate);
        $datesToBook = [];
        foreach ($period as $date) {
            $datesToBook[] = $date->format('Y-m-d');
        }

        // Get the array of already booked dates
        $bookedDates = explode(',', $this->bookedList);

        // Find the intersection
        $conflictingDates = array_intersect($datesToBook, $bookedDates);

        if (!empty($conflictingDates)) {
            $this->errorBooking = true;
            // Format the conflicting dates for readability
            $formattedDates = array_map(function ($date) {
                return \Carbon\Carbon::parse($date)->format('d M Y');
            }, $conflictingDates);

            $dateString = implode(', ', $formattedDates);

            $this->errorMessageSetBooking = "Tanggal {$dateString} sudah terbooking, disilahkan check kembali";
        }
    }

    public function updatedStartDate()
    {
        $this->checkDateConflict();
    }

    public function updatedEndDate()
    {
        $this->checkDateConflict();
    }

    #[Computed()]
    public function car()
    {
        $data =  Car::where('slug', $this->slug)->with('brand', 'attachments', 'bookings', 'reviews')->firstOrFail();
        //  dd($data->reviews);
        return $data;
    }

    public function rentNow()
    {
        // $this->validate();
        // dd('123');
        $this->checkDateConflict();

        if ($this->errorBooking) {
            throw ValidationException::withMessages([
                'startDate' => $this->errorMessageSetBooking,
            ]);
        }

        if (auth()->check()) {
            $startDate = \Carbon\Carbon::parse($this->startDate);
            $endDate = \Carbon\Carbon::parse($this->endDate);
            $totalDays = $startDate->diffInDays($endDate) + 1;
            $totalPrice = $this->car()->price_per_day * $totalDays;

            $booking = Booking::create([
                'car_id' => $this->car()->id,
                'user_id' => auth()->user()->id,
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'total_days' => $totalDays,
                'total_price' => $totalPrice,
            ]);

            $booking->payment()->create([
                'booking_id' => $booking->id,
                'status' => 'PENDING',
                'transaction_id' => 'NMA' . strtoupper(fake()->bothify('??##??##')),
                'amount' => $totalPrice
            ]);

            return redirect()->route('booking.detail', ['booking_id' => $booking->id]);
        }

        session(['url.intended' => request()->header('Referer', url('/'))]);
        return redirect()->route('login');
    }
    public function render()
    {
        return view('livewire.general.pages.car-detail.index');
    }
}

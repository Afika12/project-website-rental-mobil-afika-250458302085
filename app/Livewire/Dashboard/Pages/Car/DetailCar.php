<?php

namespace App\Livewire\Dashboard\Pages\Car;

use App\Models\Brand;
use App\Models\Car;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\WithFileUploads;
use Exception;
use Illuminate\Support\Str;
use Livewire\Component;


class DetailCar extends Component
{
    use WithFileUploads;

    public $slugCarSelected;
    public Car $carSelected;
    public string $name = '';
    public ?int $brand_id = null;
    public string $model = '';
    public ?int $year = null;
    public ?int $price_per_day = null;
    public ?int $seats = null;
    public string $transmission = '';
    public ?string $description = null;
    public array $attachments = [];
    public array $old_attachments = [];

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:225',
            'brand_id' => 'required|integer|exists:brands,id',
            'model' => 'required|string|max:80',
            'year' => 'required|integer|digits:4',
            'price_per_day' => 'required|integer|min:0',
            'seats' => 'required|integer|min:1',
            'transmission' => 'required|string|max:20',
            'description' => 'nullable|string',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'image|max:2048',
        ];
    }

    protected $messages = [
        'name.required' => 'Nama mobil wajib diisi.',
        'brand_id.required' => 'Merek mobil wajib dipilih.',
        'model.required' => 'Model mobil wajib diisi.',
        'year.required' => 'Tahun mobil wajib diisi.',
        'year.digits' => 'Format tahun tidak valid.',
        'price_per_day.required' => 'Harga sewa per hari wajib diisi.',
        'seats.required' => 'Jumlah kursi wajib diisi.',
        'transmission.required' => 'Jenis transmisi wajib diisi.',
        'attachments.required' => 'Foto mobil wajib diunggah.',
        'attachments.array' => 'Format lampiran tidak valid.',
        'attachments.min' => 'Unggah minimal :min foto mobil.',
        'attachments.*.image' => 'File yang diunggah harus berupa gambar.',
        'attachments.*.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        '*.integer' => 'Input harus berupa angka.',
        '*.min' => 'Input tidak boleh kurang dari :min.',
        '*.max' => 'Input tidak boleh lebih dari :max.',
    ];

    public function mount($slug)
    {
        $this->slugCarSelected = $slug;
        $this->loadCarSelected();
        if( $this->carSelected ) {
            $this->name = $this->carSelected->name;
            $this->brand_id = $this->carSelected->brand_id;
            $this->model = $this->carSelected->model;
            $this->year = $this->carSelected->year;
            $this->price_per_day = $this->carSelected->price_per_day;
            $this->seats = $this->carSelected->seats;
            $this->transmission = $this->carSelected->transmission;
            $this->description = $this->carSelected->description;
            $this->old_attachments = $this->carSelected->attachments->pluck('image')->toArray();
        }
    }

    public function loadCarSelected()
    {
        $this->carSelected = Car::where('slug', $this->slugCarSelected)->with('attachments')->firstOrFail();
        return $this->carSelected;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    #[Computed()]
    public function brands()
    {
        return Brand::all();
    }

    public function create()
    {
        $this->validate();

        try {
            DB::transaction(function () {

                // Create the new car record in the database
                $this->carSelected->update([
                    'name' => $this->name,
                    'brand_id' => $this->brand_id,
                    'model' => $this->model,
                    'year' => $this->year,
                    'price_per_day' => $this->price_per_day,
                    'seats' => $this->seats,
                    'transmission' => $this->transmission,
                    'description' => $this->description,
                ]);

                // Store attachments
                foreach ($this->attachments as $attachment) {
                    // $path = $attachment->store('public/cars');

                    $filename = Str::slug($attachment) . '-' . time() . '.' . $attachment->getClientOriginalExtension();

                    // Simpan file ke storage/app/public/cars/photos
                    $attachment->storeAs('cars/photos/', $filename, 'public');

                    // Simpan path lengkap ke kolom 'photo'
                    $path = '/cars/photos/' . $filename;
                    $this->carSelected->attachments()->create([
                        'image' => $path,
                    ]);
                }
            });

            // Show a success toast notification
            Flux::toast(variant: 'success', text: 'Mobil baru berhasil ditambahkan.');

            // Dispatch an event to notify other components that the car list has been updated
            $this->dispatch('updated-cars');

            // Redirect to the car index page
            return $this->redirect(route('dashboard.car.index'), navigate: true);
        } catch (Exception $e) {
            // If any exception occurs, show an error toast with the exception message
            Flux::toast(variant: 'error', text: "Terjadi kesalahan: " . $e->getMessage());
        }
    }

    public function previewUrl($attachment)
    {
        if ($attachment instanceof \Livewire\TemporaryUploadedFile) {
            return $attachment->temporaryUrl();
        }

        if (is_string($attachment)) {
            return asset('storage/' . ltrim($attachment, '/'));
        }

        return null;
    }


    public function removeAttachment($index)
    {
        array_splice($this->attachments, $index, 1);
    }
    public function render()
    {
        return view('livewire.dashboard.pages.car.detail-car');
    }
}

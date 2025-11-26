<?php

namespace App\Livewire\Dashboard\Pages\User;

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class UserDocument extends Component
{
    use WithFileUploads;
    public $id = null;
    public $userSelected;
    public $name;
    public $email;
    public $phone;
    public $ktp;
    public $sim;
    public $address;
    public $photo;
    public $prev_photo;
    public $messageErrorCompleteness;

    public function mount($id = null)
    {
        $this->id = $id;
        $this->loadUserDocument();

        if ($this->userSelected) {
            $this->name = $this->userSelected->name;
            $this->email = $this->userSelected->email;
            $this->photo = $this->userSelected->photo;
            $this->phone = $this->userSelected->phone;
            $this->ktp = $this->userSelected->document?->ktp;
            $this->sim = $this->userSelected->document?->sim;
            $this->address = $this->userSelected->document?->address;
        }

        $this->checkCompleteness();
    }

    public function checkCompleteness()
    {
        // Map field => label
        $fields = [
            'photo'   => 'Foto',
            'phone'   => 'Nomor Telepon',
            'ktp'     => 'KTP',
            'sim'     => 'SIM',
            'address' => 'Alamat',
        ];

        $missing = [];

        // Cek tiap field secara dinamis
        foreach ($fields as $property => $label) {
            if (empty($this->$property)) {
                $missing[] = $label;
            }
        }

        // Buat pesan
        $this->messageErrorCompleteness = !empty($missing)
            ? 'Silahkan lengkapi data: ' . implode(', ', $missing)
            : '';
    }


    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
        'address' => ['required', 'string'],
        'phone' => ['nullable', 'string'],
    ];

    protected $messages = [
        'photo.image' => 'Gambar harus berupa gambar.',
        'photo.max' => 'Ukuran gambar maksimal 2MB.',
        'photo.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg.',
        'ktp.required' => 'File KTP tidak boleh kosong.',
        'ktp.max' => 'Ukuran file maksimal 2MB.',
        'ktp.mimes' => 'Format file harus jpeg, png, jpg, gif, svg, atau pdf.',
        'sim.required' => 'File SIM tidak boleh kosong.',
        'sim.max' => 'Ukuran file maksimal 2MB.',
        'sim.mimes' => 'Format file harus jpeg, png, jpg, gif, svg, atau pdf.',
        'address.required' => 'Alamat tidak boleh kosong.',
    ];

    public function loadUserDocument()
    {
        if ($this->id && auth()->user()->role === 'admin') {
            $this->userSelected = User::with('document')->find($this->id);
        } else {
            $this->userSelected = User::with('document')->find(auth()->id());
        }
    }

    public function updatedPhoto()
    {
        if ($this->photo) {
            if ($this->photo instanceof \Illuminate\Http\UploadedFile) {
                $this->validate([
                    'photo' => 'required|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
                ]);

                $this->prev_photo = $this->photo->temporaryUrl();
            } else {
                $this->prev_photo = asset('storage/' . $this->photo);
            }
        }
    }

    public function updated($field)
    {
        if ($field === 'email' && $this->email !== $this->userSelected->email) {
            $this->validateOnly($field, ['email' => 'unique:users,email']);
        } else {
            $this->validateOnly($field);
        }
    }

    public function updateUserDocument()
    {
        if ($this->photo instanceof \Illuminate\Http\UploadedFile) {
            $this->validate(['photo' => 'image|max:2048|mimes:jpeg,png,jpg,gif,svg']);
        }

        if ($this->ktp instanceof \Illuminate\Http\UploadedFile) {
            $this->validate(['ktp' => 'required|max:2048|mimes:jpeg,png,jpg,gif,svg']);
        } else {
            $this->validate(['ktp' => 'required|string']);
        }

        if ($this->sim instanceof \Illuminate\Http\UploadedFile) {
            $this->validate(['sim' => 'required|max:2048|mimes:jpeg,png,jpg,gif,svg']);
        } else {
            $this->validate(['sim' => 'required|string']);
        }

        if ($this->photo instanceof \Illuminate\Http\UploadedFile) {
            if ($this->userSelected->photo) {
                Storage::disk('public')->delete($this->userSelected->photo);
            }
            $filename = Str::slug($this->name) . '-' . time() . '.' . $this->photo->getClientOriginalExtension();
            $photoPath = $this->photo->storeAs('users/photos', $filename, 'public');
            $this->userSelected->forceFill(['photo' => $photoPath])->save();
        }

        $pathKtp = $this->userSelected->document?->ktp;
        $pathSim = $this->userSelected->document?->sim;

        if ($this->ktp instanceof \Illuminate\Http\UploadedFile) {
            if ($this->userSelected->document?->ktp) {
                Storage::disk('local')->delete($this->userSelected->document->ktp);
            }
            $filename = 'ktp-' . Str::slug($this->name) . '-' . time() . '.' . $this->ktp->getClientOriginalExtension();
            $pathKtp = $this->ktp->storeAs('users/documents', $filename, 'local');
        }

        if ($this->sim instanceof \Illuminate\Http\UploadedFile) {
            if ($this->userSelected->document?->sim) {
                Storage::disk('local')->delete($this->userSelected->document->sim);
            }
            $filename = 'sim-' . Str::slug($this->name) . '-' . time() . '.' . $this->sim->getClientOriginalExtension();
            $pathSim = $this->sim->storeAs('users/documents', $filename, 'local');
        }

        $this->userSelected->update([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);

        $this->userSelected->document()->updateOrCreate(
            ['user_id' => $this->userSelected->id],
            [
                'ktp' => $pathKtp,
                'sim' => $pathSim,
                'address' => $this->address
            ]
        );

        Flux::toast(variant: 'success', text: 'Data Pengguna Berhasil Diubah');
    }

    public function downloadKtp()
    {
        $document = $this->userSelected->document;
        if ($document && $document->ktp && Storage::disk('local')->exists($document->ktp)) {
            return Storage::disk('local')->download($document->ktp);
        }

        session()->flash('error', 'File KTP tidak ditemukan.');
        return null;
    }

    public function downloadSim()
    {
        $document = $this->userSelected->document;
        if ($document && $document->sim && Storage::disk('local')->exists($document->sim)) {
            return Storage::disk('local')->download($document->sim);
        }

        session()->flash('error', 'File SIM tidak ditemukan.');
        return null;
    }

    public function render()
    {
        return view('livewire.dashboard.pages.user.user-document');
    }
}

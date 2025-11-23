<?php

namespace App\Livewire\Settings;

use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

class Profile extends Component
{
    use WithFileUploads;

    public $user;

    public $photo;

    public $prev_photo;

    public string $name = '';

    public string $email = '';

    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
    ];

    protected $messages = [
        'photo.image' => 'Gambar harus berupa gambar.',
        'photo.max' => 'Ukuran gambar maksimal 2MB.',
        'photo.mimes' => 'Format gambar harus jpeg, png, jpg, gif, svg.',
        'name.required' => 'Nama harus diisi.',
        'name.string' => 'Nama harus berupa string.',
        'name.max' => 'Panjang nama maksimal 255 karakter.',
        'email.required' => 'Email harus diisi.',
        'email.string' => 'Email harus berupa string.',
        'email.email' => 'Format email tidak valid.',
        'email.max' => 'Panjang email maksimal 255 karakter.',
        'email.unique' => 'Email sudah terdaftar.',
    ];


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

    public function updated()
    {
        $this->validate();
        if ($this->email !== $this->user->email) {
            $this->validate([
                'email' => 'unique:users,email',
            ]);
        }
    }

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->photo = $this->user->photo;
        $this->updatedPhoto();
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate();

        if ($this->email != $user->email) {
            $this->validate([
                'email' => 'unique:users,email',
            ]);
        }
        $user->fill($validated);

        if ($this->photo instanceof \Illuminate\Http\UploadedFile) {

            $this->validate([
                'photo' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,gif,svg',
            ]);

            if ($user->photo) {
                // Hapus gambar lama jika ada
                Storage::disk('public')->delete($user->photo);
            }
            $filename = Str::slug($this->name) . '-' . time() . '.' . $this->photo->getClientOriginalExtension();

            // Simpan file ke storage/app/public/artikels/photos
            $this->photo->storeAs('users/photos/', $filename, 'public');

            // Simpan path lengkap ke kolom 'photo'
            $user->photo = '/users/photos/' . $filename;
            $user->save();
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: 'Profil berhasil diperbarui!');

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard.index', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}

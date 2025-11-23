<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Update your name and email address')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <div class="w-fit h-fit relative">
                <label for="photo" class="!absolute top-3 right-3 cursor-pointer p-2 rounded-lg bg-accent z-10">
                    <flux:icon name="pencil" class="!stroke-white size-5" />
                    <input type="file" wire:model="photo" id="photo" class="hidden">
                </label>
                @if ($prev_photo)
                    <img src="{{ $prev_photo }}" class="w-40 h-40 object-cover rounded-lg" alt="{{ $name }}">
                @else
                    <flux:avatar size="xl" src="{{ asset('images/default-avatar.jpg') }}"
                        class="w-40 h-40 object-cover rounded-lg" alt="{{ $name }}" />
                @endif
            </div>
            @error('photo')
                <flux:text class="text-sm text-red-400">{{ $message }}</flux:text>
            @enderror
            <flux:input wire:model.blur="name" :label="__('Name')" type="text" required autofocus
                autocomplete="name" />

            <div>
                <flux:input wire:model.blur="email" :label="__('Email')" type="email" required
                    autocomplete="email" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer"
                                wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>

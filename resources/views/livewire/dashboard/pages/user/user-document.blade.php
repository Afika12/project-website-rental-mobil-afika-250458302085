<div class="flex flex-col gap-3 md:gap-4 lg:gap-5 md:py-12">
    <div class="w-full flex justify-center">
        <div class="w-full max-w-xl mx-auto flex flex-col gap-3 md:gap-4">
            <div class="flex justify-between items-center mb-4">
                <div class="flex flex-col gap-1 ">
                    <flux:heading size="xl">{{ __('Dokumen Pengguna') }}</flux:heading>
                    <flux:breadcrumbs>
                        <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                        <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                        <flux:breadcrumbs.item separator="slash">Dokumen Pengguna</flux:breadcrumbs.item>
                    </flux:breadcrumbs>
                </div>
            </div>
            <div class="flex flex-col gap-3">
                <div class="w-fit h-fit relative">
                    <label for="photo" class="!absolute top-3 right-3 cursor-pointer p-2 rounded-lg bg-accent z-10">
                        <flux:icon name="pencil" class="!stroke-white size-5" />
                        <input type="file" wire:model="photo" id="photo" class="hidden">
                    </label>
                    @if ($prev_photo)
                        <img src="{{ $prev_photo }}" class="w-40 h-40 object-cover rounded-lg"
                            alt="{{ $name }}">
                    @elseif($photo)
                        <img src="{{ asset('storage/' . $photo) }}" class="w-40 h-40 object-cover rounded-lg"
                            alt="{{ $name }}">
                    @else
                        <flux:avatar size="xl" src="{{ asset('images/default-avatar.jpg') }}"
                            class="w-40 h-40 object-cover rounded-lg" alt="{{ $name }}" />
                    @endif
                </div>
                <flux:input label="Nama Pengguna" wire:model.live.debounce="name" placeholder="Nama Lengkap Pengguna" />
                <flux:input label="Email" wire:model.live.debounce="email" placeholder="Email Pengguna" />
                <flux:input label="Phone" wire:model.live.debounce="phone" placeholder="Phone Pengguna" />
                <div class="flex flex-col gap-2">
                    <flux:file-upload wire:model="ktp" label="Upload KTP">
                        <flux:file-upload.dropzone heading="Drop file or image KTP here or click to browse"
                            text="JPG, PNG, GIF, PDF up to 2MB" />
                    </flux:file-upload>
                    @if ($ktp && !$errors->has('ktp') && is_string($ktp))
                        <div class="mt-4 flex flex-col gap-2">
                            <flux:file-item heading="{{ basename($ktp) }}" size="">
                                <x-slot name="actions">
                                    <flux:button size="sm" icon:trailing="inbox-arrow-down"
                                        wire:click="downloadKtp" class="text-primary-500 hover:underline">
                                        Download
                                    </flux:button>
                                </x-slot>
                            </flux:file-item>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-2">
                    <flux:file-upload wire:model="sim" label="Upload SIM">
                        <flux:file-upload.dropzone heading="Drop file or image SIM here or click to browse"
                            text="JPG, PNG, GIF, PDF up to 2MB" />
                    </flux:file-upload>
                    @if ($sim && !$errors->has('sim') && is_string($sim))
                        <div class="mt-4 flex flex-col gap-2">
                            <flux:file-item heading="{{ basename($sim) }}" size="">
                                <x-slot name="actions">
                                    <flux:button size="sm" icon:trailing="inbox-arrow-down"
                                        wire:click="downloadSim" class="text-primary-500 hover:underline">
                                        Download
                                    </flux:button>
                                </x-slot>
                            </flux:file-item>
                        </div>
                    @endif
                </div>
                <flux:textarea label="Alamat" wire:model.live.debounce="address" placeholder="Alamat Pengguna">
                </flux:textarea>
                {{-- @if ($userSelected->isVerified())

                @else

                @endif --}}

                <flux:card
                    class="overflow-hidden col-span-2 md:col-span-1 h-fit flex justify-between gap-4 {{ $userSelected->isVerified() ? 'bg-sky-200 dark:bg-sky-500/5' : 'bg-red-100 dark:bg-red-500/5' }}">
                    <div class="flex flex-col gap-3">
                        <div class="flex flex-col h-full gap-2">
                            <h5 class="text-sm md:text-base font-semibold">Data Anda
                                {{ $userSelected->isVerified() ? 'Sudah Lengkap' : 'Belum Lengkap' }} </h5>
                            <p class="text-xs md:text-sm">{{ $messageErrorCompleteness }}
                            </p>
                        </div>
                    </div>
                    <div class="w-fit {{ $userSelected->isVerified() ? 'text-sky-400' : 'text-red-400' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" class="size-10"
                            viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M9.592 3.2a6 6 0 0 1-.495.399c-.298.2-.633.338-.985.408c-.153.03-.313.043-.632.068c-.801.064-1.202.096-1.536.214a2.71 2.71 0 0 0-1.655 1.655c-.118.334-.15.735-.214 1.536a6 6 0 0 1-.068.632c-.07.352-.208.687-.408.985c-.087.13-.191.252-.399.495c-.521.612-.782.918-.935 1.238c-.353.74-.353 1.6 0 2.34c.153.32.414.626.935 1.238c.208.243.312.365.399.495c.2.298.338.633.408.985c.03.153.043.313.068.632c.064.801.096 1.202.214 1.536a2.71 2.71 0 0 0 1.655 1.655c.334.118.735.15 1.536.214c.319.025.479.038.632.068c.352.07.687.209.985.408c.13.087.252.191.495.399c.612.521.918.782 1.238.935c.74.353 1.6.353 2.34 0c.32-.153.626-.414 1.238-.935c.243-.208.365-.312.495-.399c.298-.2.633-.338.985-.408c.153-.03.313-.043.632-.068c.801-.064 1.202-.096 1.536-.214a2.71 2.71 0 0 0 1.655-1.655c.118-.334.15-.735.214-1.536c.025-.319.038-.479.068-.632c.07-.352.209-.687.408-.985c.087-.13.191-.252.399-.495c.521-.612.782-.918.935-1.238c.353-.74.353-1.6 0-2.34c-.153-.32-.414-.626-.935-1.238a6 6 0 0 1-.399-.495a2.7 2.7 0 0 1-.408-.985a6 6 0 0 1-.068-.632c-.064-.801-.096-1.202-.214-1.536a2.71 2.71 0 0 0-1.655-1.655c-.334-.118-.735-.15-1.536-.214a6 6 0 0 1-.632-.068a2.7 2.7 0 0 1-.985-.408a6 6 0 0 1-.495-.399c-.612-.521-.918-.782-1.238-.935a2.71 2.71 0 0 0-2.34 0c-.32.153-.626.414-1.238.935"
                                opacity="0.5" />
                            <path fill="currentColor"
                                d="M16.374 9.863a.814.814 0 0 0-1.151-1.151l-4.85 4.85l-1.595-1.595a.814.814 0 0 0-1.151 1.151l2.17 2.17a.814.814 0 0 0 1.15 0z" />
                        </svg>
                    </div>
                </flux:card>
                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" wire:click="updateUserDocument" variant="primary">Update</flux:button>
                </div>
            </div>
        </div>
    </div>
</div>

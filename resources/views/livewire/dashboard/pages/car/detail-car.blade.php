<div>
    <form wire:submit.prevent="create" class="flex flex-col gap-3 md:gap-4 lg:gap-5">
        {{-- Page Header --}}
        <div class="flex justify-between items-center">
            <div class="flex flex-col gap-1">
                <flux:heading size="xl">{{ __('Tambah Mobil Baru') }}</flux:heading>
                <flux:breadcrumbs>
                    <flux:breadcrumbs.item href="{{ route('dashboard') }}" wire:navigate separator="slash">Dashboard
                    </flux:breadcrumbs.item>
                    <flux:breadcrumbs.item href="{{ route('dashboard.car.index') }}" wire:navigate separator="slash">Mobil
                    </flux:breadcrumbs.item>
                    <flux:breadcrumbs.item>Tambah Mobil</flux:breadcrumbs.item>
                </flux:breadcrumbs>
            </div>
        </div>

        <flux:separator />
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4  ">
            <div class="">
                <flux:file-upload wire:model.live.debounce="attachments" multiple label="Foto Mobil">
                    <flux:file-upload.dropzone heading="Drop files here or click to browse"
                        text="JPG, PNG, GIF up to 2MB" />
                </flux:file-upload>

                @error('attachments')
                    <flux:error>{{ $message }}</flux:error>
                @enderror
                <div class="mt-4 flex flex-col gap-2">
                    @if ($attachments)
                        @forelse ($attachments as $index => $attachment)
                            <flux:file-item heading="{{ $attachment->getClientOriginalName() ?? 'File #' . $index }}"
                                image="{{ $this->previewUrl($attachment) }}">
                                <x-slot name="actions">
                                    <flux:file-item.remove wire:click="removeAttachment({{ $index }})" />
                                </x-slot>
                            </flux:file-item>
                        @empty
                            <p class="text-neutral-500">Belum ada file yang diupload.</p>
                        @endforelse
                    @endif
                </div>
                <div class="flex gap-2 items-center mt-6">
                    <p class="text-xs md:text-sm w-full text-neutral-500">Foto Mobil yang tersimpan</p>
                    <flux:separator class="w-full" />
                </div>
                <div class="mt-4 flex flex-col gap-2">
                    @if ($old_attachments)
                        @forelse ($old_attachments as $index => $attachment)
                            <flux:file-item heading="{{ $attachment }}"
                                image="{{ $this->previewUrl($attachment) }}">
                                <x-slot name="actions">
                                    <flux:file-item.remove wire:click="removeAttachment({{ $index }})" />
                                </x-slot>
                            </flux:file-item>
                        @empty
                            <p class="text-neutral-500">Belum ada file yang diupload.</p>
                        @endforelse
                    @endif
                </div>
            </div>
            {{-- Form Fields --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                    {{-- Name --}}
                        <flux:input label="Name" id="name" wire:model.live.debounce="name" />
                    {{-- Brand --}}
                    <flux:field>
                        <flux:label for="brand_id">Merek</flux:label>
                        <flux:select id="brand_id" variant="listbox" wire:model.live.debounce="brand_id"
                            placeholder="Pilih Merek...">
                            @foreach ($this->brands as $brand)
                                <flux:select.option value="{{ $brand->id }}">{{ $brand->name }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:field>

                    {{-- Model --}}
                    <flux:field>
                        <flux:input label="Model" id="model" wire:model.live.debounce="model" />
                    </flux:field>

                    {{-- Year --}}
                    <flux:field>
                        <flux:input label="Tahun" id="year" wire:model.live.debounce="year" type="number" />
                    </flux:field>

                    {{-- Price per Day --}}
                    <flux:field>
                        <flux:input label="Harga Sewa per Hari" id="price_per_day" wire:model.live.debounce="price_per_day" type="number" />
                    </flux:field>

                    {{-- Seats --}}
                    <flux:field>
                        <flux:input label="Jumlah Kursi" id="seats" wire:model.live.debounce="seats" type="number" />
                    </flux:field>

                    {{-- Transmission --}}
                    <flux:field>
                        <flux:input label="Transmisi" id="transmission" wire:model.live.debounce="transmission" />
                    </flux:field>

                    {{-- Description --}}
                    <flux:field class="md:col-span-2">
                        <flux:editor id="description" wire:model.live.debounce="description" />
                    </flux:field>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="w-full flex justify-end gap-2">
            <flux:button type="button" variant="outline" href="{{ route('dashboard.car.index') }}" wire:navigate>
                Batal
            </flux:button>
            <flux:button type="submit" variant="primary">
                Update Mobil
            </flux:button>
        </div>
    </form>
</div>

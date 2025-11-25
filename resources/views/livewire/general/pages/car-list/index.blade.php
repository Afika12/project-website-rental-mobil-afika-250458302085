<div class="">

    {{-- Start Car List --}}

    <section class="bg-gray-2 py-12 md:py-16 lg:py-20">
        <div class="container mx-auto px-4 flex flex-col gap-8 w-full">
            <div
                class="w-full bg-white dark:bg-neutral-800 p-4 md:p-6 rounded-2xl shadow-sm sticky top-20 md:top-24 z-10">
                <div class="flex flex-col gap-6">
                    <!-- Title & Subtitle -->
                    <div class="flex flex-col gap-1">
                        <h2 class="text-xl md:text-2xl font-bold text-dark dark:text-white">
                            Temukan Mobil Favorit Anda
                        </h2>
                        <p class="text-neutral-500 dark:text-neutral-400">
                            Cari berdasarkan nama mobil atau filter berdasarkan brand.
                        </p>
                    </div>
                    <div class="w-full flex flex-row gap-3">
                        <!-- Search & Filters -->
                        <div class="flex flex-col md:flex-row gap-3 w-full">

                            <!-- Search -->
                            <flux:input class="!rounded-xl" wire:model.live.debounce="search"
                                placeholder="Cari mobil berdasarkan nama atau tipe..." />

                            <!-- Brand Filter -->
                            <div class="w-full flex gap-3">
                                <flux:select class="!rounded-xl" variant="listbox" placeholder="Pilih Brand..."
                                    wire:model.live="selectedBrand">
                                    @forelse ($this->brands as $brand)
                                        <flux:select.option value="{{ $brand->id }}">
                                            {{ $brand->name }}
                                        </flux:select.option>
                                    @empty
                                        <flux:select.option>
                                            Tidak ada brand tersedia
                                        </flux:select.option>
                                    @endforelse
                                </flux:select>
                                <!-- Reset Filter -->
                                <div class="md:hidden col-span-1 flex justify-end items-end">
                                    <flux:button wire:click="resetFilters" icon="arrow-path" variant="primary"
                                        class="w-fit px-2 !rounded-xl" />
                                </div>
                            </div>
                        </div>
                        <!-- Reset Filter -->
                        <div class="hidden md:flex col-span-1 justify-end items-end">
                            <flux:button wire:click="resetFilters" icon="arrow-path" variant="primary"
                                class="w-fit px-2 !rounded-xl" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 md:gap-4 lg:gap-5 box-border">
                @forelse ($this->cars as $car)
                    <a href="{{ route('car.detail', $car->slug) }}"
                        class="w-full overflow-hidden rounded-2xl shadow-1 duration-300 hover:shadow-3
            dark:bg-neutral-800 dark:shadow-card dark:hover:shadow-3 p-3 md:p-4 bg-neutral-100 relative group
            hover:cursor-pointer transform-gpu transition-transform
            hover:[transform:rotateX(6deg)_rotateY(-6deg)_translateY(-4px)]
            [perspective:1000px] box-border">

                        @php
                            $attachment = $car->attachments->first();
                            $photo = $attachment
                                ? asset('storage/' . ltrim($attachment->image, '/'))
                                : asset('images/default-car.webp');
                        @endphp
                        <img src="{{ $photo }}"
                            alt="image" class="w-full rounded-xl" />

                        <div class="p-3 md:p-4 flex flex-col justify-center gap-1">
                            <h5 class="block text-base md:text-xl text-dark dark:text-white">
                                {{ $car->name }}
                            </h5>
                            <h4 class="block text-xl md:text-2xl font-semibold text-accent dark:text-white">
                                Rp {{ number_format($car->price_per_day, 0, ',', '.') }} <span
                                    class="text-sm">/Hari</span>
                            </h4>
                        </div>

                        <flux:badge variant="solid" class="absolute top-6 right-6" color="green">
                            {{ $car->brand->name }}
                        </flux:badge>
                    </a>
                @empty
                    <flux:card class="w-full col-span-3">Tidak ada mobil tersedia saat ini.</flux:card>
                @endforelse

            </div>

            @if ($this->cars->hasMorePages())
                <div class="w-full flex justify-center">
                    <flux:button variant="outline" wire:click="loadMore" icon:trailing="arrow-path">Load More
                    </flux:button>
                </div>
            @endif
        </div>
    </section>

    {{-- End Car List --}}



    {{-- Start CTA   --}}



    <livewire:general.components.cta />

    {{-- End CTA --}}
</div>

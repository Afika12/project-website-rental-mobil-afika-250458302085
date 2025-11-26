<div class="container mx-auto px-4">
    <div class="flex flex-col gap-3 md:gap-4 lg:gap-5 py-10 md:py-12">
        <div class="w-full flex justify-center">
            <div class="w-full max-w-xl mx-auto flex flex-col gap-3 md:gap-4">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex flex-col gap-1 ">
                        <flux:heading size="xl">{{ __('Booking') }}</flux:heading>
                        <flux:breadcrumbs>
                            <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                            <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                            <flux:breadcrumbs.item separator="slash">Booking</flux:breadcrumbs.item>
                        </flux:breadcrumbs>
                    </div>
                </div>
                <flux:accordion variant="reverse">
                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Detail Mobil</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="flex flex-col gap-4">
                                <div class="flex gap-4">
                                    @php
                                        $attachment = $this->booking()->carAttachments->first();
                                        $photoCar = $attachment
                                            ? asset('storage/' . ltrim($attachment->image, '/'))
                                            : asset('images/default-car.webp');
                                    @endphp
                                    <div class="size-22 aspect-square! rounded-xl overflow-hidden">
                                        <img src="{{ $photoCar }}" class="w-full h-full object-cover"
                                            alt="Mobil">
                                    </div>

                                    <div class="flex flex-col gap-1 w-full">
                                        <flux:badge variant="solid" size="sm" class="w-fit" color="green">
                                            {{ $this->booking()->car->brand->name }}
                                        </flux:badge>
                                        <h6 class="text-base md:text-xl font-semibold line-clamp-2">
                                            {{ $this->booking()->car->name }}
                                        </h6>
                                        <p class="text-xs opacity-50">Model: {{ $this->booking()->car->model }} |
                                            Transmission : {{ $this->booking()->car->transmission }} | Seats: Max
                                            {{ $this->booking()->car->seats, 1 }} Penumpang</p>
                                    </div>
                                </div>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>
                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Detail Waktu</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                                    <div
                                        class="p-2 rounded-md text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-700/50 w-fit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path fill="currentColor" fill-rule="evenodd"
                                                    d="M7 4.018c-.54.023-.928.074-1.271.19a4 4 0 0 0-2.522 2.52C3 7.349 3 8.115 3 9.649c0 .095 0 .143.013.181a.25.25 0 0 0 .158.158c.038.013.086.013.182.013h17.294c.096 0 .144 0 .182-.013a.25.25 0 0 0 .158-.158C21 9.791 21 9.743 21 9.647c0-1.533 0-2.3-.207-2.918a4 4 0 0 0-2.522-2.522c-.343-.115-.732-.166-1.271-.189V6.5a1.5 1.5 0 0 1-3 0V4h-4v2.5a1.5 1.5 0 1 1-3 0z"
                                                    clip-rule="evenodd" />
                                                <path fill="currentColor" fill-opacity="0.25"
                                                    d="M3 11.5c0-.236 0-.354.073-.427S3.264 11 3.5 11h17c.236 0 .354 0 .427.073s.073.191.073.427v.5c0 3.771 0 5.657-1.172 6.828S16.771 20 13 20h-2c-3.771 0-5.657 0-6.828-1.172S3 15.771 3 12z" />
                                                <path stroke="currentColor" stroke-linecap="round" d="M8.5 2.5v4m7-4v4"
                                                    stroke-width="1" />
                                            </g>
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <flux:heading class="opacity-70 text-sm">Tanggal Awal: </flux:heading>
                                        <h5 class="capitalize font-semibold">
                                            {{ \Carbon\Carbon::parse($this->booking()->start_date)->translatedFormat('d F Y') }}
                                        </h5>
                                    </div>
                                </flux:card>
                                <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                                    <div
                                        class="p-2 rounded-md text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-700/50 w-fit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M10 20h4c3.771 0 5.657 0 6.828-1.172S22 15.771 22 12c0-.442-.002-1.608-.004-2H2c-.002.392 0 1.558 0 2c0 3.771 0 5.657 1.171 6.828S6.23 20 10 20"
                                                opacity="0.5" />
                                            <path fill="currentColor"
                                                d="M9.995 4h4.01c3.781 0 5.672 0 6.846 1.116c.846.803 1.083 1.96 1.149 3.884v1H2V9c.066-1.925.303-3.08 1.149-3.884C4.323 4 6.214 4 9.995 4M12.5 15.25a.75.75 0 0 0 0 1.5H14a.75.75 0 0 0 0-1.5zm-6.5 0a.75.75 0 0 0 0 1.5h4a.75.75 0 0 0 0-1.5z" />
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <flux:heading class="opacity-70 text-sm">Tanggal Akhir: </flux:heading>
                                        <h5 class="capitalize font-semibold">
                                            {{ \Carbon\Carbon::parse($this->booking()->end_date)->translatedFormat('d F Y') }}
                                        </h5>
                                    </div>
                                </flux:card>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>

                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Terapkan Discount</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="w-full flex flex-col gap-5 pt-4">
                                <div class="flex gap-3">
                                    <flux:input wire:model.live.debounce="codePromo" placeholder="Masukkan Kode Promo">
                                    </flux:input>
                                    @error('codePromo')
                                        <p class="text-red-500">{{ $message }}</p>
                                    @enderror
                                    @if ($isVerifiedCodePromo)
                                        <flux:button wire:click="applyPromo" icon="check-badge" variant="primary">
                                            Terapkan Kode Promo</flux:button>
                                    @else
                                        <flux:button wire:click="checkKodePromo" icon="check-badge" variant="outline">
                                            Cek Kode Promo</flux:button>
                                    @endif
                                </div>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>

                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Total Harga</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="w-full flex flex-col gap-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                </div>
                                <div class="">
                                    <flux:table
                                        container:class="min-h-70 max-h-100 h-full rounded-xl overflow-hidden bg-neural-100 dark:bg-neutral-800 p-2">
                                        <flux:table.columns sticky
                                            class="sticky top-0 bg-neutral-50 dark:bg-neutral-700!">
                                            <flux:table.column>Mobil</flux:table.column>
                                            <flux:table.column>Price Per Hari</flux:table.column>
                                            <flux:table.column>Total Hari</flux:table.column>
                                            <flux:table.column>Total</flux:table.column>
                                        </flux:table.columns>
                                        <flux:table.rows>
                                            <flux:table.row>
                                                <flux:table.cell class="flex items-center gap-3  max-w-50">
                                                    <flux:avatar size="xs" size="base"
                                                        src="{{ $photoCar }}" />
                                                    <p class="text-sm line-clamp-2">
                                                        {{ $this->booking->car->name }}
                                                    </p>
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->booking->car->price_per_day ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>
                                                <flux:table.cell class="whitespace-nowrap">
                                                    {{ $this->booking->total_days }}
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->booking->total_price ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>
                                            </flux:table.row>
                                        </flux:table.rows>
                                        <flux:table.rows>
                                            <flux:table.row>
                                                <flux:table.cell class="flex items-center gap-3  max-w-50">

                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Discount
                                                </flux:table.cell>
                                                <flux:table.cell class="whitespace-nowrap">
                                                    {{ $promoSelected->discount_percent ?? '' }}%
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->booking->promo->discount_amount ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>
                                            </flux:table.row>
                                        </flux:table.rows>
                                        <flux:table.rows>
                                            <flux:table.row>
                                                <flux:table.cell class="flex items-center gap-3  max-w-50">

                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                </flux:table.cell>
                                                <flux:table.cell class="whitespace-nowrap">
                                                    Total Bayar
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->booking->payment->amount ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>
                                            </flux:table.row>
                                        </flux:table.rows>
                                    </flux:table>
                                </div>

                                @if (!$this->booking()->user->isVerified())
                                    <div
                                        class="flex items-start gap-2 rounded-lg border border-red-300 bg-red-50 dark:bg-red-500/10 p-3">
                                        <flux:icon name="exclamation-triangle"
                                            class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />

                                        <p class="text-sm text-red-700 dark:text-red-300 leading-relaxed">
                                            {{ auth()->user()->isAdmin() ? 'Pengguna' : 'Anda' }} belum dapat
                                            melanjutkan
                                            pembayaran karena data dokumen belum lengkap.
                                            <a href="{{ route('dashboard.user.document') }}"
                                                class="font-semibold underline text-red-900 dark:text-white">
                                                Klik di sini
                                            </a>
                                            untuk melengkapinya.
                                        </p>
                                    </div>
                                @endif

                                <flux:button variant="primary" wire:click="save"
                                    :disabled="! $this->booking()->user->isVerified()">
                                    Lanjutkan Pembayaran
                                </flux:button>
                                <flux:button type="button" href="{{ route('dashboard') }}">
                                    Kembali
                                </flux:button>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>
                    </flux:accordion.heading>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto px-4">
    <div class="flex flex-col gap-3 md:gap-4 lg:gap-5  md:py-12">
        <div class="w-full flex justify-center">
            <div class="w-full max-w-xl mx-auto flex flex-col gap-3 md:gap-4">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex flex-col gap-1 ">
                        <flux:heading size="xl">{{ __('Pembayaran') }}</flux:heading>
                        <flux:breadcrumbs>
                            <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                            <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                            <flux:breadcrumbs.item separator="slash">Pembayaran</flux:breadcrumbs.item>
                        </flux:breadcrumbs>
                    </div>
                    @if (auth()->user()->isAdmin())
                        <flux:button icon="pencil" size="sm" wire:click="changeStatus({{ $transactionSelected->payment->id }})">
                            Ubah Status
                        </flux:button>
                    @endif
                </div>
                <flux:accordion variant="reverse">
                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Detail Mobil</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="flex flex-col gap-4 py-2">
                                <div class="flex gap-4">
                                    @php
                                        $attachment = $transactionSelected->carAttachments->first();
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
                                            {{ $transactionSelected->car->brand->name }}
                                        </flux:badge>
                                        <h6 class="text-base md:text-xl font-semibold line-clamp-2">
                                            {{ $transactionSelected->car->name }}
                                        </h6>
                                        <p class="text-xs opacity-50">Model: {{ $transactionSelected->car->model }} |
                                            Transmission : {{ $transactionSelected->car->transmission }} | Seats: Max
                                            {{ $transactionSelected->car->seats, 1 }} Penumpang</p>
                                    </div>
                                </div>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>
                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Detail Waktu</flux:accordion.heading>

                        <flux:accordion.content transition>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 py-2">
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
                                        <flux:heading class="opacity-70 text-xs">Tanggal Awal: </flux:heading>
                                        <h5 class="capitalize font-semibold">
                                            {{ \Carbon\Carbon::parse($transactionSelected->start_date)->translatedFormat('d F Y') }}
                                        </h5>
                                    </div>
                                </flux:card>
                                <flux:card class="p-3 bg-transparent flex flex-row items-center py-2 gap-3">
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
                                        <flux:heading class="opacity-70 text-xs">Tanggal Akhir: </flux:heading>
                                        <h5 class="capitalize font-semibold">
                                            {{ \Carbon\Carbon::parse($transactionSelected->end_date)->translatedFormat('d F Y') }}
                                        </h5>
                                    </div>
                                </flux:card>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>

                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Total Harga</flux:accordion.heading>
                        <flux:accordion.content transition>
                            <div class="w-full flex flex-col gap-5 py-2">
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
                                                    <p class="text-xs line-clamp-2">
                                                        {{ $this->transactionSelected->car->name }}
                                                    </p>
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->transactionSelected->car->price_per_day ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>
                                                <flux:table.cell class="whitespace-nowrap">
                                                    {{ $this->transactionSelected->total_days }}
                                                </flux:table.cell>
                                                <flux:table.cell variant="strong">
                                                    Rp
                                                    {{ number_format($this->transactionSelected->total_price ?? 0, 0, ',', '.') }}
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
                                                    {{ number_format($this->transactionSelected->promo->discount_amount ?? 0, 0, ',', '.') }}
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
                                                    {{ number_format($this->transactionSelected->payment->amount ?? 0, 0, ',', '.') }}
                                                </flux:table.cell>

                                            </flux:table.row>
                                        </flux:table.rows>
                                    </flux:table>
                                </div>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>

                    <flux:accordion.item expanded>
                        <flux:accordion.heading>Pembayaran</flux:accordion.heading>

                        <flux:accordion.content transition>
                            <div class="w-full flex flex-col gap-5 py-2">
                                <div
                                    class="flex flex-col gap-2 border border-accent rounded-lg p-2 md:p-3 bg-accent/10">
                                    <h2 class="text-base md:text-xl lg:text-2xl font-semibold">Rp
                                        {{ number_format($transactionSelected->payment->amount, 0, ',', '.') }}</h2>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                    <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                                        <div
                                            class="p-2 rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-700/50 w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24">
                                                <g fill="none" fill-rule="evenodd">
                                                    <path
                                                        d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                    <path fill="currentColor"
                                                        d="m12.67 2.217l8.5 4.75A1.5 1.5 0 0 1 22 8.31v1.44c0 .69-.56 1.25-1.25 1.25H20v8h1a1 1 0 1 1 0 2H3a1 1 0 1 1 0-2h1v-8h-.75C2.56 11 2 10.44 2 9.75V8.31c0-.522.27-1.002.706-1.274l8.623-4.819a1.5 1.5 0 0 1 1.342 0ZM17 11H7v8h2v-6h2v6h2v-6h2v6h2zm-5-5a1 1 0 1 0 0 2a1 1 0 0 0 0-2" />
                                                </g>
                                            </svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <flux:heading class="opacity-70 text-xs">Bank: </flux:heading>
                                            <h5 class="capitalize font-semibold">{{ config('rekening.bank_name') }}</h5>
                                        </div>
                                    </flux:card>
                                    <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                                        <div
                                            class="p-2 rounded-md text-yellow-700 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-700/50 w-fit">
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
                                            <flux:heading class="opacity-70 text-xs">No Rekening: </flux:heading>
                                            <h5 class="capitalize font-semibold">{{ config('rekening.bank_number') }}</h5>
                                        </div>
                                    </flux:card>
                                    <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                                        <div
                                            class="p-2 rounded-md text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-700/50 w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24">
                                                <path fill="currentColor"
                                                    d="M12 13c2.396 0 4.575.694 6.178 1.671c.8.49 1.484 1.065 1.978 1.69c.486.616.844 1.352.844 2.139c0 .845-.411 1.511-1.003 1.986c-.56.45-1.299.748-2.084.956c-1.578.417-3.684.558-5.913.558s-4.335-.14-5.913-.558c-.785-.208-1.524-.506-2.084-.956C3.41 20.01 3 19.345 3 18.5c0-.787.358-1.523.844-2.139c.494-.625 1.177-1.2 1.978-1.69C7.425 13.694 9.605 13 12 13"
                                                    class="duoicon-primary-layer" />
                                                <path fill="currentColor"
                                                    d="M12 2c3.849 0 6.255 4.167 4.33 7.5A5 5 0 0 1 12 12c-3.849 0-6.255-4.167-4.33-7.5A5 5 0 0 1 12 2"
                                                    class="duoicon-secondary-layer" opacity="0.3" />
                                            </svg>
                                        </div>
                                        <div class="flex flex-col">
                                            <flux:heading class="opacity-70 text-xs">Atas Nama: </flux:heading>
                                            <h5 class="capitalize font-semibold">{{ config('rekening.user_name') }}</h5>
                                        </div>
                                    </flux:card>
                                </div>

                                <div class="">
                                    <div
                                        class="w-full h-100 rounded-lg overflow-hidden border border-dashed border-zinc-300 dark:border-zinc-200/20 p-2 relative">
                                        <label for="image"
                                            class="!absolute top-5 right-5 cursor-pointer p-2 rounded-lg bg-red-500">
                                            {{-- <flux:button icon="pencil" type="button"></flux:button> --}}
                                            <flux:icon name="arrow-up-on-square" class="!stroke-white" />
                                            <input type="file" wire:model="image" id="image" class="hidden">
                                        </label>
                                        @if ($prev_image)
                                            <img src="{{ $prev_image }}" alt="image payment"
                                                class="w-full h-full rounded-lg overflow-hidden object-contain">
                                        @else
                                            <label for="image">
                                                <flux:file-upload.dropzone class="h-full justify-center"
                                                    heading="Silahkan upload bukti pembayaran anda disini"
                                                    text="JPG, PNG, GIF up to 2MB" with-progress inline />
                                            </label>
                                        @endif
                                    </div>
                                    @error('image')
                                        <flux:text class="text-xs text-red-500">{{ $message }}</flux:text>.
                                    @enderror
                                </div>

                                @if (!$transactionSelected->user->isVerified())
                                    <div
                                        class="flex items-start gap-2 rounded-lg border border-red-300 bg-red-50 dark:bg-red-500/10 p-3">
                                        <flux:icon name="exclamation-triangle"
                                            class="w-5 h-5 text-red-600 dark:text-red-400 mt-0.5" />

                                        <p class="text-xs text-red-700 dark:text-red-300 leading-relaxed">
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

                                @if ($transactionSelected->payment->status === 'PENDING')
                                    <flux:button variant="primary" wire:click="save"
                                        :disabled="! $transactionSelected->user->isVerified()">
                                        Selesaikan Pembayaran
                                    </flux:button>
                                @endif
                                <flux:button type="button" href="{{ route('dashboard') }}">
                                    Kembali
                                </flux:button>
                            </div>
                        </flux:accordion.content>
                    </flux:accordion.item>
                </flux:accordion>
            </div>
        </div>
    </div>

    <livewire:dashboard.pages.booking.components.modal-change-status-payment />
</div>

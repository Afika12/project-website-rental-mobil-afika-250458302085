<div class="py-10 md:py-16 lg:py-20">
    <div class="container mx-auto px-4">
        <div class="flex flex-col gap-4 md:gap-5 lg:gap-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-7">
                <div class="swiper-cars !h-full overflow-hidden rounded-2xl ">
                    <div class="swiper-wrapper">
                        @forelse ($this->car->attachments as $attachment)
                            <div class="swiper-slide relative w-full h-full">
                                <img src="{{ asset('storage/' . ltrim($attachment->image, '/')) }}"
                                    alt="ALT Mobil Attachment" class="w-full h-full object-cover" />

                            </div>
                        @empty
                            <div class="swiper-slide flex items-center justify-center w-full h-full bg-accent p-4">
                                <flux:text class="text-sm md:text-base font-medium text-white">
                                    Belum foto tersedia untuk mobil ini.
                                </flux:text>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination & Navigation -->
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-pagination"></div>
                </div>
                <div class="summary flex flex-col gap-2 md:gap-3 lg:gap-4">
                    <h2 class="text-2xl md:text-4xl lg:text-5xl font-semibold">{{ $this->car->name }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-3">
                        <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                            <div
                                class="p-2 rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-700/50 w-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M20.421 4.945a13.5 13.5 0 0 0-6.631-1.113c-.722.15-.975.62-1.146 2.135l-.111.984h-1.2l-.107-.832c-.2-1.581-.361-1.967-.9-2.19a8.7 8.7 0 0 0-4.414.218c-1.967.532-3.392 1.126-3.456 1.442c-.091.448.373.438 1.573-.036a13.1 13.1 0 0 1 4.634-1.041c1.04-.015 1.276.03 1.457.277a4.1 4.1 0 0 1 .321 2.15a3.05 3.05 0 0 1-1.354.17a7 7 0 0 0-1.661.158a3.6 3.6 0 0 0-1.61 1.786c-.337.663-.423.736-.694.59a1.31 1.31 0 0 0-1.3.224c-.3.44-.126.728.433.728c.3 0 .555.042.555.093a4.3 4.3 0 0 1-.534.753c-.94 1.163-.952 1.217-1.022 4.579a35 35 0 0 0 .032 3.533a.92.92 0 0 0 .455.558a4.5 4.5 0 0 0 1.362.1c1.125-.052 1.447-.3 1.447-1.1c0-.454 0-.455.753-.34a90 90 0 0 0 9.105 0l.9-.12l.05.6c.062.744.489 1 1.682 1c.682 0 .912-.071 1.228-.387c.381-.381.389-.442.389-2.96a30 30 0 0 0-.18-3.6a2.68 2.68 0 0 0-.871-1.772a5 5 0 0 1-.692-.842c0-.057.252-.1.559-.1c.614 0 .871-.326.557-.7a1.29 1.29 0 0 0-1.343-.255c-.169.14-.313 0-.69-.66a6.8 6.8 0 0 0-.979-1.312c-.471-.445-.6-.481-2.038-.555l-1.535-.077l.021-.83c.037-1.426.12-1.577.932-1.7a12.1 12.1 0 0 1 4.948.89a7.6 7.6 0 0 0 1.954.525c.365-.225.027-.6-.879-.971m-14.483 8.64c-1.422-.045-1.608-.113-1.608-.59c0-.7.216-.793 1.319-.583a6.4 6.4 0 0 1 1.367.4l.387.21l-.365.296a1.58 1.58 0 0 1-1.1.268m.929 4.368a6 6 0 0 1 .66-.867a2.9 2.9 0 0 1 1.228-.953a21 21 0 0 1 3.54-.118l2.971.05l.9.907a3.6 3.6 0 0 1 .822.99a78 78 0 0 1-10.121-.01m1.268-4.56a39.3 39.3 0 0 1 7.516 0c.246.145 0 .2-1.308.295a3.9 3.9 0 0 0-1.993.415c-.457.359-.4.36-.845-.007c-.274-.228-.747-.323-2.06-.413c-1.428-.098-1.641-.145-1.31-.29m11.216-1.018a.9.9 0 0 1 .2.6c0 .38-.076.448-.595.534c-1.188.2-2.417 0-2.417-.394c-.002-.407 2.439-1.048 2.812-.74m-3.164-4.332a4.6 4.6 0 0 1 1.3 1.627c0 .074-2.5.135-5.548.135S6.39 9.747 6.39 9.677a4.3 4.3 0 0 1 .463-.856c.341-.54.6-.761.99-.853a53.5 53.5 0 0 1 8.344.075" />
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <flux:heading class="opacity-70 text-sm">Model: </flux:heading>
                                <h5 class="capitalize font-semibold">{{ $this->car->model }}</h5>
                            </div>
                        </flux:card>
                        <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                            <div
                                class="p-2 rounded-md text-yellow-700 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-700/50 w-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm1 15h-2v-6h2zm0-8h-2V7h2z" />
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <flux:heading class="opacity-70 text-sm">Tahun: </flux:heading>
                                <h5 class="capitalize font-semibold">{{ $this->car->year }}</h5>
                            </div>
                        </flux:card>
                        <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                            <div
                                class="p-2 rounded-md text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-700/50 w-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm1 15h-2v-6h2zm0-8h-2V7h2z" />
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <flux:heading class="opacity-70 text-sm">Total Seat: </flux:heading>
                                <h5 class="capitalize font-semibold">{{ $this->car->seats }}</h5>
                            </div>
                        </flux:card>
                        <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                            <div
                                class="p-2 rounded-md text-blue-700 dark:text-blue-400 bg-blue-100 dark:bg-blue-700/50 w-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M12.127 2.639c0 .821.662 1.475 1.464 1.644a7.83 7.83 0 0 1 6.201 7.666c0 4.326-3.499 7.833-7.815 7.833a7.77 7.77 0 0 1-3.932-1.062c-.716-.419-1.66-.372-2.207.253l-.794.906c-.549.625-.491 1.586.196 2.053A11.95 11.95 0 0 0 11.977 24C18.617 24 24 18.605 24 11.949C24 5.86 19.495.826 13.644.013c-.829-.116-1.517.571-1.517 1.411zM2.01 15.376c-.8.27-1.236 1.135-.866 1.886q.383.777.871 1.492c.473.693 1.449.752 2.085.202l.921-.797c.636-.551.686-1.502.26-2.224l-.035-.06c-.419-.726-1.277-1.158-2.077-.889zm-.322-1.384c-.807.162-1.6-.369-1.658-1.198q-.06-.857 0-1.714c.058-.829.851-1.36 1.658-1.198l1.168.233c.807.162 1.316.957 1.312 1.788v.068c.004.831-.505 1.626-1.312 1.787z" />
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <flux:heading class="opacity-70 text-sm">Transmisi: </flux:heading>
                                <h5 class="capitalize font-semibold">{{ $this->car->transmission }}</h5>
                            </div>
                        </flux:card>

                    </div>
                    <div class="flex flex-col gap-2 border border-accent rounded-lg p-2 md:p-3 bg-accent/10">
                        <h2 class="text-md md:text-xl lg:text-2xl font-semibold">Rp
                            {{ number_format($this->car->price_per_day, 0, ',', '.') }} / Hari</h2>
                    </div>
                    <flux:accordion variant="reverse" class="border border-neutral-700 rounded-xl p-2">
                        <flux:accordion.item expanded>
                            <flux:accordion.heading class="py-2">Mulai Tentukan Tanggal</flux:accordion.heading>

                            <flux:accordion.content transition class="p-2 w-full">
                                @if ($errorMessageSetBooking)
                                    <div
                                        class="flex items-start gap-3 border border-red-400 dark:border-red-600 rounded-xl p-3 md:p-4 bg-red-50 dark:bg-red-900/20 shadow-sm">
                                        <p class="text-xs md:text-sm text-red-700 dark:text-red-300 leading-relaxed">
                                            {{ $errorMessageSetBooking }}
                                        </p>
                                    </div>
                                @else
                                    <div
                                        class="flex items-start gap-3 border border-sky-400 dark:border-sky-600 rounded-xl p-3 md:p-4 bg-sky-50 dark:bg-sky-900/20 shadow-sm">
                                        <p class="text-xs md:text-sm text-sky-700 dark:text-sky-300 leading-relaxed">
                                            Untuk mengecek ketersediaan tanggal, silakan klik tombol
                                            <span class="font-semibold underline text-sky-900 dark:text-sky-100">
                                                Lihat Availability
                                            </span>.
                                        </p>
                                    </div>
                                @endif
                                <div class="grid md:grid-col-2 gap-3 py-3 w-full">
                                    <flux:date-picker wire:model.live.debounce="startDate"
                                        placeholder="Pilih Tanggal Mulai" class="w-full min-w-50" />
                                    @error('startDate')
                                        <p class="text-red-500">{{ $message }}</p>
                                    @enderror
                                    <flux:date-picker wire:model.live.debounce="endDate"
                                        placeholder="Pilih Tanggal Akhir" class="w-full min-w-50" />
                                    @error('endDate')
                                        <p class="text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            </flux:accordion.content>
                        </flux:accordion.item>
                    </flux:accordion>
                    <div class="grid grid-cols-1 md:grid-cols-2 w-full gap-3">
                        <flux:button variant="outline" wire:click="checkAvailability">Lihat Availability</flux:button>
                        <flux:button variant="primary" wire:click="rentNow"
                            :disabled="$errorBooking || empty($startDate) || empty($endDate)">
                            Sewa Sekarang
                        </flux:button>
                    </div>
                </div>
            </div>

            <div class="detail">
                <flux:tab.group>
                    <flux:tabs>
                        <flux:tab name="description" icon="user">Description</flux:tab>
                        <flux:tab name="review" icon="star">Review</flux:tab>
                    </flux:tabs>

                    <flux:tab.panel name="description">
                        <flux:card>
                            {{-- {!! $this->car->description ?? '' !!} --}}

                            <article id="content-editor"
                                class="prose prose-custom editor-content lg:prose-xl  w-full h-fit py-5">
                                {!! $this->car->description !!}
                            </article>
                        </flux:card>
                    </flux:tab.panel>
                    <flux:tab.panel name="review">
                        <div class="flex flex-col gap-4">

                            @forelse ($this->car->reviews as $review)
                                <div
                                    class="bg-white dark:bg-neutral-800 rounded-xl p-4 shadow-sm border border-neutral-200/60 dark:border-neutral-700 flex gap-4">

                                    {{-- Avatar --}}
                                    <img src="{{ $review->user->avatar ?? '/images/default-avatar.jpg' }}"
                                        alt="avatar"
                                        class="size-8 md:size-10 rounded-full object-cover flex-shrink-0" />

                                    <div class="flex flex-col w-full gap-1">

                                        {{-- User Name & Rating --}}
                                        <div class="flex items-center justify-between">
                                            <h4 class="font-semibold text-sm md:text-base text-dark dark:text-white">
                                                {{ $review->user->name ?? 'Unknown User' }}
                                            </h4>

                                            {{-- Stars Rating --}}
                                            <div class="flex items-center gap-0.5">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <svg class="size-3 md:size-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.178c.969 0 1.371 1.24.588 1.81l-3.385 2.46a1 1 0 00-.364 1.118l1.286 3.967c.3.921-.755 1.688-1.538 1.118l-3.385-2.46a1 1 0 00-1.176 0l-3.386 2.46c-.782.57-1.838-.197-1.538-1.118l1.286-3.967a1 1 0 00-.364-1.118L2.048 9.394c-.783-.57-.38-1.81.588-1.81h4.178a1 1 0 00.95-.69l1.286-3.967z" />
                                                    </svg>
                                                @endfor
                                            </div>
                                        </div>

                                        {{-- Date --}}
                                        <p class="text-xs text-neutral-500 dark:text-neutral-400">
                                            {{ \Carbon\Carbon::parse($review->created_at)->translatedFormat('d F Y • H:i') }}
                                        </p>

                                        {{-- Comment --}}
                                        <p class="text-neutral-700 text-sm dark:text-neutral-300 leading-relaxed">
                                            {{ $review->comment }}
                                        </p>
                                    </div>

                                </div>

                            @empty
                                <flux:card class="text-center py-6">
                                    <h4 class="text-neutral-600 dark:text-neutral-400">
                                        Belum ada review untuk mobil ini.
                                    </h4>
                                </flux:card>
                            @endforelse

                        </div>
                    </flux:tab.panel>

                </flux:tab.group>
            </div>
        </div>
    </div>
    <livewire:general.components.cta />
    <livewire:general.pages.car-detail.components.modal-check-availability />
</div>

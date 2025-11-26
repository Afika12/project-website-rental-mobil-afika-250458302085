 <div class="">
     <div class="flex flex-col gap-4">
         <div class="h-fit w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
             @if ($userRole == 'admin')
                 <flux:card class="overflow-hidden flex items-center gap-3 h-fit col-span-2 md:col-span-1">
                     <div
                         class="p-2 rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-700/50 w-fit h-fit">
                         <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                             <path fill="currentColor"
                                 d="M16 17v2H2v-2s0-4 7-4s7 4 7 4m-3.5-9.5A3.5 3.5 0 1 0 9 11a3.5 3.5 0 0 0 3.5-3.5m3.44 5.5A5.32 5.32 0 0 1 18 17v2h4v-2s0-3.63-6.06-4M15 4a3.4 3.4 0 0 0-1.93.59a5 5 0 0 1 0 5.82A3.4 3.4 0 0 0 15 11a3.5 3.5 0 0 0 0-7" />
                         </svg>
                     </div>
                     <div class="flex flex-col">
                         <flux:text>Total User</flux:text>
                         <flux:heading size="xl" class="tabular-nums">{{ $this->userCount() }}</flux:heading>
                     </div>
                 </flux:card>
             @endif
             <flux:card class="overflow-hidden flex items-center gap-3 h-fit col-span-2 md:col-span-1">
                 <div class="p-2 rounded-md text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-700/50 w-fit h-fit">
                     <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                         <path fill="currentColor"
                             d="M10 20h4c3.771 0 5.657 0 6.828-1.172S22 15.771 22 12c0-.442-.002-1.608-.004-2H2c-.002.392 0 1.558 0 2c0 3.771 0 5.657 1.171 6.828S6.23 20 10 20"
                             opacity="0.5" />
                         <path fill="currentColor"
                             d="M9.995 4h4.01c3.781 0 5.672 0 6.846 1.116c.846.803 1.083 1.96 1.149 3.884v1H2V9c.066-1.925.303-3.08 1.149-3.884C4.323 4 6.214 4 9.995 4M12.5 15.25a.75.75 0 0 0 0 1.5H14a.75.75 0 0 0 0-1.5zm-6.5 0a.75.75 0 0 0 0 1.5h4a.75.75 0 0 0 0-1.5z" />
                     </svg>
                 </div>
                 <div class="flex flex-col">
                     <flux:text>Total Booking {{ auth()->user()->isAdmin() ? 'Bulan Ini' : 'Anda' }} </flux:text>
                     <flux:heading size="xl" class="tabular-nums">{{ $this->bookingTodayCount() }}</flux:heading>
                 </div>
             </flux:card>
             <flux:card class="overflow-hidden flex items-center gap-3 h-fit col-span-2 md:col-span-1">
                 <div class="p-2 rounded-md text-sky-700 dark:text-sky-400 bg-sky-100 dark:bg-sky-700/50 w-fit h-fit">
                     <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24">
                         <path fill="currentColor"
                             d="M18.483 16.767A8.5 8.5 0 0 1 8.118 7.081a1 1 0 0 1-.113.097c-.28.213-.63.292-1.33.45l-.635.144c-2.46.557-3.69.835-3.983 1.776c-.292.94.546 1.921 2.223 3.882l.434.507c.476.557.715.836.822 1.18c.107.345.071.717-.001 1.46l-.066.677c-.253 2.617-.38 3.925.386 4.506s1.918.052 4.22-1.009l.597-.274c.654-.302.981-.452 1.328-.452s.674.15 1.329.452l.595.274c2.303 1.06 3.455 1.59 4.22 1.01c.767-.582.64-1.89.387-4.507z" />
                         <path fill="currentColor"
                             d="m9.153 5.408l-.328.588c-.36.646-.54.969-.82 1.182q.06-.045.113-.097a8.5 8.5 0 0 0 10.366 9.686l-.02-.19c-.071-.743-.107-1.115 0-1.46c.107-.344.345-.623.822-1.18l.434-.507c1.677-1.96 2.515-2.941 2.222-3.882c-.292-.941-1.522-1.22-3.982-1.776l-.636-.144c-.699-.158-1.049-.237-1.33-.45c-.28-.213-.46-.536-.82-1.182l-.327-.588C13.58 3.136 12.947 2 12 2s-1.58 1.136-2.847 3.408"
                             opacity="0.5" />
                     </svg>
                 </div>
                 <div class="flex flex-col">
                     <flux:text>Total Reviews {{ auth()->user()->isAdmin() ? 'Pengguna' : 'Anda' }} </flux:text>
                     <flux:heading size="xl" class="tabular-nums">{{ $this->reviewsCount() }}</flux:heading>
                 </div>
             </flux:card>
             @if (auth()->user()->isAdmin())
                 <flux:card class="overflow-hidden flex items-center gap-3 h-fit col-span-2 md:col-span-1">
                     <div
                         class="p-2 rounded-md text-yellow-700 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-700/50 w-fit h-fit">
                         <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 16 16">
                             <path fill="currentColor" fill-rule="evenodd"
                                 d="M9.744 2.072L7.818.917L5.892 2.072l-2.237.198l-.88 2.066l-1.693 1.475L1.585 8l-.503 2.189l1.693 1.475l.88 2.066l2.237.198l1.926 1.155l1.926-1.155l2.237-.198l.88-2.066l1.694-1.475L14.05 8l.504-2.189l-1.694-1.475l-.88-2.066zM5.5 6.5a.5.5 0 1 1 1 0a.5.5 0 0 1-1 0M6 5a1.5 1.5 0 1 0 0 3a1.5 1.5 0 0 0 0-3m-.146 5.854l5-5l-.708-.708l-5 5zM9.5 10a.5.5 0 1 1 1 0a.5.5 0 0 1-1 0m.5-1.5a1.5 1.5 0 1 0 0 3a1.5 1.5 0 0 0 0-3"
                                 clip-rule="evenodd" />
                         </svg>
                     </div>
                     <div class="flex flex-col">
                         <flux:text>Total Promo Aktif</flux:text>
                         <flux:heading size="xl" class="tabular-nums">{{ $this->promoActiveCount() }}
                         </flux:heading>
                     </div>
                 </flux:card>
             @endif
             <flux:card class="overflow-hidden flex items-center gap-3 h-fit col-span-2 md:col-span-1">
                 <div
                     class="p-2 rounded-md text-yellow-700 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-700/50 w-fit h-fit">
                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                         <g fill="none" fill-rule="evenodd">
                             <path
                                 d="m12.594 23.258l-.012.002l-.071.035l-.02.004l-.014-.004l-.071-.036q-.016-.004-.024.006l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.016-.018m.264-.113l-.014.002l-.184.093l-.01.01l-.003.011l.018.43l.005.012l.008.008l.201.092q.019.005.029-.008l.004-.014l-.034-.614q-.005-.019-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.003-.011l.018-.43l-.003-.012l-.01-.01z" />
                             <path fill="currentColor"
                                 d="M11.463 2.891a1.5 1.5 0 0 1-1.131 1.795q-.277.063-.546.146A1.5 1.5 0 1 1 8.9 1.965q.378-.117.767-.205a1.5 1.5 0 0 1 1.795 1.131m1.074 0a1.5 1.5 0 0 1 1.795-1.13C19.008 2.82 22.5 7 22.5 12c0 5.799-4.701 10.5-10.5 10.5c-4.999 0-9.179-3.492-10.24-8.168a1.5 1.5 0 0 1 2.926-.664a7.5 7.5 0 1 0 8.982-8.982a1.5 1.5 0 0 1-1.13-1.795M6.98 4.381A1.5 1.5 0 0 1 6.9 6.5a8 8 0 0 0-.4.4a1.5 1.5 0 1 1-2.2-2.04q.27-.29.56-.56a1.5 1.5 0 0 1 2.12.08M12 5.5A1.5 1.5 0 0 1 13.5 7v4.379l2.56 2.56a1.5 1.5 0 1 1-2.12 2.122l-3-3A1.5 1.5 0 0 1 10.5 12V7A1.5 1.5 0 0 1 12 5.5M3.84 7.91a1.5 1.5 0 0 1 .992 1.876a8 8 0 0 0-.146.546a1.5 1.5 0 0 1-2.926-.664q.088-.39.205-.767a1.5 1.5 0 0 1 1.876-.991" />
                         </g>
                     </svg>
                 </div>
                 <div class="flex flex-col">
                     <flux:text>Total Menunggu Pembayaran</flux:text>
                     <flux:heading size="xl" class="tabular-nums">{{ $this->pendingBookingCount() }}
                     </flux:heading>
                 </div>
             </flux:card>
             @if (!auth()->user()->isAdmin())
                 <flux:card
                     class="overflow-hidden col-span-2 md:col-span-1 h-fit flex justify-between gap-4 {{ $isVerifiedProfile ? 'bg-sky-200 dark:bg-sky-500/5' : 'bg-red-100 dark:bg-red-500/5' }}">
                     <div class="flex flex-col gap-3">
                         <div class="flex flex-col h-full gap-2">
                             <h5 class="text-sm md:text-base font-semibold">Akun Anda
                                 {{ $isVerifiedProfile ? 'sudah terverfikasi' : 'belum terverfikasi' }} </h5>
                             <p class="text-xs md:text-sm">
                                 {{ $isVerifiedProfile ? 'Ingin perbarui data?' : 'Yuk, Lengkapi datanya' }} <a
                                     href="{{ route('dashboard.user.document') }}" class="text-accent">klik disini</a>
                             </p>
                         </div>
                     </div>
                     <div class="w-fit {{ $isVerifiedProfile ? 'text-sky-400' : 'text-red-400' }}">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="size-12"
                             viewBox="0 0 24 24">
                             <path fill="currentColor"
                                 d="M9.592 3.2a6 6 0 0 1-.495.399c-.298.2-.633.338-.985.408c-.153.03-.313.043-.632.068c-.801.064-1.202.096-1.536.214a2.71 2.71 0 0 0-1.655 1.655c-.118.334-.15.735-.214 1.536a6 6 0 0 1-.068.632c-.07.352-.208.687-.408.985c-.087.13-.191.252-.399.495c-.521.612-.782.918-.935 1.238c-.353.74-.353 1.6 0 2.34c.153.32.414.626.935 1.238c.208.243.312.365.399.495c.2.298.338.633.408.985c.03.153.043.313.068.632c.064.801.096 1.202.214 1.536a2.71 2.71 0 0 0 1.655 1.655c.334.118.735.15 1.536.214c.319.025.479.038.632.068c.352.07.687.209.985.408c.13.087.252.191.495.399c.612.521.918.782 1.238.935c.74.353 1.6.353 2.34 0c.32-.153.626-.414 1.238-.935c.243-.208.365-.312.495-.399c.298-.2.633-.338.985-.408c.153-.03.313-.043.632-.068c.801-.064 1.202-.096 1.536-.214a2.71 2.71 0 0 0 1.655-1.655c.118-.334.15-.735.214-1.536c.025-.319.038-.479.068-.632c.07-.352.209-.687.408-.985c.087-.13.191-.252.399-.495c.521-.612.782-.918.935-1.238c.353-.74.353-1.6 0-2.34c-.153-.32-.414-.626-.935-1.238a6 6 0 0 1-.399-.495a2.7 2.7 0 0 1-.408-.985a6 6 0 0 1-.068-.632c-.064-.801-.096-1.202-.214-1.536a2.71 2.71 0 0 0-1.655-1.655c-.334-.118-.735-.15-1.536-.214a6 6 0 0 1-.632-.068a2.7 2.7 0 0 1-.985-.408a6 6 0 0 1-.495-.399c-.612-.521-.918-.782-1.238-.935a2.71 2.71 0 0 0-2.34 0c-.32.153-.626.414-1.238.935"
                                 opacity="0.5" />
                             <path fill="currentColor"
                                 d="M16.374 9.863a.814.814 0 0 0-1.151-1.151l-4.85 4.85l-1.595-1.595a.814.814 0 0 0-1.151 1.151l2.17 2.17a.814.814 0 0 0 1.15 0z" />
                         </svg>
                     </div>
                 </flux:card>
             @endif
         </div>
         <div class="h-fit w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

             @if (auth()->user()->isAdmin())
                 <flux:card class="flex flex-col gap-2 h-fit col-span-2 md:col-span-1 ">
                     <div class="flex flex-col h-full">
                         <h5 class="text-sm font-semibold">Statistik Penyewa</h5>
                         <p class="text-xs opacity-50">Data yang didapat dalam 1 bulan</p>
                     </div>
                     <flux:chart wire:model="bookers" class="aspect-4/3">
                         <flux:chart.svg>
                             <flux:chart.line field="bookers" class="text-sky-500 dark:text-sky-400" />

                             <flux:chart.axis axis="x" field="date">
                                 <flux:chart.axis.line />
                                 <flux:chart.axis.tick />
                             </flux:chart.axis>

                             <flux:chart.axis axis="y">
                                 <flux:chart.axis.grid />
                                 <flux:chart.axis.tick />
                             </flux:chart.axis>

                             <flux:chart.cursor />
                         </flux:chart.svg>

                         <flux:chart.tooltip>
                             <flux:chart.tooltip.heading field="date"
                                 :format="['year' => 'numeric', 'month' => 'numeric', 'day' => 'numeric']" />
                             <flux:chart.tooltip.value field="bookers" label="bookers" />
                         </flux:chart.tooltip>
                     </flux:chart>
                 </flux:card>
             @endif

             <flux:card class="flex flex-col col-span-2 gap-2 ">
                 <div class="flex flex-col h-fit">
                     <h5 class="text-sm font-semibold">Data Booking Terbaru {{ $userRole !== 'admin' ? 'Anda' : '' }}
                     </h5>
                     <p class="text-xs opacity-50">Beberapa data ini mungkin belum lengkap</p>
                 </div>
                 <flux:table container:class="min-h-70 max-h-100 h-full">
                     <flux:table.columns ssticky class="sticky top-0 bg-neutral-50 dark:bg-neutral-700!">
                         @if ($userRole === 'admin')
                             <flux:table.column>Penyewa</flux:table.column>
                         @endif
                         <flux:table.column>Waktu Booking</flux:table.column>
                         <flux:table.column>Status</flux:table.column>
                         <flux:table.column>Amount</flux:table.column>
                         <flux:table.column>Aksi</flux:table.column>
                     </flux:table.columns>
                     <flux:table.rows>
                         @foreach ($this->latestBookings() as $order)
                             <flux:table.row :key="$order->id" x-data="{
                                 status: '{{ $order->payment->status ?? '' }}',
                                 colorClass() {
                                     switch (this.status) {
                                         case 'SUCCESS':
                                             return 'bg-green-100 text-green-700 border-green-200';
                                         case 'REJECTED':
                                             return 'bg-red-100 text-red-700 border-red-200';
                                         case 'WAITING_REVIEW':
                                             return 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                         case 'PENDING':
                                             return 'bg-gray-100 text-gray-700 border-gray-200';
                                         default:
                                             return 'bg-gray-100 text-gray-600 border-gray-300';
                                     }
                                 }
                             }">
                                 @if ($userRole === 'admin')
                                     <flux:table.cell class="flex items-center gap-3">
                                         <flux:avatar size="xs"
                                             src="{{ $order->user->photo ? asset('storage/' . ltrim($order->user->photo, '/')) : asset('images/default-avatar.jpg') }}" />
                                         {{ $order->user->name }}
                                     </flux:table.cell>
                                 @endif

                                 <flux:table.cell class="whitespace-nowrap">
                                     {{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d F Y') }}
                                 </flux:table.cell>

                                 <flux:table.cell>
                                     <span
                                         class="flex items-center gap-1 px-2 py-1 rounded-md border text-xs font-medium w-fit"
                                         x-bind:class="colorClass()">

                                         <flux:icon name="check-badge" variant="mini" class="w-4 h-4"
                                             x-show="status === 'SUCCESS'" />

                                         <flux:icon name="x-circle" variant="mini" class="w-4 h-4"
                                             x-show="status === 'REJECTED'" />

                                         <flux:icon name="pencil" variant="mini" class="w-4 h-4"
                                             x-show="status === 'WAITING_REVIEW'" />

                                         <flux:icon name="clock" variant="mini" class="w-4 h-4"
                                             x-show="status === 'PENDING'" />

                                         <span x-text="status.replace('_', ' ').toLowerCase()"
                                             class="capitalize"></span>
                                     </span>
                                 </flux:table.cell>

                                 <flux:table.cell variant="strong">
                                     Rp {{ number_format($order->payment->amount ?? 0, 0, ',', '.') }}
                                 </flux:table.cell>

                                 <flux:table.cell>
                                     <flux:dropdown>
                                         <flux:button variant="ghost" size="sm"
                                             icon:trailing="ellipsis-vertical">
                                         </flux:button>
                                         <flux:menu>
                                             <flux:menu.item icon="eye" wire:navigate
                                                 href="{{ isset($order->payment->transaction_id) ? route('dashboard.payment.detail', $order->payment->transaction_id) : '#' }}">
                                                 Detail
                                             </flux:menu.item>
                                             @if ($order->payment->status === 'FINISHED' && $order->review === null)
                                                 <flux:menu.item icon="pencil"
                                                     wire:click="createReview({{ $order->id }})">
                                                     Berikan Review
                                                 </flux:menu.item>
                                             @endif
                                         </flux:menu>
                                     </flux:dropdown>
                                 </flux:table.cell>
                             </flux:table.row>
                         @endforeach
                     </flux:table.rows>
                 </flux:table>
             </flux:card>
         </div>
     </div>

     <livewire:dashboard.review.components.modal-create-review />
 </div>

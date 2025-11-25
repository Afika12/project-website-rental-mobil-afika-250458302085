 <div class="">
     <div class="flex flex-col">
         <div class="h-fit w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            @if($userRole == 'admin')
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
                     <flux:text>Total Booking</flux:text>
                     <flux:heading size="xl" class="tabular-nums">{{ $this->bookingTodayCount() }}</flux:heading>
                 </div>
             </flux:card>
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
                     <flux:heading size="xl" class="tabular-nums">{{ $this->promoCount() }}</flux:heading>
                 </div>
             </flux:card>
             @if ($userRole !== 'admin')
                 <flux:card
                     class="overflow-hidden col-span-2 md:col-span-1 h-fit flex justify-between gap-4 {{ $isVerifiedProfile ? 'bg-sky-200 dark:bg-sky-500/5' : 'bg-red-100 dark:bg-red-500/5' }}">
                     <div class="flex flex-col gap-3">
                         <div class="flex flex-col h-full gap-2">
                             <h5 class="text-sm md:text-base font-semibold">Akun Anda
                                 {{ $isVerifiedProfile ? 'sudah terverfikasi' : 'belum terverfikasi' }} </h5>
                             <p class="text-xs md:text-sm">Yuk, Lengkapi datanya <a href=""
                                     class="text-accent">disini</a></p>
                         </div>
                     </div>
                     <div class="w-fit {{ $isVerifiedProfile ? 'text-sky-400' : 'text-red-400' }}">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" class="size-16"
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

             @if ($userRole === 'admin')
                 <flux:card class="flex flex-col gap-2 h-fit col-span-2 md:col-span-1 ">
                     <div class="flex flex-col h-full">
                         <h5 class="text-sm font-semibold">Statistik Penyewa</h5>
                         <p class="text-xs opacity-50">Data yang didapat dalam 1 bulan</p>
                     </div>
                     <flux:chart wire:model="data" class="aspect-3/1">
                         <flux:chart.svg>
                             <flux:chart.line field="visitors" class="text-pink-500 dark:text-pink-400" />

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
                             <flux:chart.tooltip.value field="visitors" label="Visitors" />
                         </flux:chart.tooltip>
                     </flux:chart>
                 </flux:card>
             @endif


             <flux:card class="flex flex-col col-span-2 gap-2 ">
                 <div class="flex flex-col h-full">
                     <h5 class="text-sm font-semibold">Data Booking Terbaru {{ $userRole !== 'admin' ? 'Anda' : '' }}
                     </h5>
                     <p class="text-xs opacity-50">Beberapa data ini mungkin belum lengkap</p>
                 </div>
                 <flux:table container:class="max-h-70">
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
                                 status: '{{ $order->payment->status }}',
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
                                     Rp {{ number_format($order->payment->amount, 0, ',', '.') }}
                                 </flux:table.cell>

                                 <flux:table.cell>
                                     <flux:dropdown>
                                         <flux:button variant="ghost" size="sm" icon:trailing="ellipsis-vertical">
                                         </flux:button>
                                         <flux:menu>
                                             <flux:menu.item icon="eye"
                                                 href="{{ isset($order->payment->transaction_id) ? route('dashboard.payment.detail', $order->payment->transaction_id) : '#' }}" >
                                                 Bayar
                                             </flux:menu.item>
                                             <flux:menu.item variant="danger" icon="trash"
                                                 {{-- wire:click="confirmDelete({{ $order->payment->transaction_id }})" --}}
                                                 >
                                                 Hapus
                                             </flux:menu.item>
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
 </div>

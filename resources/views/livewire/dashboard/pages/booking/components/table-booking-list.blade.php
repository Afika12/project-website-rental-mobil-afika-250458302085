 <div class="relative rounded-lg overflow-hidden flex flex-col gap-4">
     <div class="flex flex-col md:flex-row justify-between gap-4">
         <flux:input wire:model.live.debounce="search" type="text" placeholder="Cari Nama, Mobil, Payment Sta...."
             icon="magnifying-glass"
             class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
         <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
             wire:click="createBooking">
             Tambah Booking
         </flux:button>
     </div>

     <div
         class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-900/50">
         <flux:table variant="segmented" :paginate="$this->bookings"
             container:class="min-w-full text-sm text-left rounded-lg! overflow-hidden py-2 px-5!">
             <flux:table.columns>
                 <flux:table.column sortable :sorted="$sortBy === 'user.name'" :direction="$sortDirection"
                     wire:click="sort('user.name')">Nama Pengguna</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'car.name'" :direction="$sortDirection"
                     wire:click="sort('car.name')">Mobil</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'payment.status'" :direction="$sortDirection"
                     wire:click="sort('payment.status')">Status</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'start_date'" :direction="$sortDirection"
                     wire:click="sort('start_date')">Mulai Sewa</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'end_date'" :direction="$sortDirection"
                     wire:click="sort('end_date')">Akhir Sewa</flux:table.column>
                 <flux:table.column class="w-5">Aksi</flux:table.column>
             </flux:table.columns>

             <flux:table.rows>
                 @forelse ($this->bookings as $booking)
                     <flux:table.row :key="$booking->id">
                         <flux:table.cell class="whitespace-nowrap capitalize">{{ $booking->user->name }}
                         </flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">{{ $booking->car->name }}
                         </flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">
                             @php
                                 $status = $booking->payment->status;

                                 $color = match ($status) {
                                     'PENDING' => 'yellow',
                                     'WAITING_REVIEW' => 'red',
                                     'ACCEPTED' => 'green',
                                     'FINISHED' => 'blue',
                                     default => 'purple',
                                 };
                             @endphp

                             <flux:badge size="sm" :color="$color" inset="top bottom">
                                 {{ $status }}
                             </flux:badge>

                         </flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">
                             {{ \Carbon\Carbon::parse($booking->start_date)->translatedFormat('d F Y') }}
                         </flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">
                             {{ \Carbon\Carbon::parse($booking->end_date)->translatedFormat('d F Y') }}
                         </flux:table.cell>

                         <flux:table.cell>
                             <flux:dropdown>
                                 <flux:button variant="ghost" size="sm" icon:trailing="ellipsis-vertical">
                                 </flux:button>
                                 <flux:menu>
                                     <flux:menu.item icon="eye"
                                         href="{{ route('dashboard.payment.detail', $booking->payment->transaction_id ?? '#') }}">
                                         Detail
                                     </flux:menu.item>
                                     @if ($booking->payment->status === 'FINISHED' && $booking->review === null)
                                         <flux:menu.item icon="pencil" wire:click="createReview({{ $booking->id }})">
                                             Berikan Review
                                         </flux:menu.item>
                                     @endif
                                     @if ($isAdmin)
                                         <flux:menu.item icon="pencil" wire:click="changeStatus({{ $booking->id }})">
                                             Ubah Status Cepat
                                         </flux:menu.item>
                                         <flux:menu.item variant="danger" icon="trash"
                                             wire:click="confirmDelete({{ $booking->id }})">Hapus</flux:menu.item>
                                     @endif
                                 </flux:menu>
                             </flux:dropdown>
                         </flux:table.cell>
                     </flux:table.row>
                 @empty
                     <flux:table.row>
                         <flux:table.cell colspan="4">
                             <flux:text class="text-center w-full py-6">Tidak ada data booking tersedia.
                             </flux:text>
                         </flux:table.cell>
                     </flux:table.row>
                 @endforelse
             </flux:table.rows>
         </flux:table>
     </div>

     <livewire:dashboard.review.components.modal-create-review />
 </div>

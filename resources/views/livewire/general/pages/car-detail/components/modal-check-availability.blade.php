<flux:modal name="modal-check-availability" class="md:max-w-6xl">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Cek Ketersediaan Mobil</flux:heading>
            <flux:text class="mt-2">Detail Informasi Mobil</flux:text>
        </div>
        <div class="flex flex-col gap-2 border border-accent rounded-lg p-2 md:p-3 bg-accent/10">
            <p class="text-xs md:text-sm text-accent">Tanggal yang berwarna hijau merupakan tanggal yang sudah terbooking
            </p>
        </div>
        @if ($bookedList)
            <flux:calendar multiple value="{{ $bookedList }}" static />
        @else
            <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                <div class="p-2 rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-700/50 w-fit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 14 14">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M5.5 0a1 1 0 0 0-1 1v.5a1 1 0 0 0 1 1h3a1 1 0 0 0 1-1V1a1 1 0 0 0-1-1zM2.75 1h.5v.5A2.25 2.25 0 0 0 5.5 3.75h3a2.25 2.25 0 0 0 2.25-2.25V1h.5a1.5 1.5 0 0 1 1.5 1.5v10a1.5 1.5 0 0 1-1.5 1.5h-8.5a1.5 1.5 0 0 1-1.5-1.5v-10A1.5 1.5 0 0 1 2.75 1"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h5 class="capitalize font-semibold">Jadwal Booking Masih Kosong Sepenuhnya!</h5>
                    <p class="text-xs md:text-sm opacity-50">Anda beruntung, Segera lakukan pemesanan sekarang</p>
                </div>
            </flux:card>
            <flux:calendar disabled />
        @endif
        <div class="flex">
            <flux:spacer />
            <flux:modal.close>
                <flux:button variant="ghost">Tutup</flux:button>
            </flux:modal.close>
        </div>
    </div>
</flux:modal>

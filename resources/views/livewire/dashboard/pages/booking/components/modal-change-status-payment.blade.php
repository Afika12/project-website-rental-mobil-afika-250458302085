<flux:modal name="modal-change-status-payment" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Aksi Cepat </flux:heading>
            <flux:text class="mt-2">Silahkan Pastikan Kembali Bahwa Bukti Pembayaran Sudah Sesuai</flux:text>
        </div>
        <flux:select variant="listbox" wire:model.live="status" placeholder="Pilih Status...">
            <flux:select.option value="PENDING">
                <div class="flex items-center gap-2">
                    <div
                        class="p-1 bg-yellow-100 text-yellow-700 dark:bg-yellow-200/20 dark:text-yellow-400 border-none rounded-lg">
                        <flux:icon.clock variant="mini" class=" text-yellow-500" />
                    </div>
                    Pending
                </div>
            </flux:select.option>

            <flux:select.option value="WAITING_REVIEW">
                <div class="flex items-center gap-2 ">
                    <div class="p-1 bg-red-100 text-red-700 dark:bg-red-200/20 dark:text-red-400 border-none rounded-lg">
                        <flux:icon.pencil variant="mini" class="text-red-500" />
                    </div>
                    Waiting Review
                </div>
            </flux:select.option>

            <flux:select.option value="ACCEPTED">
                <div class="flex items-center gap-2 ">
                    <div
                        class="p-1 bg-green-100 text-green-700 dark:bg-green-200/20 dark:text-green-400 border-none rounded-lg">
                        <flux:icon.check-badge variant="mini" class="text-green-500" />
                    </div>
                    Accepted
                </div>
            </flux:select.option>

            <flux:select.option value="FINISHED">
                <div class="flex items-center gap-2 ">
                    <div
                        class="p-1 bg-blue-100 text-blue-700 dark:bg-blue-200/20 dark:text-blue-400 border-none rounded-lg">
                        <flux:icon.check-badge variant="mini" class="text-blue-500" />
                    </div>
                    Finished
                </div>
            </flux:select.option>

            <flux:select.option value="REJECTED">
                <div class="flex items-center gap-2">
                    <div
                        class="p-1 bg-purple-100 text-purple-700 dark:bg-purple-200/20 dark:text-purple-400 border-none rounded-lg">
                        <flux:icon.x-circle variant="mini" class=" text-purple-500" />
                    </div>
                    Reject
                </div>
            </flux:select.option>
        </flux:select>
        @error('status')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" wire:click="changeStatusPayment" variant="primary">Konfirmasi</flux:button>
        </div>
    </div>
</flux:modal>

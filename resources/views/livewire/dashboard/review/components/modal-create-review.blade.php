<flux:modal name="modal-create-review" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Aksi Cepat </flux:heading>
            <flux:text class="mt-2">Silahkan Pastikan Kembali Bahwa Bukti Pembayaran Sudah Sesuai</flux:text>
        </div>
        <flux:input label="Rating" wire:model.live.debounce="rating" type="number" placeholder="Pilih 1 - 5" wire:keydown.enter="createReview" />
        <flux:textarea wire:model.live.debounce="comment" placeholder="Masukkan Komentar"></flux:textarea>
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" wire:click="createReview" variant="primary">Tambahkan Review</flux:button>
        </div>
    </div>
</flux:modal>

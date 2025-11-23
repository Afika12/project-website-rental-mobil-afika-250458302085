<flux:modal name="confirm-delete" class="w-10/12 md:w-md">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Hapus <span class="capitalize">{{ $nameItem }}</span> Ini?</flux:heading>

            <flux:text class="mt-2">
                <p>Tolong Konfirmasi Kembali Bahwa anda benar benar ingin menghapus <span class="capitalize">{{ $nameItem }}</span> ini</p>
            </flux:text>
        </div>
        <div class="flex gap-2">
            <flux:spacer />

            <flux:modal.close>
                <flux:button variant="ghost">Batal</flux:button>
            </flux:modal.close>

            <flux:button type="submit" variant="danger" wire:click="delete">Konfirmasi</flux:button>
        </div>
    </div>
</flux:modal>

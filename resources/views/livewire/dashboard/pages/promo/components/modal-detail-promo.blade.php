<flux:modal name="modal-detail-promo" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Detail Promo</flux:heading>
            <flux:text class="mt-2">Berikut Detail Informasi Promo</flux:text>
        </div>
        <flux:input label="Kode Promo" wire:model.live.debounce="code" placeholder="Kode Promo" />
        <flux:input label="Persentase Discount" wire:model.live.debounce="discountPercent" type="number" placeholder="Persentase Discount" icon:trailing="percent-badge" />
        <flux:date-picker label="Tanggal Mulai" wire:model.live.debounce="startDate" placeholder="Tanggal Mulai" />
        <flux:date-picker label="Tanggal Berakhir" wire:model.live.debounce="endDate" placeholder="Tanggal Berakhir" />
        <flux:input label="Limit Pemakaian" type="number" wire:model.live.debounce="usageLimit" placeholder="Masukkan Limit Pemakaian" />
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" wire:click="updatePromo" variant="primary">Update</flux:button>
        </div>
    </div>
</flux:modal>   

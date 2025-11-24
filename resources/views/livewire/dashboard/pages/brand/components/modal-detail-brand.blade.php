<flux:modal name="modal-detail-brand" class="md:w-lg">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Detail Brand</flux:heading>
            <flux:text class="mt-2">Detail Inforamasi Brand</flux:text>
        </div>
        <flux:input label="Name" wire:model.live.debounce="name" placeholder="Brand Name" wire:keydown.enter="updateBrand" />
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" wire:click="updateBrand" variant="primary">Update</flux:button>
        </div>
    </div>
</flux:modal>

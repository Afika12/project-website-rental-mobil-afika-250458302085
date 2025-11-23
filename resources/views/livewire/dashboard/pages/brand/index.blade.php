<div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
    <div class="flex justify-between items-center">
        <div class="flex flex-col gap-1 ">
            <flux:heading size="xl" >{{ __('Brand') }}</flux:heading>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item href="#" separator="slash">Blog</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Post</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
        <flux:button size="sm" variant="primary" icon="plus" wire:click="createBrand">Tambah Brand</flux:button>
    </div>

    <livewire:dashboard.pages.brand.components.table-brand-list />
    <livewire:dashboard.pages.brand.components.modal-create-brand />
    <livewire:dashboard.pages.brand.components.modal-detail-brand />
    <livewire:components.modal.confirm-delete />
</div>

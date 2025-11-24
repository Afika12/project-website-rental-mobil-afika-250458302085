<div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
    <div class="flex justify-between items-center">
        <div class="flex flex-col gap-1 ">
            <flux:heading size="xl" >{{ __('Promo') }}</flux:heading>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Promo</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <livewire:dashboard.pages.promo.components.table-promo-list />
    <livewire:dashboard.pages.promo.components.modal-create-promo />
    <livewire:dashboard.pages.promo.components.modal-detail-promo />
    <livewire:components.modal.confirm-delete nameItem="promo" />
</div>

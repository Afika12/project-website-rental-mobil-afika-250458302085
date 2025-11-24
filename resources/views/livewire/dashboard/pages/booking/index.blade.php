<div class="flex flex-col gap-3 md:gap-4 lg:gap-5">
    <div class="flex justify-between items-center">
        <div class="flex flex-col gap-1 ">
            <flux:heading size="xl" >{{ __('Booking') }}</flux:heading>
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="#" separator="slash">Home</flux:breadcrumbs.item>
                <flux:breadcrumbs.item href="#" separator="slash">Management</flux:breadcrumbs.item>
                <flux:breadcrumbs.item separator="slash">Booking</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <livewire:dashboard.pages.booking.components.table-booking-list />
    <livewire:dashboard.pages.booking.components.modal-change-status-payment />
    <livewire:components.modal.confirm-delete nameItem="booking" />
</div>

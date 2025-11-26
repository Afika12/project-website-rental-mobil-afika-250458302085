 <div class="relative rounded-lg overflow-hidden flex flex-col gap-4">
     <div class="flex flex-col md:flex-row justify-between gap-4">
         <flux:input wire:model.live.debounce="search" type="text" placeholder="Cari Kode Promo...." icon="magnifying-glass"
             class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
         <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
             wire:click="createPromo">
             Tambah Promo
         </flux:button>
     </div>

     <div
         class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-900/50">
         <flux:table variant="segmented" :paginate="$this->promos"
             container:class="min-w-full text-sm text-left rounded-lg! overflow-hidden py-2 px-5!">
             <flux:table.columns>
                 <flux:table.column sortable :sorted="$sortBy === 'code'" :direction="$sortDirection"
                     wire:click="sort('code')">Kode Promo</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'discount_percent'" :direction="$sortDirection"
                     wire:click="sort('discount_percent')">Persen Diskon</flux:table.column>
                 <flux:table.column sortable :sorted="$sortBy === 'usage_limit'" :direction="$sortDirection"
                     wire:click="sort('usage_limit')">Persen Diskon</flux:table.column>
                 <flux:table.column class="w-5">Aksi</flux:table.column>
             </flux:table.columns>

             <flux:table.rows>
                 @forelse ($this->promos as $promo)
                     <flux:table.row :key="$promo->id">
                         <flux:table.cell class="whitespace-nowrap capitalize">{{ $promo->code }}</flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">{{ $promo->discount_percent }}%
                         </flux:table.cell>
                         <flux:table.cell class="whitespace-nowrap capitalize">
                             Rp. {{ number_format($promo->usage_limit, 0, ',', '.') }}
                         </flux:table.cell>

                         <flux:table.cell>
                             <flux:dropdown>
                                 <flux:button variant="ghost" size="sm" icon:trailing="ellipsis-vertical">
                                 </flux:button>
                                 <flux:menu>
                                     <flux:menu.item icon="eye" wire:click="showDetail({{ $promo->id }})">
                                         Detail
                                     </flux:menu.item>
                                     <flux:menu.item variant="danger" icon="trash"
                                         wire:click="confirmDelete({{ $promo->id }})">Hapus</flux:menu.item>
                                 </flux:menu>
                             </flux:dropdown>
                         </flux:table.cell>
                     </flux:table.row>
                 @empty
                     <flux:table.row>
                         <flux:table.cell colspan="4">
                             <flux:text class="text-center w-full py-6">Tidak ada data promo tersedia.
                             </flux:text>
                         </flux:table.cell>
                     </flux:table.row>
                 @endforelse
             </flux:table.rows>
         </flux:table>
     </div>

 </div>

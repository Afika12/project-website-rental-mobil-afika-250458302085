 <div x-data="tableData(@js($bookings))" x-init="xInit()" class="relative rounded-lg overflow-hidden flex flex-col gap-4">
     <div class="flex flex-col md:flex-row justify-between gap-4">
         <flux:input x-model="search" type="text" placeholder="Cari Nama, Mobil, Payment Sta...." icon="magnifying-glass"
             class="w-full min-w-50 md:max-w-70 focus:outline-none focus:ring-0 focus:ring-offset-0 focus:border-0" />
         <flux:button icon="plus-circle" size="sm" type="outline" variant="primary" class=""
             wire:click="createBooking">
             Tambah Booking
         </flux:button>
     </div>
     <div
         class="overflow-x-auto rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700 bg-neutral-900/50">
         <table class="min-w-full text-sm text-left rounded-lg overflow-hidden">
             <thead class="bg-accent/80 text-white sticky top-0 z-10 h-15 select-none">
                 <tr>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-80" @click="sort('user.name')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Nama Pengguna</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-80" @click="sort('car.name')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Mobil</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-40" @click="sort('payment.status')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Status Pembayaran</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-50" @click="sort('start_date')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Tanggal Mulai Sewa</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-full min-w-50" @click="sort('end_date')">
                         <span class="flex items-center">
                             <flux:text class="text-white text-start px-3 line-clamp-2">Tanggal Akhir Sewa</flux:text>
                             <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                 width="24" height="24" fill="none" viewBox="0 0 24 24">
                                 <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                     stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4" />
                             </svg>
                         </span>
                     </th>
                     <th class="px-4 py-3 cursor-pointer w-20">
                         <flux:text class="text-white text-start px-3 line-clamp-2">Aksi</flux:text>
                     </th>
                 </tr>
             </thead>
             <tbody class="divide-y-1 divide-neutral-200 dark:divide-neutral-700">
                 <template x-if="paginated.length > 0">
                     <template x-for="item in paginated" :key="item.id">
                         <tr class="bg-white dark:bg-neutral-900 border-neutral-200 dark:border-white/10 h-12">
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span x-text="item.user.name"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span x-text="item.car.name"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <div>
                                     <flux:badge size="sm" class="flex items-center gap-1 border"
                                         x-bind:class="colorClass(item.payment.status)">

                                         <!-- Icon tetap server-side, dipilih client-side -->
                                         <flux:icon name="check-badge" variant="mini" class="w-4 h-4"
                                             x-show="item.payment.status === 'SUCCESS'" />
                                         <flux:icon name="x-circle" variant="mini" class="w-4 h-4"
                                             x-show="item.payment.status === 'REJECTED'" />
                                         <flux:icon name="pencil" variant="mini" class="w-4 h-4"
                                             x-show="item.payment.status === 'WAITING_REVIEW'" />
                                         <flux:icon name="clock" variant="mini" class="w-4 h-4"
                                             x-show="item.payment.status === 'PENDING'" />

                                         <span class="capitalize!"
                                             x-text="(item.payment.status ?? '').replace('_', ' ')"></span>
                                     </flux:badge>
                                 </div>
                             </td>

                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span
                                         x-text="new Intl.DateTimeFormat('id-ID', {
                                            day: 'numeric',
                                            month: 'long',
                                            year: 'numeric'
                                        }).format(new Date(item.start_date))"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 dark:bg-neutral-800">
                                 <flux:text class="px-3 line-clamp-2">
                                     <span
                                         x-text="new Intl.DateTimeFormat('id-ID', {
                                            day: 'numeric',
                                            month: 'long',
                                            year: 'numeric'
                                        }).format(new Date(item.end_date))"></span>
                                 </flux:text>
                             </td>
                             <td class="px-4 py-2 bg-white dark:bg-neutral-800 flex gap-2">
                                 <flux:dropdown>
                                     <flux:button size="sm" icon:trailing="ellipsis-vertical"></flux:button>
                                     <flux:menu>
                                         <flux:menu.item icon="eye" @click="$wire.showDetail(item.id)">Detail
                                         </flux:menu.item>
                                         <flux:menu.item icon="pencil" @click="$wire.changeStatus(item.id)">Ubah
                                             Status Cepat
                                         </flux:menu.item>
                                         <flux:menu.item variant="danger" icon="trash"
                                             @click="$wire.confirmDelete(item.id)">Hapus</flux:menu.item>
                                     </flux:menu>
                                 </flux:dropdown>
                             </td>
                         </tr>
                     </template>
                 </template>
                 <template x-if="paginated.length === 0">
                     <tr class="bg-white dark:bg-neutral-900 border-neutral-200 dark:border-white/10">
                         <td colspan="7" class="text-center bg-accent/5 text-neutral-500 dark:text-white/80 py-10">
                             Data tidak ditemukan
                         </td>
                     </tr>
                 </template>
             </tbody>
         </table>
     </div>
     <!-- Pagination -->

     <div
         class="flex items-center justify-between px-4 rounded-lg overflow-hidden  border border-neutral-200 dark:border-neutral-700  py-4 bg-accent/5">
         <flux:button size="sm" icon="arrow-left" color="green" variant="outline"
             class="text-white cursor-pointer" @click="prevPage"> Sebelum
         </flux:button>

         <span class="text-sm">Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span></span>
         <flux:button size="sm" icon:trailing="arrow-right" color="green" variant="outline"
             class="text-white cursor-pointer" @click="nextPage"> Berikutnya
         </flux:button>
     </div>
 </div>



 <script>
     function tableData(initialData = []) {
         return {
             rows: initialData,
             sortBy: '',
             sortDesc: false,
             currentPage: 1,
             perPage: 10,
             search: '',
             colorClass(status) {
                 return {
                     'SUCCESS': 'bg-green-100! text-green-700! dark:bg-green-200/20! dark:text-green-400! border-none!',
                     'REJECTED': 'bg-purple-100! text-purple-700! dark:bg-purple-200/20! dark:text-purple-400! border-none!',
                     'WAITING_REVIEW': 'bg-red-100! text-red-700! dark:bg-red-200/20! dark:text-red-400! border-none!',
                     'PENDING': 'bg-yellow-100! text-yellow-700! dark:bg-yellow-200/20! dark:text-yellow-400! border-none!',
                 } [status] ?? 'bg-gray-100! text-gray-700! dark:bg-gray-200/20! dark:text-gray-400! border-none!';
             },
             xInit() {
                 window.Livewire.on('update-bookings', ({
                     bookings
                 }) => {
                     this.rows = bookings;
                     this.currentPage = 1;
                 });
             },

             get sorted() {
                 let filtered = this.rows;

                 if (this.search.trim() !== '') {
                     const keyword = this.search.toLowerCase();
                     filtered = filtered.filter(row =>
                         String(row.user?.name ?? '').toLowerCase().includes(keyword) ||
                         String(row.car?.name ?? '').toLowerCase().includes(keyword) ||
                         String(row.payment?.status ?? '').toLowerCase().includes(keyword)
                     );
                 }

                 if (!this.sortBy) return filtered;

                 return [...filtered].sort((a, b) => {
                     let valA = a[this.sortBy] ?? '';
                     let valB = b[this.sortBy] ?? '';

                     if (!isNaN(valA) && !isNaN(valB)) {
                         return this.sortDesc ?
                             parseFloat(valB) - parseFloat(valA) :
                             parseFloat(valA) - parseFloat(valB);
                     }

                     valA = String(valA).toLowerCase();
                     valB = String(valB).toLowerCase();

                     return this.sortDesc ?
                         valB.localeCompare(valA) :
                         valA.localeCompare(valB);
                 });
             },


             get paginated() {
                 const start = (this.currentPage - 1) * this.perPage;
                 return this.sorted.slice(start, start + this.perPage);
             },

             get totalPages() {
                 return Math.ceil(this.rows.length / this.perPage);
             },

             sort(field) {
                 if (this.sortBy === field) {
                     this.sortDesc = !this.sortDesc;
                 } else {
                     this.sortBy = field;
                     this.sortDesc = false;
                 }
             },

             nextPage() {
                 if (this.currentPage < this.totalPages) this.currentPage++;
             },

             prevPage() {
                 if (this.currentPage > 1) this.currentPage--;
             },
         };
     }
 </script>

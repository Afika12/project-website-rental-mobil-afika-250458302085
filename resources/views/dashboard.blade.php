<x-layouts.app :title="__('Dashboard')">
    <div class="flex flex-col">

        @php
            $data = [
                ['date' => '2025-11-24', 'visitors' => 267],
                ['date' => '2025-11-23', 'visitors' => 259],
                ['date' => '2025-11-22', 'visitors' => 269],
                // ...
            ];
        @endphp

        <div class="h-fit w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <flux:card class="overflow-hidden min-w-[12rem]">
                <flux:text>Total User</flux:text>

                <flux:heading size="xl" class="mt-2 tabular-nums">$12,345</flux:heading>

                <flux:chart class="-mx-8 -mb-8 h-[3rem]" :value="[10, 12, 11, 13, 15, 14, 16, 18, 17, 19, 21, 20]">
                    <flux:chart.svg gutter="0">
                        <flux:chart.line class="text-sky-200 dark:text-sky-400" />
                        <flux:chart.area class="text-sky-100 dark:text-sky-400/30" />
                    </flux:chart.svg>
                </flux:chart>
            </flux:card>
            <flux:card class="overflow-hidden min-w-[12rem]">
                <flux:text>Totol Booking </flux:text>

                <flux:heading size="xl" class="mt-2 tabular-nums">$12,345</flux:heading>

                <flux:chart class="-mx-8 -mb-8 h-[3rem]" :value="[10, 12, 11, 13, 15, 14, 16, 18, 17, 19, 21, 20]">
                    <flux:chart.svg gutter="0">
                        <flux:chart.line class="text-sky-200 dark:text-sky-400" />
                        <flux:chart.area class="text-sky-100 dark:text-sky-400/30" />
                    </flux:chart.svg>
                </flux:chart>
            </flux:card>
            <flux:card class="overflow-hidden min-w-[12rem]">
                <flux:text>Total Promo Aktif </flux:text>

                <flux:heading size="xl" class="mt-2 tabular-nums">$12,345</flux:heading>

                <flux:chart class="-mx-8 -mb-8 h-[3rem]" :value="[10, 12, 11, 13, 15, 14, 16, 18, 17, 19, 21, 20]">
                    <flux:chart.svg gutter="0">
                        <flux:chart.line class="text-sky-200 dark:text-sky-400" />
                        <flux:chart.area class="text-sky-100 dark:text-sky-400/30" />
                    </flux:chart.svg>
                </flux:chart>
            </flux:card>
        </div>

        <div class="w-full h-fit gap-2">
            <flux:chart wire:model="data" class="aspect-3/1">
                <flux:chart.svg>
                    <flux:chart.line field="stock" class="text-blue-500 dark:text-blue-400" curve="none" />
                    <flux:chart.area field="stock" class="text-blue-200/50 dark:text-blue-400/30" curve="none" />

                    <flux:chart.axis axis="y" position="right" tick-prefix="$"
                        :format="[
                            'notation' => 'compact',
                            'compactDisplay' => 'short',
                            'maximumFractionDigits' => 1,
                        ]">
                        <flux:chart.axis.grid />
                        <flux:chart.axis.tick />
                    </flux:chart.axis>

                    <flux:chart.axis axis="x" field="date">
                        <flux:chart.axis.tick />
                        <flux:chart.axis.line />
                    </flux:chart.axis>
                </flux:chart.svg>
            </flux:chart>
        </div>
</x-layouts.app>

<x-filament-panels::page>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight">
            {{ __('Статистика переходов') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <div class="text-sm text-gray-500 dark:text-gray-400">Всего ссылок</div>
                <div class="text-2xl font-bold">{{ $totalLinks ?? 0 }}</div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <div class="text-sm text-gray-500 dark:text-gray-400">Всего переходов</div>
                <div class="text-2xl font-bold">{{ $totalClicks ?? 0 }}</div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <div class="text-sm text-gray-500 dark:text-gray-400">Среднее кликов</div>
                <div class="text-2xl font-bold">{{ $averageClicks ?? 0 }}</div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold mb-4">Список ссылок</h3>
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>

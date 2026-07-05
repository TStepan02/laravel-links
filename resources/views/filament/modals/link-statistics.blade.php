<div class="space-y-6">
    <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-lg">
        <div class="text-sm text-gray-500 dark:text-gray-400">Короткая ссылка</div>
        <a href="{{ url($link->short_link) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline">
            {{ url($link->short_link) }}
        </a>
        <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Оригинал: {{ $link->full_link }}
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 border rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                {{ $totalViews }}
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Всего переходов</div>
        </div>

        <div class="bg-white dark:bg-gray-800 border rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                {{ $uniqueViews }}
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Уникальных IP</div>
        </div>

        <div class="bg-white dark:bg-gray-800 border rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                {{ $viewsToday }}
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Сегодня</div>
        </div>

        <div class="bg-white dark:bg-gray-800 border rounded-lg p-4 text-center">
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                {{ $views->first()?->created_at?->diffForHumans() ?? 'Нет' }}
            </div>
            <div class="text-sm text-gray-500 dark:text-gray-400">Последний переход</div>
        </div>
    </div>

    <div>
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
            Список переходов ({{ $views->count() }})
        </h4>

        @if($views->isEmpty())
        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <p>Нет переходов по этой ссылке</p>
        </div>
        @else
        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="text-left py-2 px-3">#</th>
                        <th class="text-left py-2 px-3">IP-адрес</th>
                        <th class="text-left py-2 px-3">Дата и время</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($views as $index => $view)
                    <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="py-2 px-3 text-center">{{ $loop->iteration }}</td>
                        <td class="py-2 px-3 font-mono text-sm">
                            {{ $view->ip_address ?? '—' }}
                            @if($loop->first)
                            <span class="ml-2 text-xs bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300 px-2 py-0.5 rounded-full">
                                последний
                            </span>
                            @endif
                        </td>
                        <td class="py-2 px-3 text-sm whitespace-nowrap">
                            {{ $view->created_at->format('d.m.Y H:i:s') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

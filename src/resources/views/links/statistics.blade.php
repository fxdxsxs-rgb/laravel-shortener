<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Статистика ссылки
            </h2>

            <a
                href="{{ route('links.index') }}"
                class="text-sm text-indigo-600 hover:text-indigo-800"
            >
                ← Назад к ссылкам
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">Ссылка</h3>

                <a
                    href="{{ $link->short_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-2 block break-all text-indigo-600 hover:text-indigo-800"
                >
                    {{ $link->short_url }}
                </a>

                <p class="mt-2 break-all text-sm text-gray-700">
                    {{ $link->original_url }}
                </p>

                <p class="mt-4 text-2xl font-semibold text-gray-900">
                    {{ $link->clicks_count }}
                    <span class="text-sm font-normal text-gray-500">кликов</span>
                </p>
            </section>

            <section class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900">Переходы</h3>

                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="text-left text-sm text-gray-500">
                                <th class="px-3 py-3 font-medium">IP-адрес</th>
                                <th class="px-3 py-3 font-medium">Дата и время</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($clicks as $click)
                                <tr class="text-sm text-gray-700">
                                    <td class="px-3 py-3">{{ $click->ip_address }}</td>
                                    <td class="px-3 py-3">{{ $click->created_at->format('d.m.Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-3 py-6 text-sm text-gray-500">
                                        Переходов пока нет.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($clicks->hasPages())
                    <div class="mt-6">
                        {{ $clicks->links() }}
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>

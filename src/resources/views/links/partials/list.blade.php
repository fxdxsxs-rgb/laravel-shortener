<section class="bg-white shadow-sm sm:rounded-lg p-6">
    <header class="mb-6">
        <h3 class="text-lg font-medium text-gray-900">Список ссылок</h3>
    </header>

    @forelse ($links as $link)
        <article class="border-b border-gray-200 py-5 first:pt-0 last:border-b-0">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                <div class="min-w-0">
                    <a
                        href="{{ $link->short_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="break-all font-medium text-indigo-600 hover:text-indigo-800"
                    >
                        {{ $link->short_url }}
                    </a>

                    <p class="mt-1 break-all text-sm text-gray-700">
                        {{ $link->original_url }}
                    </p>

                    <p class="mt-2 text-xs text-gray-500">
                        Создано: {{ $link->created_at->format('d.m.Y H:i') }}
                        · Кликов: {{ $link->clicks_count }}
                    </p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <a
                        href="{{ route('links.statistics', $link) }}"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Статистика
                    </a>

                    <form method="POST" action="{{ route('links.destroy', $link) }}">
                        @csrf
                        @method('DELETE')

                        <x-danger-button>
                            Удалить
                        </x-danger-button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <p class="text-sm text-gray-600">У вас пока нет созданных ссылок.</p>
    @endforelse

    @if ($links->hasPages())
        <div class="mt-6">
            {{ $links->links() }}
        </div>
    @endif
</section>

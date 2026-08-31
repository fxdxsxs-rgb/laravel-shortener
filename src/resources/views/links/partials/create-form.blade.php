<section class="bg-white shadow-sm sm:rounded-lg p-6">
    <header>
        <h3 class="text-lg font-medium text-gray-900">Создать короткую ссылку</h3>
        <p class="mt-1 text-sm text-gray-600">
            Укажите оригинальный HTTP(S) URL.
        </p>
    </header>

    <form method="POST" action="{{ route('links.store') }}" class="mt-6">
        @csrf

        <label for="original_url" class="block text-sm font-medium text-gray-700">
            Оригинальный URL
        </label>

        <input
            id="original_url"
            name="original_url"
            type="url"
            value="{{ old('original_url') }}"
            required
            autofocus
            placeholder="https://example.com/page"
            class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >

        @error('original_url')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="mt-4">
            <x-primary-button>Создать</x-primary-button>
        </div>
    </form>
</section>

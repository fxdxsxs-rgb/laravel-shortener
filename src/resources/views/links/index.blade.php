<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Мои ссылки
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @include('links.partials.flash')
            @include('links.partials.create-form')
            @include('links.partials.list')
        </div>
    </div>
</x-app-layout>

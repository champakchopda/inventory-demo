<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container">
            {{-- Include the single form, pass the $product --}}
            @include('layouts.product.partial.form', ['product' => $product])

        </div>
    </div>
</x-app-layout>

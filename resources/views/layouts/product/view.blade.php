<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container mx-auto max-w-5xl">

            <!-- Product Card -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden mb-8">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ $product->name }}</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <p><span class="font-semibold text-gray-600">SKU:</span> {{ $product->sku }}</p>
                            <p><span class="font-semibold text-gray-600">Quantity:</span> {{ $product->quantity }}</p>
                            <p><span class="font-semibold text-gray-600">Price:</span>
                                <span class="text-green-600 font-bold">₹{{ number_format($product->price, 2) }}</span>
                            </p>
                        </div>
                        <div class="flex items-center">
                            <span class="font-semibold text-gray-600 mr-2">Status:</span>
                            @if ($product->is_active)
                                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                                    Active
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                                    Inactive
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inventory Logs -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Inventory Logs</h4>

                    @if ($product->inventoryLogs->isNotEmpty())
                        <div class="overflow-x-auto">


                            <table class="min-w-full border border-gray-200 rounded-lg">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">#</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Quantity
                                        </th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Note</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($product->inventoryLogs as $log)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                                            <td class="px-4 py-2">
                                                <span
                                                    class="px-2 py-1 rounded-full text-xs font-medium
                        @if ($log->action === 'add') bg-green-100 text-green-700 
                        @elseif($log->action === 'update') bg-blue-100 text-blue-700 
                        @elseif($log->action === 'delete') bg-red-100 text-red-700 
                        @else bg-gray-100 text-gray-600 @endif">
                                                    {{ ucfirst($log->action ?? '-') }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2">{{ $log->quantity ?? '-' }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-600">{{ $log->note ?? '-' }}</td>
                                            <td class="px-4 py-2">{{ $log->created_at->format('d M Y, H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-3 text-center text-gray-500">
                                                No inventory logs found for this product.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                        </div>
                    @else
                        <p class="text-gray-500 italic">No inventory logs available for this product.</p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <!-- Action Buttons -->
            <!-- Action Buttons -->
            <div class="mt-6 flex gap-3">
                <!-- Edit Button (Success / Green) -->
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info">
                    <i class="fas fa-edit mr-2"></i> Edit Product
                </a>

                <!-- Back Button (Primary / Blue) -->
                <a href="{{ route('products.index') }}" class="btn btn-primary"> Back to List
                </a>
            </div>



        </div>
    </div>
</x-app-layout>

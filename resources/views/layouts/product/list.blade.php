<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container">
            <div class="d-flex justify-content-between mb-3">
                <h2>Products</h2>
                <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
            </div>

            {{-- Date Filter --}}
            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="date" id="start_date" class="form-control" placeholder="Start Date">
                </div>
                <div class="col-md-3">
                    <input type="date" id="end_date" class="form-control" placeholder="End Date">
                </div>
                <div class="col-md-3">
                    <button id="filter" class="btn btn-success">Filter</button>
                    <button id="reset" class="btn btn-secondary">Reset</button>
                </div>
            </div>

            <table class="table table-bordered" id="products-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @push('scripts')
        <script src="{{ asset('js/product.js') }}"></script>
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
        @endif
    @endpush
</x-app-layout>

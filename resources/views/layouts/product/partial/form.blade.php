@php
    $isEdit = isset($product);
@endphp

<div class="card">
    <div class="card-body">
        <form action="{{ $isEdit ? route('products.update', $product->id) : route('products.store') }}" method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $isEdit ? $product->name : '') }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="sku" class="form-label">SKU</label>
                <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror"
                       value="{{ old('sku', $isEdit ? $product->sku : '') }}" required>
                @error('sku')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity"
                       class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', $isEdit ? $product->quantity : '') }}" required>
                @error('quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" name="price" id="price"
                       class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price', $isEdit ? $product->price : '') }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                       value="1" {{ old('is_active', $isEdit ? $product->is_active : 1) ? 'checked' : '' }}>
                <label for="is_active" class="form-check-label">Active</label>
            </div>

            <button type="submit" class="btn btn-success">{{ $isEdit ? 'Update' : 'Save' }} Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

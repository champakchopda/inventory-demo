<div class="btn-group">
    @if ($row->deleted_at)
        {{-- Show Restore button if soft deleted --}}
        <form action="{{ route('products.restore', $row->id) }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-sm btn-success"
                    onclick="return confirm('Are you sure you want to restore this product?')">
                Restore
            </button>
        </form>
    @else
        {{-- Show normal actions if not deleted --}}
        <a href="{{ route('products.show', $row->id) }}" class="btn btn-sm btn-info">View</a>
        <a href="{{ route('products.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('products.destroy', $row->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger"
                    onclick="return confirm('Are you sure you want to delete this product?')">
                Delete
            </button>
        </form>
    @endif
</div>

<?php

namespace App\Http\Controllers\Product;

use Carbon\Carbon;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Product\CreateRequest;
use App\Http\Requests\Product\UpdateRequest;

class ProductController extends Controller
{
    protected ProductService $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Product::withTrashed();

            // Date filter
            if ($request->start_date && $request->end_date) {
                $query->whereBetween('created_at', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay(),
                ]);
            }

            return DataTables::of($query)
                ->addIndexColumn()

                ->editColumn('is_active', fn($row) => $row->is_active ? 'Active' : 'Inactive')
                ->editColumn('created_at', fn($row) => $row->created_at->format('d M Y H:i'))
                ->addColumn('actions', function ($row) {
                    return view('layouts.product.action', compact('row'))->render();
                })
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('layouts.product.list');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layouts.product.create'); // includes 'form.blade.php' internally
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        $this->service->store($request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }


    public function show($id)
    {
        $product = $this->service->resource($id);

        if (! $product) {
            abort(404, 'Product not found');
        }

        return view('layouts.product.view', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('layouts.product.edit', compact('product')); // includes 'form.blade.php'
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Product $product)
    {
        $this->service->update($product, $request->validated());

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->service->delete($product);

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }


    public function restore($id)
    {
        $product = $this->service->restoreProduct($id);

        return redirect()
            ->route('products.index')
            ->with('success', "Product '{$product->name}' has been restored successfully.");
    }
}

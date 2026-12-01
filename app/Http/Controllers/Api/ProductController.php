<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Trait\EnsureProductOwnerTrait;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use EnsureProductOwnerTrait;

    /**
     * Browse daftar produk alat & hasil pertanian (terfilter opsional).
     */
    public function browse(Request $request)
    {
        $query = Product::with('seller:id,name,role')->latest();

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $products = $query->get()->map(fn (Product $product) => [
            'id' => $product->id,
            'user_id' => $product->user_id,
            'name' => $product->name,
            'category' => $product->category,
            'description' => $product->description,
            'price' => $product->price,
            'stock' => $product->stock,
            'unit' => $product->unit,
            'condition' => $product->condition,
            'location' => $product->location,
            'date' => $product->created_at?->diffForHumans(),
            'seller' => [
                'id' => $product->seller?->id,
                'name' => $product->seller?->name,
                'role' => $product->seller?->role,
            ],
        ]);

        return response()->json([
            'data' => $products,
        ]);
    }

    /**
     * Read detail satu produk berdasarkan ID.
     */
    public function read(int $id)
    {
        $product = Product::with('seller:id,name,role')->findOrFail($id);

        return response()->json([
            'message' => 'Detail produk berhasil ditampilkan',
            'data' => $product,
        ]);
    }

    /**
     * Add produk alat pertanian atau hasil pertanian baru.
     */
    public function add(StoreProductRequest $request)
    {
        $product = Product::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product,
        ], 201);
    }

    /**
     * Edit produk milik sendiri atau oleh admin.
     */
    public function edit(int $id, UpdateProductRequest $request)
    {
        $product = Product::findOrFail($id);
        $this->ensureProductOwner($request, $product);

        $product->update($request->validated());

        return response()->json([
            'message' => 'Produk berhasil diubah',
            'data' => $product->fresh(),
        ]);
    }

    /**
     * Delete produk milik sendiri atau oleh admin.
     */
    public function delete(int $id, Request $request)
    {
        $product = Product::findOrFail($id);
        $this->ensureProductOwner($request, $product);

        $product->delete();

        return response()->json([
            'message' => 'Produk berhasil dihapus',
        ]);
    }
}

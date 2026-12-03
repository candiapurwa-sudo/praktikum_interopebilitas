<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Support\RealtimeBroadcaster;
use App\Trait\EnsureProductOwnerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    use EnsureProductOwnerTrait;

    private function storeUploadedImage(Request $request): ?string
    {
        if (! $request->hasFile('image_file')) {
            return null;
        }

        $dir = public_path('uploads/products');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('image_file');
        $filename = 'prod_'.Str::random(12).'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return '/uploads/products/'.$filename;
    }

    /**
     * Browse daftar produk alat & hasil pertanian dengan filter detail.
     */
    public function browse(Request $request)
    {
        $query = Product::with('seller:id,name,role,avatar,store_name,store_verified')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withSum(['orders as sold_count' => fn ($q) => $q->where('status', '!=', 'cancelled')], 'quantity');

        if (! $request->boolean('include_unapproved')) {
            $query->where('moderation_status', 'approved');
        }

        if (! $request->boolean('include_expired')) {
            $query->where(function ($q) {
                $q->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>', now());
            });
        }

        if ($request->filled('seller_id')) {
            $query->where('user_id', (int) $request->input('seller_id'));
        }

        if ($request->filled('province')) {
            $query->where('province', $request->string('province'));
        }

        if ($request->filled('shipping_type')) {
            $query->where('shipping_type', $request->string('shipping_type'));
        }

        if ($request->boolean('flash_sale')) {
            $query->where('is_flash_sale', true);
        }

        if ($request->filled('min_rating')) {
            $minRating = (float) $request->input('min_rating');
            $query->having('reviews_avg_rating', '>=', $minRating);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->string('category'));
        }

        if ($request->filled('subcategory')) {
            $query->where('subcategory', $request->string('subcategory'));
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->string('condition'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->input('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }

        match ($request->input('sort', 'latest')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'stock_desc' => $query->orderBy('stock', 'desc'),
            default => $query->latest(),
        };

        $format = fn (Product $product) => [
            'id' => $product->id,
            'sku' => $product->sku,
            'user_id' => $product->user_id,
            'name' => $product->name,
            'category' => $product->category,
            'subcategory' => $product->subcategory,
            'description' => $product->description,
            'price' => $product->price,
            'original_price' => $product->original_price,
            'discount_percent' => ($product->original_price && $product->original_price > $product->price)
                ? (int) round((($product->original_price - $product->price) / $product->original_price) * 100)
                : 0,
            'stock' => $product->stock,
            'sold_count' => (int) ($product->sold_count ?? 0),
            'unit' => $product->unit,
            'condition' => $product->condition,
            'location' => $product->location,
            'province' => $product->province,
            'shipping_type' => $product->shipping_type ?? 'reguler_instan',
            'weight_kg' => $product->weight_kg ?? 1,
            'variants' => $product->variants ?? [],
            'wholesale_tiers' => $product->wholesale_tiers ?? [],
            'media_gallery' => $product->media_gallery ?? [],
            'video_url' => $product->video_url,
            'is_flash_sale' => (bool) $product->is_flash_sale,
            'flash_sale_end' => $product->flash_sale_end?->toIso8601String(),
            'moderation_status' => $product->moderation_status ?? 'approved',
            'harvest_date' => $product->harvest_date?->toIso8601String(),
            'shelf_life_days' => $product->shelf_life_days,
            'expiry_date' => $product->expiry_date?->toIso8601String(),
            'storage_condition' => $product->storage_condition ?? 'suhu_ruang',
            'batch_code' => $product->batch_code,
            'image' => $product->image,
            'average_rating' => $product->reviews_avg_rating ? round((float) $product->reviews_avg_rating, 1) : 0,
            'reviews_count' => (int) ($product->reviews_count ?? 0),
            'date' => $product->created_at?->diffForHumans(),
            'seller' => [
                'id' => $product->seller?->id,
                'name' => $product->seller?->name,
                'role' => $product->seller?->role,
                'avatar' => $product->seller?->avatar,
                'store_name' => $product->seller?->store_name,
                'store_verified' => (bool) ($product->seller?->store_verified ?? false),
            ],
        ];

        if ($request->filled('per_page')) {
            $paginated = $query->paginate(max(1, min(50, (int) $request->input('per_page'))));

            return response()->json([
                'data' => collect($paginated->items())->map($format)->values(),
                'meta' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'total' => $paginated->total(),
                ],
            ]);
        }

        return response()->json([
            'data' => $query->get()->map($format),
        ]);
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $matches = Product::where('moderation_status', 'approved')
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))
            ->limit(6)
            ->pluck('name');

        return response()->json([
            'suggestions' => $matches,
            'popular' => ['Traktor Tangan', 'Beras Organik', 'Pupuk NPK', 'Pompa Irigasi', 'Cabai Merah'],
        ]);
    }

    /**
     * Read detail satu produk berdasarkan ID.
     */
    public function read(int $id)
    {
        $product = Product::with('seller:id,name,role,avatar')->findOrFail($id);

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
        $data = $request->safe()->except(['image_file']);
        if ($uploadedPath = $this->storeUploadedImage($request)) {
            $data['image'] = $uploadedPath;
        }
        if (! empty($data['harvest_date']) && ! empty($data['shelf_life_days'])) {
            $data['expiry_date'] = Product::computeExpiryDate(
                $data['harvest_date'],
                (int) $data['shelf_life_days'],
                $data['storage_condition'] ?? 'suhu_ruang'
            );
            $data['batch_code'] = $data['batch_code'] ?? ('BATCH-'.strtoupper(Str::random(5)));
        }

        $product = Product::create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        RealtimeBroadcaster::touch('product_created', "Produk baru: {$product->name}");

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

        $data = $request->safe()->except(['image_file']);
        if ($uploadedPath = $this->storeUploadedImage($request)) {
            $data['image'] = $uploadedPath;
        }
        $harvestDate = $data['harvest_date'] ?? $product->harvest_date?->toIso8601String();
        $shelfDays = $data['shelf_life_days'] ?? $product->shelf_life_days;
        $storage = $data['storage_condition'] ?? $product->storage_condition ?? 'suhu_ruang';
        if ($harvestDate && $shelfDays) {
            $data['expiry_date'] = Product::computeExpiryDate($harvestDate, (int) $shelfDays, $storage);
        }

        $product->update($data);

        RealtimeBroadcaster::touch('product_updated', "Produk diperbarui: {$product->name}");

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

        $name = $product->name;
        $product->delete();

        RealtimeBroadcaster::touch('product_deleted', "Produk dihapus: {$name}");

        return response()->json([
            'message' => 'Produk berhasil dihapus',
        ]);
    }
}

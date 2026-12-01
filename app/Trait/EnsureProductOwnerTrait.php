<?php

namespace App\Trait;

use App\Models\Product;
use App\Support\ProductOwnership;
use Illuminate\Http\Request;

trait EnsureProductOwnerTrait
{
    private function ensureProductOwner(Request $request, Product $product): void
    {
        $user = $request->user();

        abort_unless(
            ProductOwnership::allows($user->id, $product->user_id, $user->role),
            403,
            'Produk ini hanya dapat dikelola oleh pemiliknya atau admin.'
        );
    }
}

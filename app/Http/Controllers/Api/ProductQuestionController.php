<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;

class ProductQuestionController extends Controller
{
    public function index(int $id)
    {
        $product = Product::findOrFail($id);
        $questions = ProductQuestion::with('user:id,name,role,avatar')
            ->where('product_id', $product->id)
            ->latest()
            ->get();

        return response()->json([
            'data' => $questions,
        ]);
    }

    public function store(int $id, Request $request)
    {
        $product = Product::findOrFail($id);
        $data = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:500'],
        ]);

        $question = ProductQuestion::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return response()->json([
            'message' => 'Pertanyaan/balasan terkirim.',
            'data' => $question->load('user:id,name,role,avatar'),
        ], 201);
    }
}

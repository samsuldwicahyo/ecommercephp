<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductDetailController extends Controller
{
    public function show($slug)
    {
        $product = Product::with(['reviews' => function ($query) {
            $query->latest();
        }])->where('slug', $slug)->firstOrFail();

        // Hitung Rating & Total (Tanpa scope published dulu agar tidak error)
        $avgRating = $product->reviews()->avg('rating') ?? 0;
        $totalReviews = $product->reviews()->count();
        $reviews = $product->reviews()->latest()->get();

        return view('shop.product-detail', compact('product', 'reviews', 'avgRating', 'totalReviews'));
    }

    public function storeReview(Request $request, $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'photo_video' => 'nullable|file|mimes:jpg,jpeg,png,mp4|max:10240',
        ]);

        $mediaPath = null;
        if ($request->hasFile('photo_video')) {
            $mediaPath = $request->file('photo_video')->store('reviews', 'public');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'title' => $request->title,
            'review' => $request->content, // Disamakan dengan input 'content'
            'media' => $mediaPath,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Ulasan Anda telah dikirim dan menunggu moderasi admin.');
    }
}

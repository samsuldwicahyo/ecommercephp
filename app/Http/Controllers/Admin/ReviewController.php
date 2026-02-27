<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Menampilkan daftar semua ulasan dengan statistik.
     */
    // ReviewController.php
    public function index()
    {
        $reviews = Review::with('product')->latest()->paginate(10);

        // Tambahkan ini sementara untuk cek di terminal/log jika masih gagal:
        // dd($reviews->first()->product); 

        $stats = $this->getReviewStatistics();
        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    /**
     * Mengambil statistik ulasan (Disederhanakan & Akurat)
     */
    protected function getReviewStatistics()
    {
        $totalReviews = Review::count();
        $averageRating = Review::avg('rating') ?: 0;

        // Distribusi Bintang (Langsung ambil dari DB)
        $starCounts = Review::select('rating', DB::raw('count(*) as total'))
            ->groupBy('rating')
            ->pluck('total', 'rating')
            ->toArray();

        $starDistribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $starDistribution[$i] = $starCounts[$i] ?? 0;
        }

        // Hitung persentase ulasan positif (Rating 4 & 5)
        $positiveReviews = Review::whereIn('rating', [4, 5])->count();
        $positiveRate = ($totalReviews > 0) ? round(($positiveReviews / $totalReviews) * 100) : 0;

        // Hitung ulasan baru (7 hari terakhir)
        $newReviewsCount = Review::where('created_at', '>=', now()->subDays(7))->count();

        return [
            'total_reviews' => $totalReviews,
            'average_rating' => number_format($averageRating, 1),
            'star_distribution' => $starDistribution,
            'positive_rate' => $positiveRate,
            'new_reviews_count' => $newReviewsCount,
        ];
    }

    /**
     * Mengubah status ulasan (AJAX/Redirect friendly).
     */
    public function updateStatus(Request $request, Review $review)
    {
        $request->validate([
            'status' => 'required|in:Published,Pending,Rejected'
        ]);

        $review->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', "Status ulasan berhasil diperbarui menjadi {$request->status}.");
    }

    /**
     * Menghapus ulasan.
     */
    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', "Ulasan berhasil dihapus.");
    }

    /**
     * Method Store untuk menangani Form dari User (Frontend)
     * Sesuaikan dengan route: route('review.store', $product->id)
     */
    public function store(Request $request, $productId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:5',
        ]);

        // Proteksi jika user belum login
        if (!auth()->check()) {
            return redirect()->back()->with('error', 'Anda harus login untuk memberikan ulasan.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $productId,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => 'Pending', // Default sesuai migration
        ]);

        return redirect()->back()->with('success', 'Ulasan Anda telah dikirim dan menunggu moderasi.');
    }
}
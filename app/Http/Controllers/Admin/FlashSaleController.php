<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FlashSaleController extends Controller
{
    public function edit() {
        $flashSale = FlashSale::first() ?? new FlashSale();
        return view('admin.flash_sale.edit', compact('flashSale'));
    }

    public function update(Request $request) {
        $request->validate([
            'title' => 'required',
            'end_time' => 'required|date',
            'image_1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image_2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image_1', 'image_2']);
        $flashSale = FlashSale::find(1);

        // Proses Upload Gambar 1
        if ($request->hasFile('image_1')) {
            if ($flashSale && $flashSale->image_1) Storage::disk('public')->delete($flashSale->image_1);
            $data['image_1'] = $request->file('image_1')->store('flash_sales', 'public');
        }

        // Proses Upload Gambar 2
        if ($request->hasFile('image_2')) {
            if ($flashSale && $flashSale->image_2) Storage::disk('public')->delete($flashSale->image_2);
            $data['image_2'] = $request->file('image_2')->store('flash_sales', 'public');
        }

        FlashSale::updateOrCreate(['id' => 1], $data);
        return back()->with('success', 'Flash Sale updated successfully!');
    }
}
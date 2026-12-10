<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteContent;
use App\Models\WebsiteBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteContentController extends Controller
{
    public function index()
    {
        $contents = WebsiteContent::orderBy('group')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        $banner = WebsiteBanner::orderBy('sort_order')
            ->orderBy('id')
            ->first();

        return view('admin.website.contents.index', compact('contents', 'banner'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'contents' => ['required', 'array'],
            'contents.*' => ['nullable', 'string', 'max:10000'],
            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $hasChanges = false;

        // Simpan hanya konten yang nilainya berubah
        foreach ($validated['contents'] as $id => $value) {
            $content = WebsiteContent::find($id);

            if (!$content) {
                continue;
            }

            $value = $value ?? '';

            if ($content->value !== $value) {
                $content->update(['value' => $value]);
                $hasChanges = true;
            }
        }

        // Ganti banner dengan upload standar
        if ($request->hasFile('banner_image')) {
            $banner = WebsiteBanner::orderBy('sort_order')
                ->orderBy('id')
                ->first();

            if (!$banner) {
                $banner = WebsiteBanner::create([
                    'title' => 'Banner Utama',
                    'image' => '',
                    'is_active' => true,
                    'sort_order' => 0,
                ]);
            }

            if (
                $banner->image &&
                str_starts_with($banner->image, 'website-banners/')
            ) {
                Storage::disk('public')->delete($banner->image);
            }

            $banner->update([
                'image' => $request->file('banner_image')
                    ->store('website-banners', 'public'),
                'is_active' => true,
            ]);

            $hasChanges = true;
        }

        $message = $hasChanges
            ? 'Konten website berhasil diperbarui.'
            : 'Tidak ada perubahan yang perlu disimpan.';

        return redirect()
            ->route('admin.website.contents.index')
            ->with('success', $message);
    }
}

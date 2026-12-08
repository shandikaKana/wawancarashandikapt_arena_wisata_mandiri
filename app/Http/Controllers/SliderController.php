<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;

class SliderController extends Controller
{
    /**
     * Menampilkan halaman daftar slider (index).
     */
   public function index()
    {
        $sliders = Slider::orderBy('order', 'asc')->get();
        return view('dashboard.dashboardadmins.slider', compact('sliders'));
    }

    /**
     * Menampilkan form tambah slider.
     */
    public function create()
    {
        $count = Slider::count();
        if ($count >= 4) {
            return redirect()->route('dashboard.sliders.index')->with('error', 'Maksimal slider adalah 6 gambar!');
        }

        return view('dashboard.dashboardadmins.tambahslider');
    }

    /**
     * Menyimpan data slider baru ke database.
     */
    public function store(Request $request)
    {
        $currentCount = Slider::count();
        if ($currentCount >= 4) {
            return back()->with('error', 'Batas maksimal 4 slider tercapai.');
        }

        $validated = $request->validate([
            'badge' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120', // Batas upload awal 5MB
            'is_active' => 'nullable|boolean',
        ]);

        $filename = $this->saveAsWebp($request->file('image'));

        Slider::create([
            'badge' => $validated['badge'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'image' => $filename,
            'order' => $currentCount + 1,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()->route('dashboard.sliders.index')->with('success', 'Slider berhasil ditambahkan dan dioptimasi.');
    }

    /**
     * Menampilkan form edit slider.
     */
    public function edit(Slider $slider)
    {
        return view('dashboard.dashboardadmins.editslider', compact('slider'));
    }

    /**
     * Memperbarui data slider di database.
     */
    public function update(Request $request, Slider $slider)
    {
        $validated = $request->validate([
            'badge' => 'nullable|string|max:100',
            'title' => 'required|string|max:255',
            'caption' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'is_active' => 'nullable|boolean',
        ]);

        $data = [
            'badge' => $validated['badge'] ?? null,
            'title' => $validated['title'],
            'caption' => $validated['caption'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : false,
        ];

        if ($request->hasFile('image')) {
            if ($slider->image && Storage::disk('public')->exists($slider->image)) {
                Storage::disk('public')->delete($slider->image);
            }
            $data['image'] = $this->saveAsWebp($request->file('image'));
        }

        $slider->update($data);

        return redirect()->route('dashboard.sliders.index')->with('success', 'Slider berhasil diperbarui.');
    }

    /**
     * Mengubah status aktif/nonaktif slider via AJAX.
     */
    public function toggleStatus(Request $request, Slider $slider)
    {
        $field = $request->input('field', 'is_active');

        if ($field === 'is_active') {
            $slider->update([
                'is_active' => $request->boolean('value'),
            ]);

            return response()->json([
                'success' => true,
                'is_active' => $slider->is_active,
                'message' => 'Status berhasil diperbarui.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Field tidak valid.',
        ], 400);
    }

    /**
     * Menghapus slider dengan validasi minimal 2 data.
     */
    public function destroy(Slider $slider)
    {
        // Validasi aturan bisnis: Minimal harus ada 2 slider
        if (Slider::count() <= 2) {
            return redirect()->route('dashboard.sliders.index')->with('error', 'Batas minimal adalah 2 slider. Slider tidak dapat dihapus.');
        }

        if ($slider->image && Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        // Reorder (mengatur ulang urutan) secara otomatis
        $sliders = Slider::orderBy('order', 'asc')->get();
        foreach ($sliders as $index => $s) {
            $s->update(['order' => $index + 1]);
        }

        return redirect()->route('dashboard.sliders.index')->with('success', 'Slider berhasil dihapus.');
    }

    /**
     * Mengonversi dan menyimpan gambar ke format WebP pada disk public.
     */
    private function saveAsWebp($image): string
    {
        $filename = 'sliders/' . uniqid() . '.webp';
        $imagePath = storage_path('app/public/' . $filename);

        if (!is_dir(dirname($imagePath))) {
            mkdir(dirname($imagePath), 0755, true);
        }

        $info = getimagesize($image->getPathname());
        $mime = $info['mime'] ?? '';

        if ($mime === 'image/jpeg') {
            $img = imagecreatefromjpeg($image->getPathname());
        } elseif ($mime === 'image/png') {
            $img = imagecreatefrompng($image->getPathname());
            imagepalettetotruecolor($img);
            imagealphablending($img, true);
            imagesavealpha($img, true);
        } elseif ($mime === 'image/webp') {
            $img = imagecreatefromwebp($image->getPathname());
        } else {
            $img = imagecreatefromstring(file_get_contents($image->getPathname()));
        }

        if ($img && function_exists('imagewebp')) {
            imagewebp($img, $imagePath, 80);
            imagedestroy($img);
            return $filename;
        }

        return $image->store('sliders', 'public');
    }
}
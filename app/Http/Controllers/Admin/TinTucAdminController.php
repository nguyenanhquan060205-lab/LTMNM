<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TinTucRequest;
use App\Models\DanhMuc;
use App\Models\HinhAnhTinTuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TinTucAdminController extends Controller
{
    private function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $original = $slug;
        $i = 2;
        while (
            TinTuc::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '<>', $ignoreId))
            ->exists()
        ) {
            $slug = "{$original}-{$i}";
            $i++;
        }
        return $slug;
    }

    public function index(Request $request)
    {
        $q = TinTuc::query()->with(['danhMuc', 'hinhAnhs']);

        if ($kw = trim($request->get('kw', ''))) {
            $q->where('tieude', 'like', "%{$kw}%");
        }

        $q->when($request->filled('danhmuc_id'), fn($x) => $x->where('danhmuc_id', $request->danhmuc_id))
          ->when($request->filled('trang_thai'), fn($x) => $x->where('trang_thai', $request->trang_thai))
          ->when($request->filled('from'), fn($x) => $x->whereDate('ngaydang', '>=', $request->from))
          ->when($request->filled('to'), fn($x) => $x->whereDate('ngaydang', '<=', $request->to));

        if ($request->boolean('trash')) {
            $q->onlyTrashed();
        }

        $rows = $q->orderByDesc('id')->paginate(10)->withQueryString();
        $categories = DanhMuc::orderBy('ten')->get();

        return view('admin.tin.index', compact('rows', 'kw', 'categories'));
    }

    public function create()
    {
        $dm = DanhMuc::orderBy('ten')->get();
        return view('admin.tin.create', compact('dm'));
    }

    public function store(TinTucRequest $request)
    {
        $data = $request->validated();

        if (empty($data['trang_thai'])) {
            $data['trang_thai'] = 'draft';
        }

        if (empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        $base = blank($data['slug'] ?? null) ? $data['tieude'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base);

        if ($request->hasFile('hinhanh_up')) {
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        $tin = TinTuc::create($data);

        // Upload gallery images if provided
        if ($request->hasFile('gallery_up')) {
            foreach ($request->file('gallery_up') as $file) {
                if ($file) {
                    $path = $file->store('news/gallery', 'public');
                    HinhAnhTinTuc::create([
                        'tin_id' => $tin->id,
                        'duongdan' => $path,
                    ]);
                }
            }
        }

        return redirect()->route('admin.tin.index')->with('ok', 'Đã thêm bài viết thành công');
    }

    public function show(TinTuc $tin)
    {
        return redirect()->route('admin.tin.edit', $tin);
    }

    public function edit(TinTuc $tin)
    {
        $tin->load('hinhAnhs');
        $dm = DanhMuc::orderBy('ten')->get();
        return view('admin.tin.edit', compact('tin', 'dm'));
    }

    public function update(TinTucRequest $request, TinTuc $tin)
    {
        $data = $request->validated();

        if (empty($data['trang_thai'])) {
            $data['trang_thai'] = $tin->trang_thai ?? 'draft';
        }

        if ($data['trang_thai'] === 'published' && empty($tin->ngaydang) && empty($data['ngaydang'])) {
            $data['ngaydang'] = now()->toDateString();
        }

        $base = blank($data['slug'] ?? null) ? $data['tieude'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base, $tin->id);

        if ($request->hasFile('hinhanh_up')) {
            if ($tin->hinhanh_path) {
                Storage::disk('public')->delete($tin->hinhanh_path);
            }
            $data['hinhanh_path'] = $request->file('hinhanh_up')->store('news', 'public');
        }

        $tin->update($data);

        // Save additional gallery images
        if ($request->hasFile('gallery_up')) {
            foreach ($request->file('gallery_up') as $file) {
                if ($file) {
                    $path = $file->store('news/gallery', 'public');
                    HinhAnhTinTuc::create([
                        'tin_id' => $tin->id,
                        'duongdan' => $path,
                    ]);
                }
            }
        }

        return redirect()->route('admin.tin.index')->with('ok', 'Đã cập nhật bài viết thành công');
    }

    public function destroy(TinTuc $tin)
    {
        $tin->delete(); // Soft delete
        return redirect()->back()->with('ok', 'Đã đưa bài viết vào thùng rác');
    }

    public function restore($id)
    {
        $tin = TinTuc::withTrashed()->findOrFail($id);
        $tin->restore();
        return redirect()->back()->with('ok', 'Đã khôi phục bài viết');
    }

    public function forceDelete($id)
    {
        $tin = TinTuc::withTrashed()->findOrFail($id);

        if ($tin->hinhanh_path) {
            Storage::disk('public')->delete($tin->hinhanh_path);
        }

        foreach ($tin->hinhAnhs as $img) {
            if ($img->duongdan) {
                Storage::disk('public')->delete($img->duongdan);
            }
        }

        $tin->forceDelete();
        return redirect()->back()->with('ok', 'Đã xóa vĩnh viễn bài viết');
    }

    public function deleteGalleryImage($id)
    {
        $img = HinhAnhTinTuc::findOrFail($id);
        if ($img->duongdan) {
            Storage::disk('public')->delete($img->duongdan);
        }
        $img->delete();
        return redirect()->back()->with('ok', 'Đã xóa ảnh trong bộ sưu tập');
    }
}

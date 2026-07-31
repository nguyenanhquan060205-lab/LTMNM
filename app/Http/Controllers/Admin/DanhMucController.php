<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DanhMucRequest;
use App\Models\DanhMuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DanhMucController extends Controller
{
    private function makeUniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base) ?: Str::random(8);
        $original = $slug;
        $i = 2;
        while (
            DanhMuc::where('slug', $slug)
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
        $q = DanhMuc::query();
        if ($kw = trim($request->get('kw', ''))) {
            $q->where(function($x) use ($kw) {
                $x->where('ten', 'like', "%{$kw}%")
                  ->orWhere('slug', 'like', "%{$kw}%");
            });
        }
        $rows = $q->latest('id')->paginate(10)->withQueryString();
        return view('admin.danh_muc.index', compact('rows', 'kw'));
    }

    public function create()
    {
        return view('admin.danh_muc.create');
    }

    public function store(DanhMucRequest $request)
    {
        $data = $request->validated();
        $base = blank($data['slug'] ?? null) ? $data['ten'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base);

        DanhMuc::create($data);
        return redirect()->route('admin.danhmuc.index')->with('ok', 'Thêm danh mục thành công');
    }

    public function show(DanhMuc $danhmuc)
    {
        return redirect()->route('admin.danhmuc.edit', $danhmuc);
    }

    public function edit(DanhMuc $danhmuc)
    {
        return view('admin.danh_muc.edit', compact('danhmuc'));
    }

    public function update(DanhMucRequest $request, DanhMuc $danhmuc)
    {
        $data = $request->validated();
        $base = blank($data['slug'] ?? null) ? $data['ten'] : $data['slug'];
        $data['slug'] = $this->makeUniqueSlug($base, $danhmuc->id);

        $danhmuc->update($data);
        return redirect()->route('admin.danhmuc.index')->with('ok', 'Cập nhật danh mục thành công');
    }

    public function destroy(DanhMuc $danhmuc)
    {
        if ($danhmuc->tins()->exists()) {
            // Nullify or check before deleting
            $danhmuc->tins()->update(['danhmuc_id' => null]);
        }
        $danhmuc->delete();
        return redirect()->back()->with('ok', 'Đã xóa danh mục');
    }
}

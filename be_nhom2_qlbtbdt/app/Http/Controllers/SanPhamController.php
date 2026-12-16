<?php

namespace App\Http\Controllers;

use App\Models\SanPham;
use App\Models\ThongSoKyThuat;
use App\Models\BienTheSanPham;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SanPhamController extends Controller
{
    // ==========================================
    // 1. ADMIN - QUẢN LÝ SẢN PHẨM
    // ==========================================
    public function getData()
    {
        $data = SanPham::with(['category', 'brand', 'specification', 'variants'])
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Lấy dữ liệu sản phẩm thành công',
            'data'    => $data,
        ]);
    }

    private function saveWithImage(Request $request, callable $save)
    {
        $request->validate(['anh_chinh' => 'nullable|string']);
        $image = trim((string) $request->input('anh_chinh'));
        $path = null;
        if (str_starts_with($image, 'data:')) {
            $parts = explode(',', $image, 2);
            $bytes = isset($parts[1]) && strlen($parts[1]) <= 6990508
                ? base64_decode($parts[1], true) : false;
            $type = $bytes ? (@getimagesizefromstring($bytes)[2] ?? null) : null;
            $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp', IMAGETYPE_GIF => 'gif'][$type] ?? null;
            if (!$ext || strlen($bytes) > 5 * 1024 * 1024) {
                throw ValidationException::withMessages(['anh_chinh' => 'Ảnh phải là JPG, PNG, GIF hoặc WebP và tối đa 5 MB.']);
            }
            $path = 'products/' . Str::uuid() . '.' . $ext;
            if (!Storage::disk('public')->put($path, $bytes)) {
                throw ValidationException::withMessages(['anh_chinh' => 'Không lưu được ảnh sản phẩm.']);
            }
            $request->merge(['anh_chinh' => asset('storage/' . $path)]);
        } elseif (mb_strlen($image) > 255) {
            throw ValidationException::withMessages(['anh_chinh' => 'Link ảnh dài quá 255 ký tự. Vui lòng chọn tệp ảnh hoặc dùng link ngắn hơn.']);
        }

        try {
            return DB::transaction($save);
        } catch (\Throwable $error) {
            if ($path) Storage::disk('public')->delete($path);
            throw $error;
        }
    }

    public function addData(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'ten_san_pham'   => 'required|string|max:255',
            'danh_muc_id'    => 'required|integer|exists:danh_muc,id',
            'thuong_hieu_id' => 'required|integer|exists:thuong_hieu,id',
            'ma_san_pham'    => 'nullable|string|max:46|unique:san_pham,ma_san_pham',
            'so_luong_ton'   => 'nullable|integer|min:0',
            'gia_khuyen_mai' => 'nullable|numeric|min:0',
            'gia_goc'        => 'required|numeric|min:1000',
        ], [
            'ma_san_pham.unique' => 'Mã sản phẩm đã tồn tại. Vui lòng nhập mã khác.',
            'ma_san_pham.max' => 'Mã sản phẩm tối đa 46 ký tự để tạo SKU mặc định.',
            'ten_san_pham.required' => 'Vui lòng nhập tên sản phẩm',
            'gia_goc.required'      => 'Vui lòng nhập giá bán niêm yết',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => $validator->errors()->first()], 422);
        }

        return $this->saveWithImage($request, function () use ($request) {
            $sp = SanPham::create([
                'danh_muc_id'        => (int) $request->danh_muc_id,
                'thuong_hieu_id'     => (int) $request->thuong_hieu_id,
                'ten_san_pham'       => trim($request->ten_san_pham),
                'slug'               => \Illuminate\Support\Str::slug($request->ten_san_pham) . '-' . rand(100, 999),
                'ma_san_pham'        => $request->ma_san_pham ?: ('SP-' . strtoupper(\Illuminate\Support\Str::random(6))),
                'anh_chinh'          => $request->anh_chinh ?: 'https://via.placeholder.com/300',
                'gia_goc'            => (float) $request->gia_goc,
                'gia_khuyen_mai'     => $request->filled('gia_khuyen_mai') ? (float) $request->gia_khuyen_mai : null,
                'thoi_gian_bao_hanh' => (int) ($request->thoi_gian_bao_hanh ?? 24),
                'mo_ta_ngan'         => $request->mo_ta_ngan,
                'noi_dung_chi_tiet'  => $request->noi_dung_chi_tiet,
                'noi_bat'            => $request->boolean('noi_bat', false),
                'trang_thai'         => $request->boolean('trang_thai', true),
            ]);

            // Tạo biến thể mặc định
            BienTheSanPham::create([
                'san_pham_id'   => $sp->id,
                'ten_bien_the'  => $request->ten_bien_the ?: 'Phiên bản tiêu chuẩn',
                'sku'           => $sp->ma_san_pham . '-STD',
                'gia_ban'       => (float) ($sp->gia_khuyen_mai ?: $sp->gia_goc),
                'so_luong_ton'  => (int) ($request->so_luong_ton ?? 10),
                'trang_thai'    => true,
            ]);

            // Tạo thông số kỹ thuật nếu có
            ThongSoKyThuat::create([
                'san_pham_id' => $sp->id,
                'cpu'         => $request->cpu,
                'ram'         => $request->ram,
                'o_cung'      => $request->o_cung,
                'card_do_hoa' => $request->card_do_hoa,
                'man_hinh'    => $request->man_hinh,
                'pin'         => $request->pin,
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Thêm sản phẩm mới thành công!',
                'data'    => $sp->load(['category', 'brand', 'variants', 'specification']),
            ], 201);
        });
    }

    public function update(Request $request)
    {
        $sp = SanPham::find($request->id);
        if (!$sp) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy sản phẩm'], 404);
        }

        $request->validate([
            'ma_san_pham' => ['nullable', 'string', 'max:50', Rule::unique('san_pham', 'ma_san_pham')->ignore($sp)],
            'so_luong_ton' => 'sometimes|required|integer|min:0|max:2147483647|prohibits:variant_stocks',
            'variant_stocks' => 'sometimes|array|min:1',
            'variant_stocks.*.id' => 'required|integer|distinct',
            'variant_stocks.*.so_luong_ton' => 'required|integer|min:0|max:2147483647',
            'variant_stocks.*.original' => 'sometimes|integer|min:0',
        ], [
            'ma_san_pham.unique' => 'Mã sản phẩm đã tồn tại.',
            'so_luong_ton.min' => 'Tồn kho không được âm.',
            'variant_stocks.*.so_luong_ton.min' => 'Tồn kho từng phiên bản không được âm.',
        ]);

        return $this->saveWithImage($request, function () use ($request, $sp) {
            $sp->update([
                'danh_muc_id'        => $request->danh_muc_id ?: $sp->danh_muc_id,
                'thuong_hieu_id'     => $request->thuong_hieu_id ?: $sp->thuong_hieu_id,
                'ten_san_pham'       => $request->ten_san_pham ? trim($request->ten_san_pham) : $sp->ten_san_pham,
                'ma_san_pham'        => $request->ma_san_pham ?: $sp->ma_san_pham,
                'anh_chinh'          => $request->filled('anh_chinh') ? $request->anh_chinh : $sp->anh_chinh,
                'gia_goc'            => $request->filled('gia_goc') ? (float) $request->gia_goc : $sp->gia_goc,
                'gia_khuyen_mai'     => $request->has('gia_khuyen_mai') ? $request->gia_khuyen_mai : $sp->gia_khuyen_mai,
                'thoi_gian_bao_hanh' => $request->filled('thoi_gian_bao_hanh') ? (int) $request->thoi_gian_bao_hanh : $sp->thoi_gian_bao_hanh,
                'mo_ta_ngan'         => $request->mo_ta_ngan ?? $sp->mo_ta_ngan,
            ]);

            if ($request->hasAny(['so_luong_ton', 'variant_stocks'])) {
                $this->updateStock($sp, $request);
            }

            // Cập nhật thông số kỹ thuật nếu truyền
            $spec = ThongSoKyThuat::firstOrNew(['san_pham_id' => $sp->id]);
            foreach (['cpu', 'ram', 'o_cung', 'card_do_hoa', 'man_hinh', 'pin'] as $f) {
                if ($request->has($f)) $spec->$f = $request->input($f);
            }
            $spec->save();

            return response()->json([
                'status'  => true,
                'message' => 'Cập nhật sản phẩm thành công!',
                'data'    => $sp->load(['category', 'brand', 'variants', 'specification']),
            ]);
        });
    }

    private function updateStock(SanPham $sp, Request $request): void
    {
        $variants = $sp->variants()->lockForUpdate()->get()->keyBy('id');
        if ($request->has('so_luong_ton')) {
            $quantity = $request->integer('so_luong_ton');
            if ($variants->count() > 1) {
                throw ValidationException::withMessages(['so_luong_ton' => 'Vui lòng nhập tồn kho cho từng phiên bản.']);
            }
            if ($variants->isEmpty()) {
                if ($quantity > 0) {
                    $sp->variants()->create([
                        'sku' => 'SP-' . $sp->id . '-' . Str::upper(Str::random(8)),
                        'ten_bien_the' => 'Phiên bản tiêu chuẩn',
                        'gia_ban' => $sp->gia_goc,
                        'gia_khuyen_mai' => $sp->gia_khuyen_mai,
                        'so_luong_ton' => $quantity,
                        'trang_thai' => true,
                    ]);
                }
                return;
            }
            $variants->first()->update(['so_luong_ton' => $quantity]);
            return;
        }

        foreach ($request->input('variant_stocks') as $change) {
            $variant = $variants->get((int) $change['id']);
            if (!$variant || (isset($change['original']) && (int) $change['original'] !== $variant->so_luong_ton)) {
                throw ValidationException::withMessages(['variant_stocks' => 'Tồn kho đã thay đổi. Vui lòng làm mới danh sách và mở lại sản phẩm.']);
            }
            $variant->update(['so_luong_ton' => (int) $change['so_luong_ton']]);
        }
    }

    public function destroy(Request $request)
    {
        $sp = SanPham::find($request->id);
        if (!$sp) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy sản phẩm'], 404);
        }
        $sp->delete();
        return response()->json(['status' => true, 'message' => 'Đã xóa sản phẩm thành công']);
    }

    public function changeStatus(Request $request)
    {
        $sp = SanPham::find($request->id);
        if (!$sp) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy sản phẩm'], 404);
        }
        $sp->trang_thai = !$sp->trang_thai;
        $sp->save();
        return response()->json([
            'status'     => true,
            'message'    => 'Đổi trạng thái sản phẩm thành công',
            'trang_thai' => $sp->trang_thai,
        ]);
    }

    // ==========================================
    // 2. CLIENT - SẢN PHẨM & TÌM KIẾM ĐA TIÊU CHÍ (UC-SEARCH)
    // ==========================================
    public function getDataClient(Request $request)
    {
        $query = SanPham::with(['category', 'brand', 'specification', 'variants'])
            ->where('trang_thai', 1);

        // Tìm kiếm nhanh theo từ khóa nếu có truyền q
        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('ten_san_pham', 'like', "%{$keyword}%")
                  ->orWhere('ma_san_pham', 'like', "%{$keyword}%")
                  ->orWhere('mo_ta_ngan', 'like', "%{$keyword}%")
                  ->orWhereHas('brand', function ($b) use ($keyword) {
                      $b->where('ten_thuong_hieu', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('category', function ($c) use ($keyword) {
                      $c->where('ten_danh_muc', 'like', "%{$keyword}%");
                  });
            });
        }

        $data = $query->orderBy('id', 'desc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Lấy dữ liệu sản phẩm client thành công',
            'total'   => $data->count(),
            'data'    => $data,
        ]);
    }

    /**
     * Bộ lọc tìm kiếm đa tiêu chí nâng cao (UC-SEARCH & MULTI-FILTER)
     */
    public function filterClient(Request $request)
    {
        $query = SanPham::with(['category', 'brand', 'specification', 'variants'])
            ->where('trang_thai', 1);

        // 1. Tìm kiếm từ khóa (Search Keyword)
        if ($request->filled('q') || $request->filled('keyword')) {
            $keyword = trim($request->filled('q') ? $request->input('q') : $request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('ten_san_pham', 'like', "%{$keyword}%")
                  ->orWhere('ma_san_pham', 'like', "%{$keyword}%")
                  ->orWhere('mo_ta_ngan', 'like', "%{$keyword}%")
                  ->orWhereHas('brand', function ($b) use ($keyword) {
                      $b->where('ten_thuong_hieu', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('category', function ($c) use ($keyword) {
                      $c->where('ten_danh_muc', 'like', "%{$keyword}%");
                  })
                  ->orWhereHas('specification', function ($s) use ($keyword) {
                      $s->where('cpu', 'like', "%{$keyword}%")
                        ->orWhere('card_do_hoa', 'like', "%{$keyword}%")
                        ->orWhere('ram', 'like', "%{$keyword}%");
                  });
            });
        }

        // 2. Lọc theo Danh mục (Category)
        if ($request->filled('danh_muc_id')) {
            $catIds = is_array($request->danh_muc_id) 
                ? $request->danh_muc_id 
                : explode(',', $request->danh_muc_id);
            $query->whereIn('danh_muc_id', $catIds);
        }

        // 3. Lọc theo Thương hiệu (Brand)
        if ($request->filled('thuong_hieu_id')) {
            $brandIds = is_array($request->thuong_hieu_id) 
                ? $request->thuong_hieu_id 
                : explode(',', $request->thuong_hieu_id);
            $query->whereIn('thuong_hieu_id', $brandIds);
        }

        // 4. Lọc theo Khoảng giá (Price Range - xét giá thực tế ưu tiên giá khuyến mãi)
        if ($request->filled('gia_min')) {
            $giaMin = (float) $request->gia_min;
            $query->where(function ($q) use ($giaMin) {
                $q->where(function ($sub) use ($giaMin) {
                    $sub->whereNotNull('gia_khuyen_mai')->where('gia_khuyen_mai', '>=', $giaMin);
                })->orWhere(function ($sub) use ($giaMin) {
                    $sub->whereNull('gia_khuyen_mai')->where('gia_goc', '>=', $giaMin);
                });
            });
        }

        if ($request->filled('gia_max')) {
            $giaMax = (float) $request->gia_max;
            $query->where(function ($q) use ($giaMax) {
                $q->where(function ($sub) use ($giaMax) {
                    $sub->whereNotNull('gia_khuyen_mai')->where('gia_khuyen_mai', '<=', $giaMax);
                })->orWhere(function ($sub) use ($giaMax) {
                    $sub->whereNull('gia_khuyen_mai')->where('gia_goc', '<=', $giaMax);
                });
            });
        }

        // 5. Lọc theo RAM (8GB, 16GB, 32GB, 64GB)
        if ($request->filled('ram')) {
            $ramVal = $request->ram;
            $query->whereHas('specification', function ($s) use ($ramVal) {
                $s->where('ram', 'like', "%{$ramVal}%");
            });
        }

        // 6. Lọc theo CPU (Intel Core i5, i7, i9, AMD Ryzen, Apple M)
        if ($request->filled('cpu')) {
            $cpuVal = $request->cpu;
            $query->whereHas('specification', function ($s) use ($cpuVal) {
                $s->where('cpu', 'like', "%{$cpuVal}%");
            });
        }

        // 7. Lọc theo Card đồ họa / GPU (RTX 4050, 4060, 4070, 4080, Onboard)
        if ($request->filled('card_do_hoa')) {
            $gpuVal = $request->card_do_hoa;
            $query->whereHas('specification', function ($s) use ($gpuVal) {
                $s->where('card_do_hoa', 'like', "%{$gpuVal}%");
            });
        }

        // 8. Sắp xếp kết quả (Sorting)
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('COALESCE(gia_khuyen_mai, gia_goc) ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('COALESCE(gia_khuyen_mai, gia_goc) DESC');
                break;
            case 'views':
                $query->orderBy('luot_xem', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('ten_san_pham', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $data = $query->get();

        return response()->json([
            'status'  => true,
            'message' => 'Lọc sản phẩm thành công',
            'count'   => $data->count(),
            'data'    => $data,
        ]);
    }

    /**
     * Chi tiết sản phẩm kèm cấu hình và đánh giá
     */
    public function chiTietSanPham($id)
    {
        $sanPham = SanPham::with([
            'category',
            'brand',
            'images',
            'specification',
            'variants',
            'reviews' => function ($q) {
                $q->where('trang_thai_duyet', true)->with('user:id,ho_ten,anh_dai_dien')->latest();
            }
        ])
        ->where('trang_thai', 1)
        ->where('id', $id)
        ->first();

        if (!$sanPham) {
            return response()->json([
                'status'  => false,
                'message' => 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh',
            ], 404);
        }

        // Tăng lượt xem
        $sanPham->increment('luot_xem');

        // Tính toán thông kê đánh giá
        $reviews = $sanPham->reviews;
        $totalReviews = $reviews->count();
        $avgRating = $totalReviews > 0 ? round($reviews->avg('so_sao'), 1) : 5.0;

        return response()->json([
            'status'  => true,
            'message' => 'Lấy chi tiết sản phẩm thành công',
            'data'    => $sanPham,
            'rating'  => [
                'average' => $avgRating,
                'total'   => $totalReviews,
            ]
        ]);
    }

    // ==========================================
    // 3. SO SÁNH THÔNG SỐ KỸ THUẬT SẢN PHẨM (UC-COMPARE)
    // ==========================================
    public function compareClient(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $ids = array_filter(array_map('intval', (array) $ids));

        if (empty($ids)) {
            return response()->json([
                'status'  => false,
                'message' => 'Vui lòng chọn ít nhất một sản phẩm để so sánh!',
                'data'    => []
            ], 422);
        }

        // Giới hạn tối đa 4 sản phẩm so sánh đồng thời
        $ids = array_slice($ids, 0, 4);

        // Lấy thông tin các sản phẩm cần so sánh kèm thông số kỹ thuật và thương hiệu
        $products = SanPham::with(['category', 'brand', 'specification', 'variants', 'images'])
            ->whereIn('id', $ids)
            ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'status'  => false,
                'message' => 'Không tìm thấy sản phẩm nào phù hợp!',
                'data'    => []
            ], 404);
        }

        // Phân loại danh mục chính của sản phẩm đầu tiên để xây dựng ma trận đặc tả chuẩn xác
        $firstProduct = $products->first();
        $catId = $firstProduct->danh_muc_id;
        $catName = strtolower($firstProduct->category->ten_danh_muc ?? ($firstProduct->danhMuc->ten_danh_muc ?? ''));
        $prodName = strtolower($firstProduct->ten_san_pham ?? '');

        // Kiểm tra tính đồng nhất danh mục
        $categoryIds = $products->pluck('danh_muc_id')->unique();
        $isSameCategory = ($categoryIds->count() === 1);

        // Xác định loại thiết bị: 'laptop', 'monitor', 'ram', 'ssd', 'cpu', 'vga', 'gear'
        $type = 'laptop';
        if ($catId == 2 || str_contains($catName, 'màn hình') || str_contains($prodName, 'màn hình')) {
            $type = 'monitor';
        } elseif (str_contains($prodName, 'ram ') || str_contains($prodName, 'ddr4') || str_contains($prodName, 'ddr5')) {
            $type = 'ram';
        } elseif (str_contains($prodName, 'ssd ') || str_contains($prodName, 'nvme') || str_contains($prodName, 'samsung 990') || str_contains($prodName, 'kingston nv2')) {
            $type = 'ssd';
        } elseif ($catId == 4 || str_contains($catName, 'gear') || str_contains($prodName, 'chuột') || str_contains($prodName, 'bàn phím')) {
            $type = 'gear';
        }

        // Cấu hình các trường đặc tả phù hợp với từng chuẩn thiết bị
        $hardwareFields = [];
        if ($type === 'monitor') {
            $hardwareFields = [
                'man_hinh'      => 'Kích thước hiển thị',
                'do_phan_giai'  => 'Độ phân giải hiển thị',
                'tan_so_quet'   => 'Tần số quét màn hình',
                'tam_nen_mau'   => 'Tấm nền & Độ phủ màu',
                'cong_ket_noi'  => 'Cổng giao tiếp xuất hình',
                'trong_luong'   => 'Trọng lượng (kèm chân đế)',
            ];
        } elseif ($type === 'ram') {
            $hardwareFields = [
                'ram'           => 'Dung lượng & Chuẩn RAM',
                'bus_ram'       => 'Tốc độ Bus RAM',
                'tan_nhiet_led' => 'Tản nhiệt & Đèn LED RGB',
                'cong_ket_noi'  => 'Chuẩn chân cắm (Socket)',
                'trong_luong'   => 'Trọng lượng thanh RAM',
            ];
        } elseif ($type === 'ssd') {
            $hardwareFields = [
                'o_cung'        => 'Dung lượng lưu trữ',
                'chuan_giao_tiep' => 'Chuẩn giao tiếp (Interface)',
                'toc_do_doc'    => 'Tốc độ đọc tuần tự',
                'toc_do_ghi'    => 'Tốc độ ghi tuần tự',
                'tbw'           => 'Độ bền ghi xóa (TBW)',
                'cong_ket_noi'  => 'Form Factor (Kích thước)',
            ];
        } elseif ($type === 'gear') {
            $hardwareFields = [
                'cam_bien_switch' => 'Cảm biến DPI / Loại Switch',
                'cong_ket_noi'  => 'Kiểu kết nối',
                'pin'           => 'Thời lượng Pin / Nguồn',
                'trong_luong'   => 'Trọng lượng thiết bị',
            ];
        } else {
            // Mặc định: Laptop & Máy tính để bàn
            $hardwareFields = [
                'cpu'           => 'Bộ vi xử lý (CPU)',
                'card_do_hoa'   => 'Card đồ họa (GPU)',
                'ram'           => 'Dung lượng RAM',
                'o_cung'        => 'Ổ cứng lưu trữ (SSD)',
                'man_hinh'      => 'Kích thước màn hình',
                'do_phan_giai'  => 'Độ phân giải & Tần số quét',
                'pin'           => 'Dung lượng Pin & Sạc',
                'trong_luong'   => 'Trọng lượng máy',
                'he_dieu_hanh'  => 'Hệ điều hành cài sẵn',
                'cong_ket_noi'  => 'Cổng kết nối ngoại vi',
            ];
        }

        // Chuẩn hóa ma trận so sánh theo tiêu chuẩn kỹ thuật
        $comparison = [
            'products'         => $products,
            'category_type'    => $type,
            'is_same_category' => $isSameCategory,
            'specs_matrix'     => [
                'thong_tin_co_ban' => [
                    'label'  => 'Thông tin chung & Bảo hành',
                    'fields' => [
                        'ten_san_pham' => 'Tên thiết bị',
                        'thuong_hieu'  => 'Thương hiệu',
                        'danh_muc'     => 'Danh mục sản phẩm',
                        'gia_ban'      => 'Giá bán tốt nhất',
                        'gia_goc'      => 'Giá niêm yết',
                        'bao_hanh'     => 'Thời gian bảo hành',
                        'tinh_trang'   => 'Trạng thái kho hàng',
                    ]
                ],
                'cau_hinh_phan_cung' => [
                    'label'  => 'Thông số kỹ thuật chuyên biệt (' . strtoupper($type) . ')',
                    'fields' => $hardwareFields
                ]
            ]
        ];

        return response()->json([
            'status'       => true,
            'message'      => 'Lấy dữ liệu so sánh thông số kỹ thuật thành công',
            'count'        => $products->count(),
            'products'     => $products,
            'specs_matrix' => $comparison['specs_matrix'],
            'data'         => $comparison
        ]);
    }
}

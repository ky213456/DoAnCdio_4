<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\DanhMuc;
use App\Models\KhachHang;
use App\Models\SanPham;
use Illuminate\Http\Request;

class ThongKeController extends Controller
{
    public function kpiDashboard(Request $request)
    {
        $counts = DonHang::groupBy('trang_thai_don_hang')
            ->selectRaw('trang_thai_don_hang, COUNT(*) as total')
            ->pluck('total', 'trang_thai_don_hang');
        $tong_don_hang = $counts->sum();
        $tong_doanh_thu  = DonHang::where('trang_thai_thanh_toan', 'da_thanh_toan')
            ->orWhere('trang_thai_don_hang', 'giao_thanh_cong')
            ->sum('tong_thanh_toan');

        if ($tong_doanh_thu == 0) {
            $tong_doanh_thu = DonHang::sum('tong_thanh_toan') ?: 0;
        }

        if ($request->boolean('overview')) {
            // The overview needs stock totals, not full variants, specs or order items.
            $products = SanPham::select('id', 'ten_san_pham', 'danh_muc_id', 'gia_goc', 'gia_khuyen_mai', 'luot_xem')
                ->withSum('variants as so_luong_ton', 'so_luong_ton')->latest('id')->get();
            $orders = DonHang::whereIn('trang_thai_don_hang', ['cho_xac_nhan', 'da_xac_nhan', 'dang_xu_ly'])
                ->latest('id')->limit(5)->get(['id', 'ma_don_hang', 'ho_ten_nguoi_nhan', 'so_dien_thoai_nhan',
                    'tong_thanh_toan', 'phuong_thuc_thanh_toan', 'trang_thai_don_hang']);
            return response()->json(['status' => true, 'data' => [
                'tong_doanh_thu' => $tong_doanh_thu,
                'tong_don_hang' => $tong_don_hang,
                'pending' => (int) $counts->get('cho_xac_nhan', 0),
                'orders' => $orders,
                'products' => $products,
                'categories' => DanhMuc::orderBy('thu_tu')->latest('id')->limit(4)->get(['id', 'ten_danh_muc']),
            ]]);
        }

        $tong_khach_hang = KhachHang::where('vai_tro', 'customer')->count();
        if ($tong_khach_hang == 0) {
            $tong_khach_hang = KhachHang::count();
        }
        $tong_san_pham   = SanPham::count();

        // Thống kê phân bổ theo trạng thái đơn hàng
        $don_theo_trang_thai = [
            'cho_xac_nhan'    => (int) $counts->get('cho_xac_nhan', 0),
            'da_xac_nhan'     => (int) $counts->get('da_xac_nhan', 0),
            'dang_dong_goi'   => (int) $counts->get('dang_dong_goi', 0),
            'dang_giao'       => (int) $counts->get('dang_giao', 0),
            'giao_thanh_cong' => (int) $counts->get('giao_thanh_cong', 0),
            'da_huy'          => (int) $counts->get('da_huy', 0),
        ];

        // Đơn hàng gần nhất kèm thông tin khách hàng
        $don_hang_moi = DonHang::leftJoin('nguoi_dung', 'don_hang.nguoi_dung_id', '=', 'nguoi_dung.id')
            ->select(
                'don_hang.*',
                'nguoi_dung.ho_ten as ten_khach_hang',
                'nguoi_dung.email as email_khach_hang',
                'nguoi_dung.so_dien_thoai as sdt_khach_hang'
            )
            ->orderBy('don_hang.id', 'desc')
            ->take(10)
            ->get();

        // Top 5 sản phẩm nổi bật (cột trong bảng san_pham là anh_chinh, alias thành hinh_anh cho frontend)
        $top_san_pham = SanPham::select('id', 'ten_san_pham', 'gia_goc', 'gia_khuyen_mai', 'anh_chinh as hinh_anh', 'anh_chinh', 'luot_xem')
            ->orderBy('luot_xem', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Lấy dữ liệu thống kê KPI thành công',
            'data'    => [
                'tong_don_hang'        => $tong_don_hang,
                'tong_doanh_thu'       => $tong_doanh_thu,
                'tong_khach_hang'      => $tong_khach_hang,
                'tong_san_pham'        => $tong_san_pham,
                'don_theo_trang_thai'  => $don_theo_trang_thai,
                'don_hang_moi'         => $don_hang_moi,
                'top_san_pham'         => $top_san_pham,
            ],
        ]);
    }
}

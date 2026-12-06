<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RamDdr4Seeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $category = Category::where('slug', 'ram')->firstOrFail();
            $brand = Brand::where('slug', 'kingston')->firstOrFail();
            $product = Product::firstOrCreate(['ma_san_pham' => 'RAM-KINGSTON-DDR4-16GB-DEMO'], [
                'ten_san_pham' => 'RAM Kingston DDR4 16GB 3200MHz',
                'slug' => 'ram-kingston-ddr4-16gb-3200mhz',
                'danh_muc_id' => $category->id,
                'thuong_hieu_id' => $brand->id,
                'gia_goc' => 790000,
                'mo_ta_ngan' => 'RAM máy bàn DDR4 DIMM, dung lượng 16 GB. Sản phẩm mẫu để kiểm tra tương thích.',
                'trang_thai' => true,
            ]);

            $product->specification()->firstOrCreate([], [
                'ram' => '16GB DDR4 DIMM 3200MHz',
            ]);

            $product->variants()->firstOrCreate(['sku' => 'RAM-KINGSTON-DDR4-16GB-DEMO-STD'], [
                'ten_bien_the' => '16GB DDR4 3200MHz',
                'ram' => '16GB DDR4',
                'gia_ban' => 790000,
                'so_luong_ton' => 0,
                'trang_thai' => true,
            ]);
        });
    }
}

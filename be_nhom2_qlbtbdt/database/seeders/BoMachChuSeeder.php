<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BoMachChuSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $parent = Category::where('slug', 'linh-kien-pc')->firstOrFail();
            $brand = Brand::where('slug', 'msi')->firstOrFail();
            $category = Category::firstOrCreate(['slug' => 'bo-mach-chu'], [
                'ten_danh_muc' => 'Bo mạch chủ',
                'danh_muc_cha_id' => $parent->id,
                'trang_thai' => true,
            ]);

            $boards = [
                ['MAG B650 TOMAHAWK WIFI', 'AM5', 'DDR5', 'ATX', 'AMD', 'AMD Ryzen 7000, 8000 và 9000 cho máy bàn', 650, 5290000,
                    'https://www.proshop.dk/Images/1600x1200/3109511_1503a5c6a747.png'],
                ['PRO B760M-A WIFI DDR4', 'LGA1700', 'DDR4', 'micro-ATX', 'Intel', 'Intel Core thế hệ 12, 13 và 14, Pentium Gold, Celeron', 550, 3490000,
                    'https://files.pccasegear.com/images/1673925805-PRO-B760M-A-WIFI-DDR4-thb.jpg'],
            ];

            foreach ($boards as [$model, $socket, $memory, $formFactor, $cpuBrand, $cpuSupport, $referenceWatts, $price, $image]) {
                $name = "Bo mạch chủ MSI {$model}";
                $code = 'MB-MSI-'.str_replace(' ', '-', $model);
                $description = "Bo mạch {$formFactor}, socket {$socket}, hỗ trợ 4 khe RAM {$memory}.";
                $product = Product::firstOrCreate(['ma_san_pham' => $code], [
                    'ten_san_pham' => $name,
                    'slug' => Str::slug($name),
                    'danh_muc_id' => $category->id,
                    'thuong_hieu_id' => $brand->id,
                    'gia_goc' => $price,
                    'anh_chinh' => $image,
                    'mo_ta_ngan' => $description,
                    'noi_dung_chi_tiet' => "<p>{$description}</p>",
                    'trang_thai' => true,
                ]);

                $specification = $product->specification()->firstOrCreate([], [
                    'cong_ket_noi' => "Socket {$socket}",
                    'ram' => "4 khe {$memory}",
                ]);
                $specification->cpu ??= $cpuSupport;
                $specification->thong_so_them = ($specification->thong_so_them ?? []) + [
                    'hang_cpu_ho_tro' => $cpuBrand,
                    'nguon_tham_khao_w' => $referenceWatts,
                ];
                $specification->save();

                $product->variants()->firstOrCreate(['sku' => $code.'-STD'], [
                    'ten_bien_the' => $model,
                    'gia_ban' => $price,
                    'hinh_anh' => $image,
                    'so_luong_ton' => 0,
                    'trang_thai' => true,
                ]);
            }
        });
    }
}

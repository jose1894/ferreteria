<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\InventoryStock;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\BranchProductPrice;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $tools = Category::where('slug', 'tools')->firstOrFail();
        $hardware = Category::where('slug', 'hardware')->firstOrFail();
        $hq = Branch::where('code', 'HQ')->firstOrFail();
        $wh1 = Branch::where('code', 'WH1')->firstOrFail();

        $drill = Product::updateOrCreate([
            'slug' => 'cordless-drill'
        ], [
            'category_id' => $tools->id,
            'name' => 'Cordless Drill',
            'description' => '18V cordless drill base product.',
            'price_source' => 'global',
            'base_price' => 120,
            'is_active' => true,
        ]);

        $drillVariant = ProductVariant::updateOrCreate([
            'sku' => 'DRILL-18V-BLK'
        ], [
            'product_id' => $drill->id,
            'name' => '18V Black',
            'barcode' => '100000000001',
            'base_price' => 120,
            'attributes' => ['color' => 'black', 'voltage' => '18V'],
            'is_active' => true,
        ]);

        ProductImage::updateOrCreate([
            'product_id' => $drill->id,
            'product_variant_id' => $drillVariant->id,
        ], [
            'path' => 'products/drill.jpg',
            'alt_text' => 'Cordless drill',
            'sort_order' => 1,
            'is_primary' => true,
        ]);

        $screw = Product::updateOrCreate([
            'slug' => 'screw-pack'
        ], [
            'category_id' => $hardware->id,
            'name' => 'Screw Pack',
            'description' => 'Assorted screws pack.',
            'price_source' => 'branch',
            'base_price' => 18,
            'is_active' => true,
        ]);

        $screwVariant = ProductVariant::updateOrCreate([
            'sku' => 'SCR-100'
        ], [
            'product_id' => $screw->id,
            'name' => '100 units pack',
            'barcode' => '100000000002',
            'base_price' => 18,
            'attributes' => ['size' => '100-pack'],
            'is_active' => true,
        ]);

        BranchProductPrice::updateOrCreate([
            'branch_id' => $hq->id,
            'product_variant_id' => $screwVariant->id,
        ], [
            'price' => 16.50,
            'approved_by' => null,
            'approved_at' => null,
            'reason' => 'Initial branch price',
            'is_active' => true,
        ]);

        BranchProductPrice::updateOrCreate([
            'branch_id' => $wh1->id,
            'product_variant_id' => $screwVariant->id,
        ], [
            'price' => 17.00,
            'approved_by' => null,
            'approved_at' => null,
            'reason' => 'Initial branch price',
            'is_active' => true,
        ]);

        InventoryStock::updateOrCreate([
            'branch_id' => $hq->id,
            'product_variant_id' => $drillVariant->id,
        ], [
            'stock_on_hand' => 20,
            'reserved_stock' => 0,
            'reorder_point' => 3,
        ]);

        InventoryStock::updateOrCreate([
            'branch_id' => $hq->id,
            'product_variant_id' => $screwVariant->id,
        ], [
            'stock_on_hand' => 100,
            'reserved_stock' => 0,
            'reorder_point' => 10,
        ]);

        InventoryStock::updateOrCreate([
            'branch_id' => $wh1->id,
            'product_variant_id' => $screwVariant->id,
        ], [
            'stock_on_hand' => 60,
            'reserved_stock' => 0,
            'reorder_point' => 10,
        ]);
    }
}

<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

/**
 * Excel/CSV bulk import for products.
 *
 * Expected column headers in the sheet (case-insensitive, spaces -> underscore
 * because of WithHeadingRow), first row = headers:
 *
 * name | category | sku | barcode | brand | selling_price | cost_price |
 * stock_qty | purity | hallmark | gold_weight | gold_rate | making_charge |
 * making_charge_type | gst_percent | short_description | description |
 * meta_title | meta_keywords | meta_description
 *
 * Only "name" is required, everything else is optional.
 * "category" column can be the category NAME (looked up automatically) —
 * you don't need to know the category_id.
 *
 * NOTE: Excel rows cannot carry image FILES. Add photos afterwards from the
 * product edit screen, or add an "image_url" column and extend this class
 * to download+store it if you need that later.
 */
class ProductsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private int $imported = 0;
    private array $skipped = [];

    public function model(array $row)
    {
        $name = trim((string) ($row['name'] ?? ''));

        if ($name === '') {
            $this->skipped[] = 'A row was skipped because "name" was empty.';
            return null;
        }

        try {
            // Resolve category either by category_id or by category name
            $categoryId = $row['category_id'] ?? null;
            if (empty($categoryId) && !empty($row['category'])) {
                $categoryId = Category::where('name', trim($row['category']))->value('id');
            }

            $slug = $this->generateUniqueSlug($name);

            $this->imported++;

            return new Product([
                'category_id'        => $categoryId,
                'name'                => $name,
                'slug'                => $slug,
                'sku'                 => $row['sku'] ?? null,
                'barcode'             => $row['barcode'] ?? null,
                'brand'               => $row['brand'] ?? null,
                'hsn_code'            => $row['hsn_code'] ?? null,
                'short_description'   => $row['short_description'] ?? null,
                'description'         => $row['description'] ?? null,
                'selling_price'       => $row['selling_price'] ?? null,
                'cost_price'          => $row['cost_price'] ?? null,
                'stock_qty'           => $row['stock_qty'] ?? 0,
                'min_stock'           => $row['min_stock'] ?? null,
                'weight'              => $row['weight'] ?? null,
                'gross_weight'        => $row['gross_weight'] ?? null,
                'net_weight'          => $row['net_weight'] ?? null,
                'gold_weight'         => $row['gold_weight'] ?? null,
                'diamond_weight'      => $row['diamond_weight'] ?? null,
                'stone_weight'        => $row['stone_weight'] ?? null,
                'gold_rate'           => $row['gold_rate'] ?? null,
                'purity'              => $row['purity'] ?? null,
                'hallmark'            => $row['hallmark'] ?? null,
                'making_charge'       => $row['making_charge'] ?? null,
                'making_charge_type'  => $row['making_charge_type'] ?? null,
                'diamond_clarity'     => $row['diamond_clarity'] ?? null,
                'diamond_color'       => $row['diamond_color'] ?? null,
                'gst_percent'         => $row['gst_percent'] ?? null,
                'meta_title'          => $row['meta_title'] ?? null,
                'meta_keywords'       => $row['meta_keywords'] ?? null,
                'meta_description'    => $row['meta_description'] ?? null,
                'status'              => 1,
            ]);
        } catch (\Throwable $e) {
            $this->skipped[] = 'Row for "' . $name . '" skipped due to error: ' . $e->getMessage();
            return null;
        }
    }

    public function importedCount(): int
    {
        return $this->imported;
    }

    public function skippedRows(): array
    {
        return $this->skipped;
    }

    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $i = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i;
            $i++;
        }

        return $slug;
    }
}
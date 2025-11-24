<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductBulkUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:seller,admin');
    }

    public function showUploadForm()
    {
        return view('products.bulk-upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $data = Excel::toArray(new class implements ToModel, WithHeadingRow {
                public function model(array $row)
                {
                    return $row;
                }
            }, $request->file('file'));

            $imported = 0;
            $errors = [];

            foreach ($data[0] as $index => $row) {
                try {
                    $category = Category::where('name', $row['category'])->first();
                    if (!$category) {
                        $errors[] = "Row " . ($index + 2) . ": Category '{$row['category']}' not found";
                        continue;
                    }

                    $product = Product::create([
                        'seller_id' => auth()->id(),
                        'category_id' => $category->id,
                        'name' => $row['name'],
                        'slug' => Str::slug($row['name'] . '-' . time() . '-' . $index),
                        'description' => $row['description'] ?? '',
                        'short_description' => $row['short_description'] ?? null,
                        'sku' => $row['sku'] ?? 'SKU-' . time() . '-' . $index,
                        'price' => $row['price'],
                        'compare_price' => $row['compare_price'] ?? null,
                        'stock_quantity' => $row['stock_quantity'] ?? 0,
                        'min_order_quantity' => $row['min_order_quantity'] ?? 1,
                        'unit' => $row['unit'] ?? 'piece',
                        'status' => $row['status'] ?? 'draft',
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Successfully imported {$imported} products.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode(', ', $errors);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="product_upload_template.csv"',
        ];

        $data = [
            ['name', 'category', 'description', 'short_description', 'sku', 'price', 'compare_price', 'stock_quantity', 'min_order_quantity', 'unit', 'status'],
            ['Sample Product', 'Electronics', 'Product description', 'Short desc', 'SKU-001', '1000', '1200', '50', '1', 'piece', 'active'],
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}




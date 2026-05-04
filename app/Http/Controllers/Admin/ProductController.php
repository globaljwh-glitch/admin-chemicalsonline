<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductDocument;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage; // ✅ add this
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

use App\Models\ProductImage;
use App\Models\ProductCategory;
use League\Csv\Reader;
//use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function all_products(Request $request)
    {
        $products = Product::orderBy('id', 'desc')->get();

        return view('admin.product.all-products', compact('products'));
    }
    public function getSubcategories($parent_id)
    {
        $subcategories = Category::where('parent_id', $parent_id)->get();

        return response()->json($subcategories);
    }

    public function add_product()
    {
        $categories = Category::with('children')->where('parent_id', '0')->get();
        return view('admin.product.add-product')->with('categories', $categories);
    }
    public function save_product(Request $request)
    {


        
    
        //echo "<pre>";print_r($request->all());die;
        // Validate required fields
        $request->validate([
            'product_no' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            // 'supplier' => 'required|string|max:255',
            // 'cas' => 'required|string|max:255',
            // 'price' => 'nullable|numeric',
            // 'product_images.*' => 'nullable|image|mimes:jpg,png,jpeg,webp|max:2048'
        ]);

        try {

            // 1. Save product
            $product = new Product();
            $product->product_no = $request->product_no;
            $product->name = $request->product_name;

            // Unique slug
            $slug = Str::slug($request->product_name);
            $count = Product::where('slug', 'LIKE', "{$slug}%")->count();
            $product->slug = $count ? "{$slug}-{$count}" : $slug;

            $product->supplier = $request->supplier;
            $product->cas_no = $request->cas;
            $product->synonyms = $request->synonyms ? json_encode($request->synonyms) : null;
            $product->applications = $request->applications ? json_encode($request->applications) : null;
            $product->characteristics = $request->characteristics;
            $product->recommended_use = $request->recommended ? json_encode($request->recommended) : null;
            $product->retired_product_no = $request->retired_product_no;
            $product->grade = $request->grade;
            $product->form = $request->form;
            $product->type = 2;
            $product->quantity = $request->quantity;
            $product->package_type = $request->package_type;
            $product->prohibited_uses = $request->prohibited ? json_encode($request->prohibited) : null;
            $product->description = $request->description;

            // NEW FIELD: Price
            $product->price = $request->price;

            // Additional fields list
            $fields = [
                'appearance',
                'auto_ignition_temperature',
                'boiling_point',
                'color',
                'density',
                'flash_point',
                'kinematic_viscosity',
                'lower_explosion_limit',
                'melting_point',
                'odor',
                'partition_coefficient',
                'ph_value',
                'relative_density',
                'relative_vapor_density',
                'upper_explosion_limit',
                'vapor_pressure',
                'solubility_water',
                'dynamic_viscosity',
                'evaporation_rate',
                'freezing_point',
                'odor_threshold',
                'inci',
                'benefits',
                'california_prop',
                'certifications',
                'thermal_decomposition',
                'gmo',
                'application_type',
                'sustainability_characteristics',
                'bulk_density',
                'solubility_solvents',
                'surface_tension',
                'oxidizing_properties',
                'hazardous_air_pollutant',
                'non_voc',
                'voc',
                'voc_vapor_pressure',
                'renewable_carbon',
            ];

            foreach ($fields as $field) {
                $product->$field = $request->$field ?? null;
            }

            $product->save();
            //dd($request);
            if ($request->filled('categories') && is_array($request->categories)) {

                // Categories are coming like: ["[\"36\",\"37\",\"38\"]"]
                $raw = $request->categories[0] ?? null;

                if ($raw) {

                    // Decode JSON string → ["36","37","38"]
                    $categoryIds = json_decode($raw, true);

                    if (is_array($categoryIds)) {

                        // Remove old category relations
                        ProductCategory::where('product_id', $product->id)->delete();

                        foreach ($categoryIds as $catId) {

                            // Validate integer ID
                            if (!is_numeric($catId)) {
                                continue;
                            }

                            $category = Category::find($catId);
                            if (!$category) {
                                continue;
                            }

                            // Save entry
                            ProductCategory::updateOrCreate(
                                [
                                    'product_id' => $product->id,
                                    'category_id' => $category->id
                                ],
                                [
                                    'status' => 1
                                ]
                            );
                        }
                    }
                }
            }

            // -----------------------------------------------------------
            // 2. Save Technical Documents
            // -----------------------------------------------------------
            if ($request->hasFile('technical_doc_file')) {

                foreach ($request->technical_doc_file as $key => $file) {
                    if ($file) {
                        $slug = Str::slug($request->technical_doc_name[$key] ?? 'document');
                        $extension = $file->getClientOriginalExtension();
                        $filename = time() . '_' . $slug . '.' . $extension;

                        $directory = public_path('products/documents');
                        if (!file_exists($directory)) {
                            mkdir($directory, 0777, true);
                        }

                        $file->move($directory, $filename);

                        ProductDocument::create([
                            'product_id' => $product->id,
                            'document_type' => 1,
                            'name' => $request->technical_doc_name[$key] ?? '',
                            'file' => 'products/documents/' . $filename,
                            'status' => 1,
                        ]);
                    }
                }
            }


            // -----------------------------------------------------------
            // 3. Save PRODUCT IMAGES 
            // -----------------------------------------------------------
            if ($request->hasFile('product_image')) {

                $img = $request->file('product_image');
                $slugg = Str::slug($request->product_name);
                // generate image name
                $imageName = $slugg . '-' . uniqid() . '.' . $img->getClientOriginalExtension();

                // store image using Laravel Storage
                Storage::disk('public')->put(
                    'products/' . $imageName,
                    file_get_contents($img)
                );

                // save in DB
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => 'products/' . $imageName,
                ]);
            }




            // -----------------------------------------------------------
            // 4. Save Product Documents (product_doc_file)
            // -----------------------------------------------------------
            if ($request->hasFile('product_doc_file')) {

                foreach ($request->product_doc_file as $key => $file) {
                    if ($file) {
                        $slug = Str::slug($request->product_doc_name[$key] ?? 'document');
                        $extension = $file->getClientOriginalExtension();
                        $filename = time() . '_' . $slug . '.' . $extension;

                        $directory = public_path('products/documents');
                        if (!file_exists($directory)) {
                            mkdir($directory, 0777, true);
                        }

                        $file->move($directory, $filename);

                        ProductDocument::create([
                            'product_id' => $product->id,
                            'document_type' => 2,
                            'name' => $request->product_doc_name[$key] ?? '',
                            'file' => 'products/documents/' . $filename,
                            'status' => 1,
                        ]);
                    }
                }
            }



            return redirect()->back()->with('success', 'Product created successfully!');

        } catch (\Exception $e) {

            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function getCategoryHierarchy($categoryId)
    {
        $list = [];
        $current = Category::find($categoryId);

        while ($current) {
            $list[] = $current->id;
            $current = Category::find($current->parent_id);
        }

        return array_reverse($list); // main → sub → sub-sub
    }




    public function edit_product($encrypted_id)
    {
        $id = Crypt::decrypt($encrypted_id);

        $product = Product::findOrFail($id);

        // Get only main-level categories (parent_id = 0)
        $categories = Category::where('parent_id', 0)->get();

        // Lowest-level saved categories
        $saved = ProductCategory::where('product_id', $product->id)
            ->pluck('category_id')
            ->toArray();

        // -----------------------------------------
        // Build full hierarchy (main → sub → sub-sub)
        // -----------------------------------------
        $expanded = [];

        foreach ($saved as $catId) {
            $expanded = array_merge($expanded, $this->getCategoryHierarchy($catId));
        }

        $expanded = array_values(array_unique($expanded));

        // -----------------------------------------
        // Get documents & images
        // -----------------------------------------
        $technicalDocs = ProductDocument::where('product_id', $product->id)
            ->where('document_type', 1)
            ->get();

        $productDocs = ProductDocument::where('product_id', $product->id)
            ->where('document_type', 2)
            ->get();

        $productImages = ProductImage::where('product_id', $product->id)
            ->get();

        // -----------------------------------------
        // Return Data to View (CORRECT FORMAT)
        // -----------------------------------------
        return view('admin.product.edit-product', [
            'product' => $product,
            'categories' => $categories,
            'selectedCategories' => $saved,        // lowest selected
            'selectedHierarchy' => $expanded,     // main → sub → sub-sub
            'savedLowestCategory' => $saved,        // final selected
            'technicalDocs' => $technicalDocs,
            'productDocs' => $productDocs,
            'productImages' => $productImages,
        ]);
    }

    public function getCategories()
    {
        $allcategories = Category::get();
        $rootcategories = Category::where('parent_id', '0')->get();
        self::formatTree($rootcategories, $allcategories);

        return $rootcategories;

    }


    public function update_product(Request $request, $encrypted_id)
    {
        $request->validate([
            'product_no' => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            //'supplier' => 'required|string|max:255',
        ]);

        // FIX: decrypt safely
        try {
            $id = Crypt::decrypt($encrypted_id);
        } catch (\Exception $ex) {
            return back()->with('error', 'Invalid product reference.');
        }

        DB::beginTransaction();

        try {

            $product = Product::findOrFail($id);

            // -----------------------------
            // BASIC FIELDS
            // -----------------------------
            $oldName = $product->getOriginal('name'); // FIX
            $product->product_no = $request->product_no;
            $product->name = $request->product_name;

            // FIX: Update slug correctly
            if ($oldName !== $request->product_name) {
                $slug = Str::slug($request->product_name);
                $count = Product::where('slug', 'LIKE', "{$slug}%")
                    ->where('id', '!=', $product->id)
                    ->count();

                $product->slug = $count ? "{$slug}-{$count}" : $slug;
            }

            $product->supplier = $request->supplier;
            $product->cas_no = $request->cas;
            // NEW FIELD: Price
            $product->price = $request->price;
            // JSON FIELDS
            $product->synonyms = $request->synonyms ? json_encode(array_filter($request->synonyms)) : null;
            $product->applications = $request->applications ? json_encode(array_filter($request->applications)) : null;
            $product->recommended_use = $request->recommended ? json_encode(array_filter($request->recommended)) : null;
            $product->prohibited_uses = $request->prohibited ? json_encode(array_filter($request->prohibited)) : null;

            // Fields list
            $fields = [
                'appearance',
                'auto_ignition_temperature',
                'boiling_point',
                'color',
                'density',
                'flash_point',
                'kinematic_viscosity',
                'lower_explosion_limit',
                'melting_point',
                'odor',
                'partition_coefficient',
                'ph_value',
                'relative_density',
                'relative_vapor_density',
                'upper_explosion_limit',
                'vapor_pressure',
                'solubility_water',
                'dynamic_viscosity',
                'evaporation_rate',
                'freezing_point',
                'odor_threshold',
                'inci',
                'benefits',
                'california_prop',
                'certifications',
                'thermal_decomposition',
                'gmo',
                'application_type',
                'sustainability_characteristics',
                'bulk_density',
                'solubility_solvents',
                'surface_tension',
                'oxidizing_properties',
                'hazardous_air_pollutant',
                'non_voc',
                'voc',
                'voc_vapor_pressure',
                'renewable_carbon',
            ];

            foreach ($fields as $field) {
                $product->$field = $request->input($field);
            }

            $product->save();

            // -----------------------------
            // CATEGORIES
            // -----------------------------
            ProductCategory::where('product_id', $product->id)->delete();

            if ($request->filled('categories') && is_array($request->categories)) {

                $raw = $request->categories[0] ?? null;

                if ($raw) {
                    $categoryIds = json_decode($raw, true);

                    if (is_array($categoryIds)) {
                        foreach ($categoryIds as $catId) {
                            if (is_numeric($catId) && Category::find($catId)) {
                                ProductCategory::updateOrCreate(
                                    [
                                        'product_id' => $product->id,
                                        'category_id' => $catId
                                    ],
                                    ['status' => 1]
                                );
                            }
                        }
                    }
                }
            }

            // -----------------------------
            // REMOVE DOCUMENTS
            // -----------------------------
            if ($request->has('remove_docs')) {
                foreach (ProductDocument::whereIn('id', $request->remove_docs)->get() as $doc) {
                    if ($doc->file && file_exists(public_path($doc->file))) {
                        unlink(public_path($doc->file));
                    }
                    $doc->delete();
                }
            }

            // -----------------------------
            // UPLOAD TECHNICAL DOCS
            // -----------------------------
            if ($request->hasFile('technical_doc_file')) {
                foreach ($request->technical_doc_file as $key => $file) {
                    $ext = $file->getClientOriginalExtension();
                    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', ($request->technical_doc_name[$key] ?? 'tech_doc'));
                    $filename = time() . '_' . $safeName . '.' . $ext;

                    $dir = public_path('products/documents');
                    if (!file_exists($dir))
                        mkdir($dir, 0777, true);

                    $file->move($dir, $filename);

                    ProductDocument::create([
                        'product_id' => $product->id,
                        'document_type' => 1,
                        'name' => $request->technical_doc_name[$key] ?? '',
                        'file' => 'products/documents/' . $filename,
                        'status' => 1,
                    ]);
                }
            }

            // -----------------------------
            // UPLOAD PRODUCT DOCS
            // -----------------------------
            if ($request->hasFile('product_doc_file')) {
                foreach ($request->product_doc_file as $key => $file) {
                    $ext = $file->getClientOriginalExtension();
                    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', ($request->product_doc_name[$key] ?? 'product_doc'));
                    $filename = time() . '_' . $safeName . '.' . $ext;

                    $dir = public_path('products/documents');
                    if (!file_exists($dir))
                        mkdir($dir, 0777, true);

                    $file->move($dir, $filename);

                    ProductDocument::create([
                        'product_id' => $product->id,
                        'document_type' => 2,
                        'name' => $request->product_doc_name[$key] ?? '',
                        'file' => 'products/documents/' . $filename,
                        'status' => 1,
                    ]);
                }
            }

            // -----------------------------
            // REMOVE IMAGES
            // -----------------------------
            if ($request->has('remove_images')) {
                foreach (ProductImage::whereIn('id', $request->remove_images)->get() as $img) {
                    if (Storage::disk('public')->exists($img->image)) {
                        Storage::disk('public')->delete($img->image);
                    }
                    $img->delete();
                }
            }

            // -----------------------------
            // UPLOAD NEW IMAGE
            // -----------------------------
            if ($request->hasFile('product_image')) {

                $img = $request->file('product_image');
                $slug = Str::slug($request->product_name);

                $imageName = $slug . '-' . uniqid() . '.' . $img->getClientOriginalExtension();

                Storage::disk('public')->put('products/' . $imageName, file_get_contents($img));

                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => 'products/' . $imageName,
                ]);
            }

            DB::commit();

            // FIX: Encrypt ID before redirect to avoid payload error
            return redirect()
                ->route('admin.edit-product', Crypt::encrypt($product->id))
                ->with('success', 'Product updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function delete_product($encrypted_id)
    {
        $id = Crypt::decrypt($encrypted_id);
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.all_products')->with('success', 'Product deleted successfully!');
    }

    public function showImportForm()
    {
        return view('admin.product.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);


        $path = $request->file('csv_file')->getRealPath();
        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0); // first row = headers
        //echo "<pre>";print_r($csv);
        foreach ($csv as $row) {
            // Insert product
            //echo "<pre>";print_r($row);die;
            $option1 = ['name' => $row['Option1 Name'], 'value' => $row['Option1 Value']];
            $option2 = ['name' => $row['Option2 Name'], 'value' => $row['Option2 Value']];
            $option3 = ['name' => $row['Option3 Name'], 'value' => $row['Option3 Value']];
            $title = is_array($row['Title']) ? implode(' ', $row['Title']) : $row['Title'];
            $slug = Str::slug($title);
            //echo json_encode($option1) .'-----'.json_encode($option2) .'-----'.json_encode($option3);die; 
            $product = Product::updateOrCreate(
                [
                    'name' => $title,
                    'description' => $row['Body (HTML)'],
                    'slug' => $slug,
                    'variant' => $row['Variant Grams'] ?? null,
                    'price' => $row['Variant Price'],
                    'vendor' => $row['Vendor'],
                    'option_1' => json_encode($option1) ?? null,
                    'option_2' => json_encode($option2) ?? null,
                    'option_3' => json_encode($option3) ?? null,
                    'sku' => str_replace("'", "", $row['Variant SKU'] ?? '')
                ]
            );

            // Insert product images (comma separated)
            if (!empty($row['Image Src'])) {
                $images = explode(',', $row['Image Src']);
                foreach ($images as $index => $img) {


                    try {
                        $imageContent = Http::get(trim($img))->body();

                        $imageName = $slug . '-' . $index . '.jpg';
                        Storage::disk('public')->put('products/' . $imageName, $imageContent);

                        ProductImage::create([
                            'product_id' => $product->id,
                            'image' => 'products/' . $imageName,
                        ]);
                    } catch (\Exception $e) {
                        \Log::error("Image download failed: " . $img . " | " . $e->getMessage());
                    }


                }
            }

            $categoryName = trim($row['Categories']);
            $subCategories = explode(',', $row['Sub Category']); // split by comma

            // Main Category (parent)
            $category = Category::firstOrCreate(
                ['name' => strtoupper($categoryName)],
                ['slug' => Str::slug($categoryName), 'parent_id' => '0']
            );

            // Loop through each subcategory
            foreach ($subCategories as $subCategoryName) {
                $subCategoryName = trim($subCategoryName);

                if (!empty($subCategoryName)) {
                    // Create/find subcategory under the main category
                    $subCategory = Category::firstOrCreate(
                        ['name' => strtoupper($subCategoryName), 'parent_id' => $category->id],
                        ['slug' => Str::slug($subCategoryName)]
                    );

                    // Attach to product in pivot table
                    ProductCategory::firstOrCreate([
                        'product_id' => $product->id,
                        'category_id' => $subCategory->id,
                        'status' => '1'
                    ]);
                }
            }



        }
        return back()->with('success', 'Products imported successfully!');
    }

}

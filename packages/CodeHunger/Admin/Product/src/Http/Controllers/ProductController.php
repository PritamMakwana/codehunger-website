<?php

namespace CodeHunger\Admin\Product\Http\Controllers;

use App\Models\Product;
use App\Models\Screenshot;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('screenshots')->paginate(10);
        return view('product::admin.products.index', compact('products'));
    }

    public function addProductPage()
    {
        return view('product::admin.products.add');
    }

    public function addProductData(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'thumbnail' => 'required|image',
            'screenshots.*' => 'image',
            'price' => 'required|numeric',
            'demo_link' => 'required|url'
        ]);

        // Ensure the directories exist
        $this->ensureDirectoriesExist();

        // Handle Thumbnail Upload
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailFile = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnailFile->getClientOriginalName();
            $thumbnailPath = 'thumbnails/' . $thumbnailName;
            $thumbnailFile->move(public_path('storage/thumbnails'), $thumbnailPath);
        }
        // Create Product
        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name, '-'),
            'description' => $request->description,
            'thumbnail' => $thumbnailPath,
            'price' => $request->price,
            'demo_link' => $request->demo_link
        ]);

        // Handle Screenshots Upload
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshotName = time() . '-' . $screenshot->getClientOriginalName();
                $screenshotPath = 'screenshots/' . $screenshotName;
                $screenshot->move(public_path('storage/screenshots'), $screenshotPath);

                Screenshot::create([
                    'product_id' => $product->id,
                    'screenshot_path' => $screenshotPath
                ]);
            }
        }

        return redirect()->route('admin.product')->with('message', 'Product Added successfully.');
    }

    public function addEditPage($id)
    {
        $product = Product::with('screenshots')->findOrFail($id);
        return view('product::admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'thumbnail' => 'image',
            'screenshots.*' => 'image',
            'price' => 'required|numeric',
            'demo_link' => 'required|url'
        ]);

        $product = Product::with('screenshots')->findOrFail($id);


        $oldMediaUrls = $this->extractMediaUrls($product->description);
        $newMediaUrls = $this->extractMediaUrls($request->description);

        $unusedUrls = array_diff($oldMediaUrls, $newMediaUrls);
        foreach ($unusedUrls as $url) {
            $path = public_path(parse_url($url, PHP_URL_PATH));
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Ensure the directories exist
        $this->ensureDirectoriesExist();

        // Handle Thumbnail Upload
        if ($request->hasFile('thumbnail')) {
            // Delete the old thumbnail
            if ($product->thumbnail) {
                if (file_exists(public_path('storage/' . $product->thumbnail))) {
                    unlink(public_path('storage/' . $product->thumbnail));
                }
            }

            $thumbnailFile = $request->file('thumbnail');
            $thumbnailName = time() . '-' . $thumbnailFile->getClientOriginalName();
            $thumbnailPath = 'thumbnails/' . $thumbnailName;
            $thumbnailFile->move(public_path('storage/thumbnails'), $thumbnailPath);
            $product->thumbnail = $thumbnailPath;
        }


        // Update Product details
        $product->name = $request->name;
        $product->slug = Str::slug($request->name, '-');
        $product->description = $request->description;
        $product->price = $request->price;
        $product->demo_link = $request->demo_link;
        $product->save();

        // Handle Screenshots Upload
        if ($request->hasFile('screenshots')) {
            // Delete existing screenshots
            foreach ($product->screenshots as $screenshot) {
                if (file_exists(public_path('storage/' . $screenshot->screenshot_path))) {
                    unlink(public_path('storage/' . $screenshot->screenshot_path));
                }
                $screenshot->delete();
            }

            // Store new screenshots
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshotName = time() . '-' . $screenshot->getClientOriginalName();
                $screenshotPath = 'screenshots/' . $screenshotName;
                $screenshot->move(public_path('storage/screenshots'), $screenshotPath);

                Screenshot::create([
                    'product_id' => $product->id,
                    'screenshot_path' => $screenshotPath
                ]);
            }
        }


        return redirect()->route('admin.product')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id)
    {
        $product = Product::with('screenshots')->findOrFail($id);

        $mediaUrls = $this->extractMediaUrls($product->description);
        foreach ($mediaUrls as $url) {
            $path = public_path(parse_url($url, PHP_URL_PATH));
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Delete screenshots
        foreach ($product->screenshots as $screenshot) {
            $screenshotPath = public_path('storage/' . $screenshot->screenshot_path);

            if (file_exists($screenshotPath)) {
                unlink($screenshotPath);  // Delete the file
            }

            $screenshot->delete();  // Delete the record
        }

        // Delete thumbnail
        if ($product->thumbnail) {
            $thumbnailPath = public_path('storage/' . $product->thumbnail);

            if (file_exists($thumbnailPath)) {
                unlink($thumbnailPath);  // Delete the file
            }
        }


        $product->delete();

        return redirect()->route('admin.product')->with('message', 'Product deleted successfully.');
    }

    protected function ensureDirectoriesExist()
    {
        $directories = [
            'thumbnails',
            'screenshots'
        ];

        foreach ($directories as $directory) {
            $path = public_path('storage/' . $directory);

            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
        }
    }


    public function uploadQuillFile(Request $request)
    {
        if (!$request->hasFile('file')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        $file = $request->file('file');
        $allowed = ['image', 'video'];

        if (!in_array(explode('/', $file->getMimeType())[0], $allowed)) {
            return response()->json(['error' => 'Unsupported file type'], 400);
        }

        $folder = explode('/', $file->getMimeType())[0] === 'image' ? 'quill/images' : 'quill/videos';
        $filename = time() . '-' . bin2hex(random_bytes(5)) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path("storage/{$folder}"), $filename);

        return response()->json([
            'url' => asset("storage/{$folder}/{$filename}")
        ]);
    }

    function extractMediaUrls($html)
    {
        $imgUrls = [];
        $videoUrls = [];
        $sourceUrls = [];
        $iframeUrls = [];

        // Match <img src="...">
        preg_match_all('/<img[^>]+src="([^">]+)"/i', $html, $imgMatches);
        $imgUrls = $imgMatches[1] ?? [];

        // Match <video src="...">
        preg_match_all('/<video[^>]+src="([^">]+)"/i', $html, $videoMatches);
        $videoUrls = $videoMatches[1] ?? [];

        // Match <source src="...">
        preg_match_all('/<source[^>]+src="([^">]+)"/i', $html, $sourceMatches);
        $sourceUrls = $sourceMatches[1] ?? [];

        // Match <iframe src="..."> (e.g. Quill videos)
        preg_match_all('/<iframe[^>]+src="([^">]+)"/i', $html, $iframeMatches);
        $iframeUrls = $iframeMatches[1] ?? [];

        return array_merge($imgUrls, $videoUrls, $sourceUrls, $iframeUrls);
    }
}

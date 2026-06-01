<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Container\Attributes\Log;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = 20;
        $page = $request->input('page', 1);

        // Search parameters
        $search = $request->input('search', '');
        $sizes = $request->input('sizes', []);
        $colors = $request->input('colors', []);
        $statuses = $request->input('statuses', []);
        $categories = $request->input('categories', []);
        $sortBy = $request->input('sort', 'created_at');
        $sortOrder = $request->input('order', 'desc');

        $query = Product::with(['category', 'primaryImage'])
            ->where('is_active', true);

        // Search across multiple fields
        if ($search) {
            $search = '%' . $search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('item_code', 'like', $search)
                    ->orWhere('description', 'like', $search);
            });
        }

        // Filter by sizes
        if (!empty($sizes)) {
            $query->where(function ($q) use ($sizes) {
                foreach ($sizes as $size) {
                    $q->orWhereJsonContains('specifics->size', $size);
                }
            });
        }

        // Filter by colors
        if (!empty($colors)) {
            $query->where(function ($q) use ($colors) {
                foreach ($colors as $color) {
                    $q->orWhereJsonContains('specifics->color', $color);
                }
            });
        }

        // Filter by status
        if (!empty($statuses)) {
            $query->whereIn('status', $statuses);
        }

        // Filter by categories
        if (!empty($categories)) {
            $query->whereIn('category_id', $categories);
        }

        // Sorting
        $allowedSort = ['name', 'item_code', 'status', 'created_at', 'custom_rental_fee'];
        if (in_array($sortBy, $allowedSort)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Get paginated results
        $products = $query->paginate($perPage, ['*'], 'page', $page);

        // Get summary stats
        $totalProducts = Product::where('is_active', true)->count();
        $availableProducts = Product::where('is_active', true)->where('status', 'available')->count();
        $rentedProducts = Product::where('is_active', true)->where('status', 'rented')->count();
        $maintenanceProducts = Product::where('is_active', true)->where('status', 'maintenance')->count();

        // Get distinct filter options from products (dynamic based on specifics)
        $allProducts = Product::where('is_active', true)->get();

        // Extract all unique values from all specifics keys
        $allFilterValues = [];
        foreach ($allProducts as $product) {
            if (is_array($product->specifics)) {
                foreach ($product->specifics as $key => $value) {
                    if (!isset($allFilterValues[$key])) {
                        $allFilterValues[$key] = [];
                    }
                    if ($value && !in_array($value, $allFilterValues[$key])) {
                        $allFilterValues[$key][] = $value;
                    }
                }
            }
        }

        // For backward compatibility, extract sizes and colors if they exist
        $sizes = $allFilterValues['Size'] ?? $allFilterValues['size'] ?? [];
        $colors = $allFilterValues['Color'] ?? $allFilterValues['color'] ?? [];

        return response()->json([
            'products' => $products->items(),
            'pagination' => [
                'total' => $products->total(),
                'per_page' => $products->perPage(),
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ],
            'stats' => [
                'total' => $totalProducts,
                'available' => $availableProducts,
                'rented' => $rentedProducts,
                'maintenance' => $maintenanceProducts,
            ],
            'filters' => [
                'sizes' => $sizes,
                'colors' => $colors,
            ],
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images', 'primaryImage']);

        return response()->json([
            'product' => $product,
        ]);
    }

    public function updateStatus(Request $request, Product $product)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,rented,maintenance,retired',
        ]);

        $product->update($validated);

        return response()->json([
            'product' => $product,
            'message' => 'Product status updated successfully',
        ]);
    }

    public function destroy(Product $product)
    {
        try {
            // Delete associated images from storage
            $images = $product->images;
            foreach ($images as $image) {
                // Delete full image
                if ($image->file_path && Storage::disk('public')->exists($image->file_path)) {
                    Storage::disk('public')->delete($image->file_path);
                }
                // Delete thumbnail
                if ($image->thumbnail_path && Storage::disk('public')->exists($image->thumbnail_path)) {
                    Storage::disk('public')->delete($image->thumbnail_path);
                }
            }

            // Delete product directory if empty
            $productDir = "products/{$product->id}";
            if (Storage::disk('public')->exists($productDir)) {
                // Try to delete directory recursively
                $files = Storage::disk('public')->allFiles($productDir);
                foreach ($files as $file) {
                    Storage::disk('public')->delete($file);
                }
                Storage::disk('public')->deleteDirectory($productDir);
            }

            // Delete product (tags will be auto-deleted due to cascade in pivot table)
            $product->delete();

            return response()->json([
                'message' => 'Product deleted successfully',
            ], 200);
        } catch (\Exception $e) {
            // Log::error("Product deletion failed: " . $e->getMessage());
            return response()->json([
                'error' => 'Failed to delete product',
            ], 500);
        }
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'item_code' => 'required|string|unique:products|max:50',
        'name' => 'required|string|unique:products|max:255',
        'category_id' => 'required|integer|exists:categories,id',
        'custom_rental_fee' => 'nullable|numeric|min:0',
        'custom_security_deposit' => 'nullable|numeric|min:0',
        'status' => 'required|in:available,rented,maintenance,retired',
        'description' => 'nullable|string',
        'specifics' => 'nullable|array',
        'specifics.*' => 'nullable|string',
        'tag_ids' => 'nullable|array',
        'tag_ids.*' => 'nullable|integer|exists:tags,id',
        'is_active' => 'nullable|in:0,1',
        'images' => 'nullable|array',
        'images.*.file' => 'nullable|image|max:10240',
        'images.*.label' => 'nullable|string|max:255',
        'images.*.is_primary' => 'nullable|in:0,1',
    ]);

    // Prepare specifics
    $specifics = array_filter($validated['specifics'] ?? [], function ($value) {
        return !is_null($value) && $value !== '';
    });

    $tagIds = $validated['tag_ids'] ?? [];

    unset($validated['specifics'], $validated['images'], $validated['tag_ids']);

    $validated['specifics'] = $specifics;

    // Proper casting (SAFE)
    $validated['category_id'] = (int) $validated['category_id'];
    $validated['custom_rental_fee'] = isset($validated['custom_rental_fee'])
        ? (float) $validated['custom_rental_fee']
        : null;

    $validated['custom_security_deposit'] = isset($validated['custom_security_deposit'])
        ? (float) $validated['custom_security_deposit']
        : null;

    $validated['is_active'] = isset($validated['is_active'])
        ? (bool) $validated['is_active']
        : true;

    // Get image files from request - handles nested array structure from FormData
    $imageFiles = $request->file('images') ?? [];

    try {
        $product = Product::create($validated);

        if (!empty($tagIds)) {
            $product->tags()->attach($tagIds);
        }

        if (!empty($imageFiles)) {
            foreach ($imageFiles as $index => $imageData) {
                // Handle nested array structure from FormData (images[0][file], etc)
                $file = is_array($imageData) ? ($imageData['file'] ?? null) : $imageData;

                if ($file && $file->isValid()) {
                    try {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                        $filePath = $file->storeAs(
                            "products/{$product->id}",
                            $filename,
                            'public'
                        );

                        $thumbnailPath = $this->createThumbnail(
                            storage_path("app/public/{$filePath}"),
                            $product->id,
                            $filename
                        );

                        // Get label and is_primary from nested array if available
                        $label = is_array($imageData) ? ($imageData['label'] ?? null) : null;
                        $isPrimaryValue = is_array($imageData) ? ($imageData['is_primary'] ?? 0) : 0;

                        // Convert to boolean - handle string "0" and "1" from FormData
                        $isPrimary = ($index === 0) || ($isPrimaryValue == 1);

                        $product->images()->create([
                            'file_path' => $filePath,
                            'thumbnail_path' => $thumbnailPath,
                            'is_primary' => (bool) $isPrimary,
                            'label' => $label,
                            'sort_order' => $index,
                        ]);
                    } catch (\Exception $e) {
                        \Log::error("Failed to save product image: " . $e->getMessage());
                        // Continue with product creation even if image fails
                    }
                }
            }
        }

        $product->load(['category', 'images', 'primaryImage', 'tags']);

        return response()->json([
            'product' => $product,
            'message' => 'Product created successfully',
        ], 201);

    } catch (\Exception $e) {
        \Log::error("Product creation failed: " . $e->getMessage());
        throw $e;
    }
}

    /**
     * Create a thumbnail for the product image
     *
     * @param string $imagePath Full path to the original image
     * @param int $productId Product ID for storage path
     * @param string $filename Filename for thumbnail
     * @return string|null Path to saved thumbnail or null if creation fails
     */
    private function createThumbnail($imagePath, $productId, $filename)
    {
        try {
            $maxWidth = 200;
            $maxHeight = 200;

            // Get image info
            $imageInfo = @getimagesize($imagePath);
            if (!$imageInfo) {
                return null;
            }

            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];
            $mimeType = $imageInfo['mime'];

            // Create image resource based on type
            $image = null;
            switch ($mimeType) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($imagePath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($imagePath);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($imagePath);
                    break;
                case 'image/webp':
                    $image = imagecreatefromwebp($imagePath);
                    break;
                default:
                    return null;
            }

            if (!$image) {
                return null;
            }

            // Calculate new dimensions (maintain aspect ratio)
            $ratio = $originalWidth / $originalHeight;
            if ($ratio > 1) {
                $newWidth = $maxWidth;
                $newHeight = (int)($maxWidth / $ratio);
            } else {
                $newHeight = $maxHeight;
                $newWidth = (int)($maxHeight * $ratio);
            }

            // Create thumbnail
            $thumbnail = imagecreatetruecolor($newWidth, $newHeight);

            // Handle transparency for PNG
            if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
                imagecolortransparent($thumbnail, imagecolorallocatealpha($thumbnail, 0, 0, 0, 127));
                imagealphablending($thumbnail, false);
                imagesavealpha($thumbnail, true);
            }

            // Resize image
            imagecopyresampled(
                $thumbnail, $image,
                0, 0, 0, 0,
                $newWidth, $newHeight,
                $originalWidth, $originalHeight
            );

            // Prepare storage path
            $thumbnailsDir = storage_path("app/public/products/{$productId}/thumbnails");
            if (!is_dir($thumbnailsDir)) {
                mkdir($thumbnailsDir, 0755, true);
            }

            $thumbnailPath = "{$thumbnailsDir}/{$filename}";

            // Save thumbnail based on original type
            $success = false;
            switch ($mimeType) {
                case 'image/jpeg':
                    $success = imagejpeg($thumbnail, $thumbnailPath, 85);
                    break;
                case 'image/png':
                    $success = imagepng($thumbnail, $thumbnailPath, 8);
                    break;
                case 'image/gif':
                    $success = imagegif($thumbnail, $thumbnailPath);
                    break;
                case 'image/webp':
                    $success = imagewebp($thumbnail, $thumbnailPath, 85);
                    break;
            }

            // Clean up resources
            imagedestroy($image);
            imagedestroy($thumbnail);

            if ($success) {
                // Return public path relative to storage
                return "products/{$productId}/thumbnails/{$filename}";
            }

            return null;
        } catch (\Exception $e) {
            \Log::error("Thumbnail creation failed: " . $e->getMessage());
            return null;
        }
    }
}

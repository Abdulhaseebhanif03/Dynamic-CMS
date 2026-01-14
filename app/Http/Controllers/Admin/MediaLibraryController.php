<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class MediaLibraryController extends Controller
{
    public function index()
    {
        $media = $this->getMediaFiles();
        return view('admin.media-library', compact('media'));
    }

    /**
     * Return media files as JSON for AJAX requests
     */
    public function getJson()
    {
        $media = $this->getMediaFiles();

        // Filter only image files for the page builder
        $images = array_filter($media, function($item) {
            return in_array($item['type'], ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
        });

        return response()->json([
            'success' => true,
            'media' => array_values($images)
        ]);
    }

    /**
     * Return simple list of image paths for content manager media browser
     */
    public function listImages()
    {
        $media = $this->getMediaFiles();

        // Filter only image files and return just paths
        $images = [];
        foreach ($media as $item) {
            if (in_array($item['type'], ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'])) {
                $images[] = $item['path'];
            }
        }

        return response()->json([
            'success' => true,
            'images' => $images
        ]);
    }

    /**
     * Upload single file via AJAX for content manager
     */
    public function uploadSingle(Request $request)
    {
        try {
            // Accept both 'file' and 'image' field names
            $fieldName = $request->hasFile('file') ? 'file' : ($request->hasFile('image') ? 'image' : null);

            if (!$fieldName) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file uploaded'
                ], 400);
            }

            $request->validate([
                $fieldName => 'required|file|mimes:jpg,jpeg,png,gif,svg,webp|max:5120'
            ]);

            $file = $request->file($fieldName);

            // Get optional folder parameter for organizing uploads
            $folder = $request->input('folder', 'uploads');
            $folder = preg_replace('/[^a-zA-Z0-9\-_\/]/', '', $folder); // Sanitize folder name

            // Generate unique filename
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $file->getClientOriginalName());

            // Save directly to public/storage folder (bypasses symlink issues on Windows)
            $targetDir = public_path('storage/' . $folder);
            if (!File::isDirectory($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }

            $file->move($targetDir, $filename);

            // Also save to storage/app/public for consistency
            $storageDir = storage_path('app/public/' . $folder);
            if (!File::isDirectory($storageDir)) {
                File::makeDirectory($storageDir, 0755, true);
            }
            // Copy file to storage location as well
            File::copy($targetDir . '/' . $filename, $storageDir . '/' . $filename);

            return response()->json([
                'success' => true,
                'path' => 'storage/' . $folder . '/' . $filename,
                'message' => 'File uploaded successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:jpg,jpeg,png,gif,svg,webp,mp4,pdf|max:10240'
        ]);

        $uploadedCount = 0;

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('uploads', 'public');
                $uploadedCount++;
            }
        }

        return redirect()->back()->with('success', "{$uploadedCount} file(s) uploaded successfully!");
    }

    public function delete(Request $request)
    {
        $path = $request->input('path');

        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'File not found']);
    }

    protected function getMediaFiles()
    {
        $media = [];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp', 'mp4', 'pdf', 'ico'];

        // Scan storage/app/public/uploads
        $uploadPath = storage_path('app/public/uploads');
        if (!File::isDirectory($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }
        $media = array_merge($media, $this->scanDirectory($uploadPath, 'storage/uploads', $allowedExtensions));

        // Scan storage/app/public/logos
        $logosPath = storage_path('app/public/logos');
        if (File::isDirectory($logosPath)) {
            $media = array_merge($media, $this->scanDirectory($logosPath, 'storage/logos', $allowedExtensions));
        }

        // Scan public/assets/img folder
        $assetsImgPath = public_path('assets/img');
        if (File::isDirectory($assetsImgPath)) {
            $media = array_merge($media, $this->scanDirectory($assetsImgPath, 'assets/img', $allowedExtensions));
        }

        // Scan public/assets/images folder
        $assetsImagesPath = public_path('assets/images');
        if (File::isDirectory($assetsImagesPath)) {
            $media = array_merge($media, $this->scanDirectory($assetsImagesPath, 'assets/images', $allowedExtensions));
        }

        // Sort by modified date (newest first)
        usort($media, function($a, $b) {
            return strtotime($b['modified']) - strtotime($a['modified']);
        });

        return $media;
    }

    protected function scanDirectory($directory, $urlPrefix, $allowedExtensions)
    {
        $media = [];

        if (!File::isDirectory($directory)) {
            return $media;
        }

        $files = File::allFiles($directory);

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            if (!in_array($extension, $allowedExtensions)) {
                continue;
            }

            $relativePath = str_replace($directory . DIRECTORY_SEPARATOR, '', $file->getPathname());
            $relativePath = str_replace('\\', '/', $relativePath);

            $media[] = [
                'name' => $file->getFilename(),
                'path' => $urlPrefix . '/' . $relativePath,
                'url' => asset($urlPrefix . '/' . $relativePath),
                'size' => $this->formatBytes($file->getSize()),
                'type' => $extension,
                'modified' => date('Y-m-d H:i', $file->getMTime()),
                'folder' => dirname($urlPrefix . '/' . $relativePath),
            ];
        }

        return $media;
    }

    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        return round($bytes / pow(1024, $pow), $precision) . ' ' . $units[$pow];
    }
}

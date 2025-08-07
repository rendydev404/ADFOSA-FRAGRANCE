<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager;
use Intervention\Image\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ImageService
{
    protected $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(['driver' => 'gd']);
    }

    public function optimize(UploadedFile $file, string $path, array $sizes = []): string
    {
        try {
            Log::info('Starting image optimization for: ' . $file->getClientOriginalName());
            
            if (!$file->isValid()) {
                throw new \Exception('Invalid uploaded file.');
            }

            $image = $this->manager->make($file);
            $extension = $file->getClientOriginalExtension();
            $filename = uniqid() . '.' . $extension;
            $fullPath = $path . '/' . $filename;

            // Convert PNG to WebP for better compression
            if ($extension === 'png') {
                $extension = 'webp';
                $filename = uniqid() . '.webp';
                $fullPath = $path . '/' . $filename;
            }

            // Optimize original image
            if ($image->width() > 2048) {
                $image->resize(2048, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
                Log::info('Image resized to max width 2048px');
            }

            // Set quality based on file size
            $quality = $this->calculateQuality($image);
            Log::info('Image quality set to: ' . $quality);

            // Ensure directory exists
            $directory = 'public/' . $path;
            if (!Storage::exists($directory)) {
                Storage::makeDirectory($directory);
                Log::info('Created directory: ' . $directory);
            }

            // Save optimized image
            Storage::put(
                $directory . '/' . $filename,
                $image->encode($extension, $quality)->getEncoded()
            );

            // Generate thumbnails if sizes provided
            if (!empty($sizes)) {
                foreach ($sizes as $size) {
                    try {
                        $thumbnail = $this->manager->make($file);
                        $thumbnail->fit($size['width'], $size['height']);
                        
                        $thumbnailFilename = $size['width'] . 'x' . $size['height'] . '_' . $filename;
                        Storage::put(
                            $directory . '/' . $thumbnailFilename,
                            $thumbnail->encode($extension, $quality)->getEncoded()
                        );
                        
                        Log::info('Generated thumbnail: ' . $thumbnailFilename);
                    } catch (\Exception $e) {
                        Log::warning('Failed to create thumbnail: ' . $e->getMessage());
                    }
                }
            }

            Log::info('Image optimization completed successfully');
            return $path . '/' . $filename;

        } catch (\Exception $e) {
            Log::error('Image optimization failed: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function calculateQuality($image): int
    {
        try {
            $size = strlen($image->encode()->getEncoded());
            
            if ($size > 2097152) { // > 2MB
                return 60;
            } elseif ($size > 1048576) { // > 1MB
                return 75;
            } elseif ($size > 524288) { // > 512KB
                return 85;
            }
            
            return 90;
        } catch (\Exception $e) {
            Log::warning('Failed to calculate quality, using default: ' . $e->getMessage());
            return 80;
        }
    }
}
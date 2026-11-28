<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class ConvertImagesToWebp extends Command
{
    protected $signature = 'images:convert-webp {--keep-originals : Keep the source JPG, JPEG, and PNG files}';

    protected $description = 'Convert public images to WebP, resizing widths above 2000 pixels';

    public function handle(): int
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            $this->error('The GD extension with WebP support is required.');

            return self::FAILURE;
        }

        $root = public_path('images');
        if (! is_dir($root)) {
            $this->error("Image directory not found: {$root}");

            return self::FAILURE;
        }

        $converted = 0;
        $skipped = 0;
        $failed = 0;
        $sourceBytes = 0;
        $webpBytes = 0;
        $keepOriginals = (bool) $this->option('keep-originals');
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if (! $file instanceof SplFileInfo || ! $file->isFile()) {
                continue;
            }

            $extension = strtolower($file->getExtension());
            if (! in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
                continue;
            }

            $sourcePath = $file->getPathname();
            $targetPath = $file->getPath().DIRECTORY_SEPARATOR.$file->getBasename('.'.$file->getExtension()).'.webp';
            $originalSize = $file->getSize();

            if (is_file($targetPath) && $this->isValidWebp($targetPath)) {
                $skipped++;
                $webpBytes += (int) filesize($targetPath);

                if (! $keepOriginals && @unlink($sourcePath)) {
                    $sourceBytes += $originalSize;
                }

                continue;
            }

            $contents = @file_get_contents($sourcePath);
            $image = $contents === false ? false : @imagecreatefromstring($contents);
            unset($contents);

            if ($image === false) {
                $this->warn("Could not decode: {$sourcePath}");
                $failed++;
                continue;
            }

            $width = imagesx($image);
            $height = imagesy($image);
            $output = $image;

            if ($width > 2000) {
                $newWidth = 2000;
                $newHeight = max(1, (int) round($height * ($newWidth / $width)));
                $output = imagecreatetruecolor($newWidth, $newHeight);

                if ($extension === 'png') {
                    imagealphablending($output, false);
                    imagesavealpha($output, true);
                    $transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
                    imagefilledrectangle($output, 0, 0, $newWidth, $newHeight, $transparent);
                }

                imagecopyresampled($output, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            } elseif (! imageistruecolor($output)) {
                // GD cannot encode palette based images as WebP. Convert the
                // palette first while retaining any indexed transparency.
                imagepalettetotruecolor($output);
            }

            if ($extension === 'png') {
                imagealphablending($output, false);
                imagesavealpha($output, true);
            }

            $written = @imagewebp($output, $targetPath, 82);

            if ($output !== $image) {
                imagedestroy($output);
            }
            imagedestroy($image);

            if (! $written || ! $this->isValidWebp($targetPath)) {
                @unlink($targetPath);
                $this->warn("WebP validation failed: {$sourcePath}");
                $failed++;
                continue;
            }

            $converted++;
            $webpBytes += (int) filesize($targetPath);

            if (! $keepOriginals && @unlink($sourcePath)) {
                $sourceBytes += $originalSize;
            }
        }

        $this->newLine();
        $this->info("Converted: {$converted}; already valid: {$skipped}; failed: {$failed}");
        $this->line('Source bytes removed: '.number_format($sourceBytes).' bytes');
        $this->line('WebP bytes present: '.number_format($webpBytes).' bytes');

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function isValidWebp(string $path): bool
    {
        if (! is_file($path) || filesize($path) <= 0) {
            return false;
        }

        $imageInfo = @getimagesize($path);

        return is_array($imageInfo) && ($imageInfo[2] ?? null) === IMAGETYPE_WEBP;
    }
}

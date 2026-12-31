<?php

namespace Modules\SaasPanel\Console\Commands;

use Illuminate\Console\Command;
use Modules\SaasPanel\Support\TemplateCatalog;

/**
 * Generate small gallery thumbnails for every template in the catalog.
 *
 * The published template screenshots are full-page captures (often 1280 px wide
 * and 5,000-12,000 px tall, ~0.5-1 MB each). Shipping 50+ of those to the
 * public template gallery makes cards paint blank for seconds on a phone. This
 * writes a 640 px-wide, top-cropped JPEG per template into
 * public/userfiles/template-previews/thumbs/, which TemplateCatalog::thumbUrl()
 * prefers. Templates without a thumb simply keep using the full screenshot, so
 * the command is optional and safe to re-run (e.g. after adding templates).
 *
 * Examples:
 *   php artisan saas:template-thumbs
 *   php artisan saas:template-thumbs --force
 */
class BuildTemplateThumbsCommand extends Command
{
    protected $signature = 'saas:template-thumbs {--force : Rebuild thumbs that already exist}';

    protected $description = 'Generate lightweight gallery thumbnails for the SaaS template catalog';

    private const WIDTH = 640;

    /** Keep some page depth so the gallery hover-scroll still has room to move. */
    private const MAX_HEIGHT = 1200;

    public function handle(): int
    {
        if (! function_exists('imagecreatefromjpeg')) {
            $this->error('The GD extension is required.');

            return self::FAILURE;
        }

        @ini_set('memory_limit', '768M');

        $dir = public_path(TemplateCatalog::THUMB_DIR);
        if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
            $this->error('Cannot create ' . $dir);

            return self::FAILURE;
        }

        $built = $skipped = $failed = 0;

        foreach (array_keys(TemplateCatalog::all()) as $key) {
            $source = TemplateCatalog::previewUrl($key);
            if ($source === null) {
                continue;
            }

            $sourcePath = public_path(ltrim($source, '/'));
            $target = $dir . '/' . strtolower($key) . '.jpg';

            if (! $this->option('force') && is_file($target) && filemtime($target) >= filemtime($sourcePath)) {
                $skipped++;
                continue;
            }

            if ($this->makeThumb($sourcePath, $target)) {
                $built++;
            } else {
                $failed++;
                $this->warn('Could not build a thumbnail for ' . $key);
            }
        }

        $this->info("Thumbnails: {$built} built, {$skipped} up to date, {$failed} failed.");

        return self::SUCCESS;
    }

    private function makeThumb(string $sourcePath, string $target): bool
    {
        $info = @getimagesize($sourcePath);
        if (! $info) {
            return false;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            default => false,
        };
        if (! $src) {
            return false;
        }

        [$w, $h] = $info;
        $newW = min(self::WIDTH, $w);
        $scale = $newW / $w;
        $newH = (int) min(self::MAX_HEIGHT, max(1, round($h * $scale)));
        // Source rows that map onto the (possibly cropped) thumbnail height.
        $srcH = (int) min($h, round($newH / $scale));

        $dst = imagecreatetruecolor($newW, $newH);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $w, $srcH);
        imageinterlace($dst, true);

        $ok = imagejpeg($dst, $target, 80);
        imagedestroy($src);
        imagedestroy($dst);

        return $ok;
    }
}

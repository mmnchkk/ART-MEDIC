<?php

namespace App\Console\Commands;

use App\Services\ImageOptimizerService;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class OptimizeImagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize {--path= : Specific folder or file in storage/app/public} {--max=1920 : Max dimension (px)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress and resize oversized images in storage/app/public for faster mobile and web loading';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $maxDimension = (int) $this->option('max');
        $specificPath = $this->option('path');

        $baseDir = storage_path('app/public');
        if ($specificPath) {
            $target = str_starts_with($specificPath, '/') ? $specificPath : $baseDir . '/' . ltrim($specificPath, '/');
        } else {
            $target = $baseDir;
        }

        if (!file_exists($target)) {
            $this->error("Target path does not exist: {$target}");
            return 1;
        }

        $files = [];
        if (is_file($target)) {
            $files[] = $target;
        } else {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($target, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $item) {
                if ($item->isFile()) {
                    $ext = strtolower($item->getExtension());
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $files[] = $item->getPathname();
                    }
                }
            }
        }

        $total = count($files);
        if ($total === 0) {
            $this->info('No images found to optimize.');
            return 0;
        }

        $this->info("Found {$total} image(s). Starting optimization (max dimension: {$maxDimension}px)...");

        $processed = 0;
        $savedBytes = 0;
        $totalOriginalBytes = 0;

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        foreach ($files as $filePath) {
            $origSize = filesize($filePath);
            $totalOriginalBytes += $origSize;

            if (ImageOptimizerService::optimizeFile($filePath, null, $maxDimension)) {
                clearstatcache(true, $filePath);
                $newSize = filesize($filePath);
                if ($newSize < $origSize) {
                    $savedBytes += ($origSize - $newSize);
                    $processed++;
                }
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $savedMB = round($savedBytes / 1024 / 1024, 2);
        $totalMB = round($totalOriginalBytes / 1024 / 1024, 2);
        $percent = $totalOriginalBytes > 0 ? round(($savedBytes / $totalOriginalBytes) * 100, 1) : 0;

        $this->info("Optimization completed!");
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total images scanned', $total],
                ['Images compressed / resized', $processed],
                ['Original size', "{$totalMB} MB"],
                ['Storage space saved', "{$savedMB} MB ({$percent}%)"],
                ['New total size', round(($totalOriginalBytes - $savedBytes) / 1024 / 1024, 2) . ' MB'],
            ]
        );

        return 0;
    }
}

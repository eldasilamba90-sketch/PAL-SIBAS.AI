<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessAutoLabelBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 600;

    public function __construct(
        public array $imageKeys,
        public string $imagesDir,
        public string $annotationsPath
    ) {}

    public function handle(): void
    {
        if (empty($this->imageKeys)) {
            return;
        }

        $fullPaths = [];
        $pathToKey = [];
        foreach ($this->imageKeys as $relKey) {
            $full = rtrim($this->imagesDir, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relKey);
            if (file_exists($full)) {
                $fullPaths[] = $full;
                $pathToKey[str_replace('\\', '/', $full)] = $relKey;
            }
        }

        if (empty($fullPaths)) {
            return;
        }

        $listFile = storage_path('app/auto_label_queue_' . uniqid() . '.json');
        file_put_contents($listFile, json_encode($fullPaths, JSON_UNESCAPED_SLASHES));

        $pythonPath = env('PYTHON_BINARY');
        if (empty($pythonPath)) {
            $pythonPath = PHP_OS_FAMILY === 'Windows'
                ? (file_exists('C:\\Program Files\\Python313\\python.exe') ? 'C:\\Program Files\\Python313\\python.exe' : 'py -3.13')
                : 'python3';
        }
        $scriptPath = base_path('scripts/auto_label_batch.py');
        $cmd = '"' . $pythonPath . '" "' . $scriptPath . '" --file-list "' . $listFile . '" 2>&1';
        $output = @shell_exec($cmd);
        @unlink($listFile);

        $jsonStart = strpos((string) $output, '{');
        $jsonEnd = strrpos((string) $output, '}');
        $parsed = ($jsonStart !== false && $jsonEnd !== false)
            ? json_decode(substr((string) $output, $jsonStart, $jsonEnd - $jsonStart + 1), true)
            : null;

        if (!$parsed || empty($parsed['results'])) {
            return;
        }

        $annotations = file_exists($this->annotationsPath)
            ? (json_decode(file_get_contents($this->annotationsPath), true) ?? [])
            : [];

        foreach ($parsed['results'] as $item) {
            $norm = str_replace('\\', '/', $item['path'] ?? '');
            $key = $pathToKey[$norm] ?? null;
            if (!$key || !isset($annotations[$key])) {
                continue;
            }
            $conf = (float) ($item['confidence'] ?? 0);
            $needsReview = $conf < 80.0;
            $annotations[$key]['label'] = $item['label'] ?? $annotations[$key]['label'];
            $annotations[$key]['confidence'] = $conf;
            $annotations[$key]['needs_review'] = $needsReview;
            $annotations[$key]['status'] = $needsReview ? 'needs_review' : 'auto_labeled';
            $annotations[$key]['auto_reason'] = $item['reason'] ?? '';
            $annotations[$key]['updated_at'] = date('Y-m-d H:i:s');
        }

        file_put_contents($this->annotationsPath, json_encode($annotations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

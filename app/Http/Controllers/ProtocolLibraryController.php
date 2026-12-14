<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProtocolLibraryController extends Controller
{
    protected string $protocolPath;

    public function __construct()
    {
        $this->protocolPath = config('iot.protocol_path', storage_path('app/private/protocols'));
    }

    public function index()
    {
        $files = $this->getAvailableProtocols();
        return view('library.index', compact('files'));
    }

    public function show(string $slug)
    {
        $files = $this->getAvailableProtocols();
        $target = collect($files)->firstWhere('slug', $slug);

        if (!$target) {
            abort(404, 'Protokol tidak ditemukan.');
        }

        $markdownContent = File::get($target['path']);

        // Convert markdown to HTML using Laravel's built-in CommonMark driver
        $htmlContent = Str::markdown($markdownContent, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('library.show', compact('target', 'htmlContent', 'files'));
    }

    protected function getAvailableProtocols(): array
    {
        if (!File::isDirectory($this->protocolPath)) {
            return [];
        }

        $files = File::files($this->protocolPath);
        $protocols = [];

        foreach ($files as $file) {
            if ($file->isLink() || $file->getExtension() !== 'md') {
                continue;
            }

            $filename = $file->getFilename();
            $slug = Str::slug(Str::replaceLast('.md', '', $filename));

            // Clean up name for display
            $displayName = Str::replaceLast('.md', '', $filename);
            $displayName = str_replace('_', ' ', $displayName);
            $words = explode(' ', $displayName);
            foreach ($words as &$word) {
                if (in_array(strtoupper($word), ['BEP', 'SOP', 'GL900', 'QC', 'TOC', 'ML'])) {
                    $word = strtoupper($word);
                } else {
                    $word = ucfirst($word);
                }
            }
            $displayName = implode(' ', $words);

            
            // Map short custom descriptions
            $description = 'User-provided experiment protocol.';

            $protocols[] = [
                'filename' => $filename,
                'slug' => $slug,
                'display_name' => $displayName,
                'description' => $description,
                'path' => $file->getRealPath(),
                'size' => round($file->getSize() / 1024, 1) . ' KB',
            ];
        }

        return $protocols;
    }
}

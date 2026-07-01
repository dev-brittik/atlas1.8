<?php

namespace App\Services;

use DOMDocument;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class Html
{
    public static function uploadDomImg($path, $HTML)
    {
        if (! $HTML) {
            return null;
        }

        $directory = public_path("upload/{$path}");

        // editor images upload dir
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        // process editor images and upload
        $content = $HTML;
        $dom     = new DOMDocument();
        $dom->loadHTML($content);
        $images = $dom->getElementsByTagName('img');

        foreach ($images as $image) {
            // Check if the src attribute contains base64 data
            $src = $image->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                $mime      = explode(';', $src)[0];
                $extension = explode('/', $mime)[1];

                if ($extension === 'svg+xml') {
                    $extension = 'svg';
                }

                // Extract base64 data and validate
                $data = base64_decode(explode(',', $src)[1]);
                if ($data === false) {
                    abort(422, 'Invalid image data');
                }

                $imgName = "upload/{$path}/" . Str::random(20) . ".{$extension}";
                file_put_contents(public_path($imgName), $data);

                $image->removeAttribute('src');
                $image->setAttribute('src', asset($imgName));
            }
        }
        $content = $dom->saveHTML();

        return $content;
    }

    public static function processEditorContent($HTML, $path, $addHeadingIds = false)
    {
        if (! $HTML) {
            return null;
        }

        $directory = public_path("upload/{$path}");

        // create directory if not exists
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML(mb_convert_encoding($HTML, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        // process images
        $images = $dom->getElementsByTagName('img');
        foreach ($images as $image) {
            $src = $image->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                $mime      = explode(';', $src)[0];
                $extension = explode('/', $mime)[1];

                if ($extension === 'svg+xml') {
                    $extension = 'svg';
                }

                $data = base64_decode(explode(',', $src)[1]);
                if ($data === false) {
                    abort(422, 'Invalid image data');
                }

                $imgName = "upload/{$path}/" . Str::random(20) . ".{$extension}";
                file_put_contents(public_path($imgName), $data);

                $image->removeAttribute('src');
                $image->setAttribute('src', asset($imgName));
            }
        }

        // add heading ids
        if ($addHeadingIds) {
            foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $tag) {
                $headings = $dom->getElementsByTagName($tag);
                foreach ($headings as $heading) {
                    if (! $heading->hasAttribute('id')) {
                        $id = Str::slug(trim($heading->textContent));
                        $heading->setAttribute('id', $id);
                    }
                }
            }
        }

        return $dom->saveHTML();
    }

    public static function getHeadingIds($HTML)
    {
        if (! $HTML) {
            return [];
        }

        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML(mb_convert_encoding($HTML, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $headingIds = [];

        foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $tag) {
            $headings = $dom->getElementsByTagName($tag);
            foreach ($headings as $heading) {
                if ($heading->hasAttribute('id')) {
                    $id   = trim($heading->getAttribute('id'), '\"');
                    $text = trim(preg_replace("/\r|\n/", "", strip_tags($heading->textContent)));
                    $text = str_replace('\r', '', $text);
                    $text = str_replace('\n', '', $text);

                    $headingIds[] = ['id' => "#{$id}", 'text' => $text];
                }
            }
        }

        return $headingIds;
    }

    public static function fixImgPath($html)
    {
        if (! $html) {
            return null;
        }

        $dom = new DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');

        foreach ($images as $img) {
            $src = $img->getAttribute('src');

            if (! empty($src)) {
                $filename = basename($src);
                $filePath = self::searchFileInAssets($filename);

                if ($filePath) {
                    $relativePath = str_replace(public_path(), '', $filePath);
                    $relativePath = ltrim(str_replace('\\', '/', $relativePath), '/');

                    $img->setAttribute('src', asset($relativePath));
                }
            }
        }

        return $dom->saveHTML();
    }

    private static function searchFileInAssets($filename)
    {
        $directory = public_path('assets');

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getFilename() === $filename) {
                return $file->getPathname();
            }
        }

        return null;
    }

    public static function updateDocImgPath($html)
    {
        if (! $html) {
            return null;
        }

        $dom = new DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');

        $path = [];
        foreach ($images as $img) {
            $src = $img->getAttribute('src');

            if (! empty($src)) {
                $path_arr = explode('documentation/', $src);

                if (isset($path_arr[1])) {
                    $path = asset("upload/articles/{$path_arr[1]}");
                    $img->setAttribute('src', asset($path));
                }
            }

        }

        return $dom->saveHTML();
    }
}

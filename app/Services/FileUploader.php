<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class FileUploader
{

    public static function upload($file, $path, $width = 1500, $height = 1500)
    {
        if (! $file && ! is_file($file)) {
            return null;
        }

        // upload path
        $upload_path      = "upload/{$path}";
        $full_upload_path = public_path($upload_path);

        if (! is_dir($full_upload_path)) {
            File::makeDirectory($full_upload_path, 0777, true, true);
        }

        $file_name = Str::random(20);
        $extension = $file->extension();
        $file_name = "{$file_name}.{$extension}";

        // supported file extensions
        $video_extensions = ['mp4', 'mov', 'avi', 'wmv', 'flv', 'mkv', 'webm', '3gp', 'mpeg'];
        $image_extensions = ['jpeg', 'jpg', 'png', 'gif', 'bmp', 'svg', 'webp'];
        $doc_extensions   = ['pdf', 'doc', 'docx', 'txt'];

        if (in_array($extension, $image_extensions)) {
            $image_manager = new ImageManager(new Driver());
            $image         = $image_manager->read($file);

            $image->scale(width: $width);
            $image->save("{$full_upload_path}/{$file_name}");

        } elseif (in_array($extension, $doc_extensions)) { // handle doc file uploads
            $file->move(public_path($upload_path), $file_name);
        } elseif (in_array($extension, $video_extensions)) { // handle doc file uploads
            $file->move(public_path($upload_path), $file_name);
        }

        return "{$upload_path}/{$file_name}";
    }
}

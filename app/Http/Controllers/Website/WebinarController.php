<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WebinarController extends Controller
{
    public function index()
    {
        $page_data['webinars'] = Webinar::whereNot('status', 'private')->latest('id')->paginate(9);
        return view('website::webinar.index', $page_data);
    }

    public function play($slug, Request $request)
    {
        if (is_directly_accessed()) {
            return abort(403, get_phrase('Direct access is forbidden'));
        }

        $webinar = Webinar::whereNot('status', 'private')->where('slug', $slug)->firstOrFail();

        if ($webinar->status == 'private') {
            return abort(404, get_phrase('Webinar not found'));
        }

        if ($webinar->publish_date > now() || $webinar->status == 'upcoming') {
            return abort(403, get_phrase('Webinar is not published yet'));
        }

        $videoPath = public_path($webinar->recording_path);

        if (! file_exists($videoPath)) {
            abort(404, 'Webinar recording not found');
        }

        $mimeType = mime_content_type($videoPath);
        $fileSize = filesize($videoPath);
        $start    = 0;
        $end      = $fileSize - 1;

        $headers = [
            'Content-Type'  => $mimeType,
            'Accept-Ranges' => 'bytes',
        ];

        if ($request->headers->has('Range')) {
            preg_match('/bytes=(\d+)-(\d*)/', $request->header('Range'), $matches);

            $start  = intval($matches[1]);
            $end    = isset($matches[2]) && is_numeric($matches[2]) ? intval($matches[2]) : $end;
            $length = $end - $start + 1;

            $headers['Content-Length'] = $length;
            $headers['Content-Range']  = "bytes $start-$end/$fileSize";

            $file = fopen($videoPath, 'rb');
            fseek($file, $start);
            $content = fread($file, $length);
            fclose($file);

            return response($content, 206, $headers);
        }

        $headers['Content-Length'] = $fileSize;
        return response()->file($videoPath, $headers);
    }
}

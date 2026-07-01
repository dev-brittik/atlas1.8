<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Setting;
use App\Models\Timezone;
use App\Services\FileUploader;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index()
    {
        $page_data['settings']   = Setting::pluck('value', 'type')->toArray();
        $page_data['timezones']  = Timezone::get();
        $page_data['currencies'] = Currency::get();

        return view('backend::settings.system_settings.index', $page_data);
    }

    public function update_system_settings(Request $request)
    {
        $type = $request->input('type');

        $rules = [
            'type' => 'required|in:system_info,smtp,social_media,logo',
        ];

        if ($type === 'system_info') {
            $rules = [
                'system_author'      => 'required|string',
                'system_title'       => 'required|string',
                'system_email'       => 'required|email',
                'system_phone'       => 'nullable|string',
                'address'            => 'nullable|string',
                'slogan'             => 'nullable|string',
                'timezone'           => 'required|exists:timezones,id',
                'currency'           => 'required|exists:currencies,id:',
                'currency_position'  => 'required|in:left,left_with_space,right,right_with_space',
                'language_direction' => 'nullable|in:ltr,rtl',
                'device_limitation'  => 'nullable|numeric',
                'footer_text'        => 'nullable|string',
                'footer_link'        => 'nullable|string',
            ];
        } elseif ($type === 'smtp') {
            $rules = [
                'smtp_protocol'   => 'required|string',
                'smtp_encryption' => 'required|string',
                'smtp_host'       => 'required|string',
                'smtp_port'       => 'required|numeric',
                'smtp_user'       => 'required|string',
                'smtp_email'      => 'required|email',
                'smtp_pass'       => 'required|string',
            ];
        } elseif ($type === 'social_media') {
            $rules = [
                'facebook'  => 'nullable|string',
                'twitter'   => 'nullable|string',
                'instagram' => 'nullable|string',
                'whatsapp'  => 'nullable|string',
                'linkedin'  => 'nullable|string',
                'discord'   => 'nullable|string',
                'youtube'   => 'nullable|string',
            ];
        } elseif ($type === 'logo') {
            $rules = [
                'light_logo' => 'nullable|file|mimes:png,jpg,jpeg|max:1024',
                'dark_logo'  => 'nullable|file|mimes:png,jpg,jpeg|max:1024',
                'favicon'    => 'nullable|file|mimes:png,jpg,jpeg|max:1024',
            ];
        }

        $validated = $request->validate($rules);

        if ($type == 'logo') {
            if ($request->hasFile('light_logo')) {
                $validated['light_logo'] = FileUploader::upload($request->light_logo, 'logo');
                remove_file(get_settings('light_logo'));
            }
            if ($request->hasFile('dark_logo')) {
                $validated['dark_logo'] = FileUploader::upload($request->dark_logo, 'logo');
                remove_file(get_settings('dark_logo'));
            }
            if ($request->hasFile('favicon')) {
                $validated['favicon'] = FileUploader::upload($request->favicon, 'favicon');
                remove_file(get_settings('favicon'));
            }
        }

        foreach ($validated as $key => $value) {
            Setting::where('type', $key)->update(['value' => $value]);

            // ---- use this if you add new settings types and comment top line code
            // Setting::updateOrCreate(
            //     ['type' => $key],
            //     ['value' => $value]
            // );
        }

        return redirect()->back()->with('success', get_phrase('Settings has been updated.'));
    }

    public function website_settings()
    {
        return view('backend::settings.website_settings.index');
    }

    public function update_website_settings(Request $request)
    {
        $type = $request->input('type');

        $rules = [
            'type' => 'required|in:policy',
        ];

        if ($type === 'policy') {
            $rules = [
                'policy' => 'required|string|in:terms_of_use,privacy_policy,refund_policy,support_policy',
                'content' => 'nullable|string'
            ];
        }

        $validated = $request->validate($rules);

        Setting::where('type', $validated['policy'])->update(['value' => $validated['content']]);
        return redirect()->back()->with('success', get_phrase('Settings has been updated.'));
    }

    public function temp()
    {
        $page_data['banners']     = DB::table('files')->where('type', 'banner')->get();
        $page_data['screenshots'] = DB::table('files')->where('type', 'screenshot')->get();
        return view('backend::temp.index', $page_data);
    }

    public function temp_update(Request $request)
    {
        $validated = $request->validate([
            'type'    => 'required|string|in:banner,screenshot',
            'files'   => 'required|array',
            'files.*' => 'required|file|mimes:png,jpg,svg,jpeg,webp',
        ]);

        foreach ($validated['files'] as $file) {
            DB::table('files')->insert([
                'name' => FileUploader::upload($file, "application/{$validated['type']}"),
                'type' => $validated['type'],
            ]);
        }

        return redirect()->back()->with('success', "{$validated['type']} has been uploaded.");
    }

    public function temp_delete($id)
    {
        $file = DB::table('files')->where('id', $id)->first();
        remove_file($file->name);
        DB::table('files')->where('id', $id)->delete();

        return redirect()->back()->with('success', "File has been deleted.");
    }
}

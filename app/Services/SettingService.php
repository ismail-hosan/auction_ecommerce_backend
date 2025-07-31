<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class SettingService extends Service
{
    public function adminSettingPage()
    {
        $data['setting'] = SystemSetting::first();

        return view('backend.layout.setting.system-setting')->with($data);
    }

    public function adminSettingUpdate($title, $logo, $favicon, $footer_text, $address, $office_time, $support_number, $code, $phone, $email, $copyright)
    {
        try {
            DB::beginTransaction();
            $setting = SystemSetting::firstOrNew();
            $setting->title = Str::title($title);
            $setting->footer_text = $footer_text;
            $setting->address = $address;
            $setting->office_time = $office_time;
            $setting->support_number = $support_number;
            $setting->phone_code = $code;
            $setting->phone_number = $phone;
            $setting->email = $email;

            if ($logo != null) {
                $path = $this->fileUpload($logo, 'systems/logo/');
                $setting->logo = $path;
            }

            if ($favicon != null) {
                $path = $this->fileUpload($favicon, 'systems/favicon/');
                $setting->favicon = $path;
            }

            $setting->copyright = $copyright;

            $res = $setting->save();

            DB::commit();
            if ($res) {
                return redirect()->back()->with('message', 'Update information successfully');
            }
        } catch (Exception $e) {
            DB::rollback();
            return $e->getMessage();
        }
    }
}

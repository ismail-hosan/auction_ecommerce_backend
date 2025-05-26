<?php
namespace App\Http\Controllers\Web\backend;

use App\Models\SystemSetting;
use App\Services\SettingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminSettingUpdateRequest;

class SettingController extends Controller
{
    public $settingServiceObj;

    public function __construct()
    {
        $this->settingServiceObj = new SettingService();
    }

    public function adminSetting()
    {
        return $this->settingServiceObj->adminSettingPage();
    }

    public function adminSettingUpdate(AdminSettingUpdateRequest $request)
    {
        $title          = $request->input('title');
        $code           = $request->input('phone_code');
        $phone          = $request->input('phone_number');
        $email          = $request->input('email');
        $footer_text    = $request->input('footer_text');
        $address        = $request->input('address');
        $office_time    = $request->input('office_time');
        $support_number = $request->input('support_number');

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
        } else {
            $logo = null;
        }

        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
        } else {
            $favicon = null;
        }

        $copyright = $request->input('copyright');

        return $this->settingServiceObj->adminSettingUpdate($title, $logo, $favicon, $footer_text, $address, $office_time, $support_number, $code, $phone, $email, $copyright);
    }

    /**
     * App made maintanance
     * @return json
     */
    public function systemMaintenance()
    {
        $system = SystemSetting::first();
        if (isset($system)) {
            if ($system->maintenance == 0) {
                $system->maintenance = 1;
            } else {
                $system->maintenance = 0;
            }
            $system->save();
            return response()->json([
                'status'  => true,
                'mode'    => $system->maintenance,
                'message' => 'System Maintanance Mode Updated Successfully',
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Fillup first system setting',
            ]);
        }

    }
}

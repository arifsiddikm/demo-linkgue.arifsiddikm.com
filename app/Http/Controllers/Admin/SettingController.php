<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getMany([
            'app_name', 'app_description', 'admin_email',
            'allow_registration', 'email_verification', 'maintenance_mode',
            'mail_host', 'mail_port', 'mail_from', 'mail_encryption',
        ]);
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name'        => 'nullable|string|max:100',
            'app_description' => 'nullable|string|max:500',
            'admin_email'     => 'nullable|email|max:191',
            'mail_host'       => 'nullable|string|max:191',
            'mail_port'       => 'nullable|integer',
            'mail_from'       => 'nullable|email|max:191',
            'mail_encryption' => 'nullable|in:ssl,tls,none',
        ]);

        // Save text settings
        $textKeys = ['app_name','app_description','admin_email','mail_host','mail_port','mail_from','mail_encryption'];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        // Save checkbox/boolean settings
        $boolKeys = ['allow_registration', 'email_verification', 'maintenance_mode'];
        foreach ($boolKeys as $key) {
            Setting::set($key, $request->has($key) ? '1' : '0');
        }

        // If maintenance mode changed, clear all cache
        \Illuminate\Support\Facades\Artisan::call('cache:clear');

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}

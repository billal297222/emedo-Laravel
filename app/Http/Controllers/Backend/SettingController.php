<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Facades\Artisan;



class SettingController extends Controller
{
    public function index()
    {
        $data['system_settings'] = SystemSetting::first();
        return view('backend.layouts.setting.systemSetting', $data);
    }

    public function update(Request $request)
{
    $validator = Validator::make($request->all(), [
        'system_title' => 'required|string|max:150',
        'system_short_title' => 'nullable|string|max:100',
        'tag_line' => 'nullable|string|max:255',
        'company_name' => 'required|string|max:150',
        'phone_code' => 'required|string|max:5',
        'phone_number' => 'required|string|max:15|regex:/^\d+$/',
        'email' => 'required|email|max:150',
        'copyright' => 'nullable|string|max:500',
        'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'favicon' => 'nullable|image|mimes:ico,png,svg,jpeg,jpg,gif|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', $validator->errors()->first());
    }

    try {
        $setting = SystemSetting::firstOrNew();

        $data = $request->all();
        $data['system_title'] = Str::title($request->system_title);

        // Logo upload
if ($request->hasFile('logo')) {
    if ($setting->logo && file_exists(public_path('logo/' . $setting->logo))) {
        unlink(public_path('logo/' . $setting->logo));
    }

    $logoFile = $request->file('logo');
      // Resize image to 300x300
    // $logoFile=Image::make($logoFile)->resize(300, 300);
    $logoName = uniqid() . '.' . $logoFile->getClientOriginalExtension();


    // Resize and save using Intervention Image
    //   Image::make($logoFile)
    //     ->resize(300, 300)
    //     ->save(public_path('logo/' . $logoName));

    $data['logo'] = $logoName;

    $logoFile->move(public_path('logo'), $logoName);
    $data['logo'] = $logoName;
}

// Favicon upload
if ($request->hasFile('favicon')) {
    if ($setting->favicon && file_exists(public_path('favicon/' . $setting->favicon))) {
        unlink(public_path('favicon/' . $setting->favicon));
    }

    $faviconFile = $request->file('favicon');
    $faviconName = uniqid() . '.' . $faviconFile->getClientOriginalExtension();
    $faviconFile->move(public_path('favicon'), $faviconName);
    $data['favicon'] = $faviconName;
}


        $setting->update($data);

        return redirect()->back()->with('success', 'Settings updated successfully');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
}


    public function admin_index()
    {
        $data['system_settings'] = SystemSetting::first();
        return view('backend.layouts.setting.adminSetting', $data);
    }

 public function admin_update(Request $request)
{
    $validator = Validator::make($request->all(), [
        'admin_title' => 'required|string|max:150',
        'admin_short_title' => 'nullable|string|max:100',
        'admin_copyright_text' => 'nullable|string|max:500',
        'admin_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'admin_favicon' => 'nullable|image|mimes:jpeg,png,jpg,ico,svg|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->with('error', $validator->errors()->first());
    }

    try {
        $setting = SystemSetting::firstOrNew([]);

        $data = $request->only(['admin_title', 'admin_short_title', 'admin_copyright_text']);
        $data['admin_title'] = Str::title($request->admin_title);

         // Admin Logo Upload
        if ($request->hasFile('admin_logo')) {
            if (!empty($setting->admin_logo) && file_exists(public_path($setting->admin_logo))) {
                @unlink(public_path($setting->admin_logo));
            }
            $logoName = uniqid() . '.' . $request->admin_logo->getClientOriginalExtension();
            $request->admin_logo->move(public_path('admin_logo'), $logoName);
            $data['admin_logo'] = 'admin_logo/' . $logoName;
        }
        // === Admin Favicon Upload ===
        if ($request->hasFile('admin_favicon')) {
            if (!empty($setting->admin_favicon) && file_exists(public_path($setting->admin_favicon))) {
                @unlink(public_path($setting->admin_favicon));
            }

            $faviconName = uniqid() . '.' . $request->admin_favicon->getClientOriginalExtension();
            $request->admin_favicon->move(public_path('admin_favicon'), $faviconName);
            $data['admin_favicon'] = 'admin_favicon/' . $faviconName;
        }

        $setting->fill($data)->save();

        return redirect()->back()->with('success', 'Admin settings updated successfully');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}



    public function mail()
    {
        return view('backend.layouts.setting.mail');
    }

     public function mail_store(Request $request){

        $request->validate([
            'mail_mailer' => 'required|string',
            'mail_host' => 'required|string',
            'mail_port' => 'required|string',
            'mail_username' => 'nullable|string',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string',
            'mail_from_address' => 'required|string',
        ]);

        // Get the current .env content
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        // Prepare new values
        $replacements = [
            '/MAIL_MAILER=(.*)\s/'       => 'MAIL_MAILER=' . $request->mail_mailer,
            '/MAIL_HOST=(.*)\s/'         => 'MAIL_HOST=' . $request->mail_host,
            '/MAIL_PORT=(.*)\s/'         => 'MAIL_PORT=' . $request->mail_port,
            '/MAIL_USERNAME=(.*)\s/'     => 'MAIL_USERNAME=' . $request->mail_username,
            '/MAIL_PASSWORD=(.*)\s/'     => 'MAIL_PASSWORD=' . $request->mail_password,
            '/MAIL_ENCRYPTION=(.*)\s/'   => 'MAIL_ENCRYPTION=' . $request->mail_encryption,
            '/MAIL_FROM_ADDRESS=(.*)\s/' => 'MAIL_FROM_ADDRESS=' . $request->mail_from_address,
        ];

        // Replace all values
        foreach ($replacements as $pattern => $replacement) {
            $envContent = preg_replace($pattern, $replacement . "\n", $envContent);
        }

        // Save updated .env
        File::put($envPath, $envContent);

        return redirect()->back()->with('success', 'Mail settings updated successfully.');
    }

    //  public function adIndex()
    // {
    //     // View path updated if needed — adjust if your view path differs
    //     return view('backend.layouts.setting.activeDirectory');
    // }

// public function adUpdate(Request $request)
// {
//     $request->validate([
//         'APP_URL'                  => 'required|string|url',
//         'FRONTEND_URL'             => 'required|string',
//         'SAML2_TEST_IDP_HOST'      => 'required|string',
//         'SAML2_TEST_IDP_ENTITYID'  => 'required|string',
//         'SAML2_TEST_IDP_SSO_URL'   => 'required|string',
//         'SAML2_TEST_IDP_SLO_URL'   => 'required|string',
//         'SAML2_TEST_IDP_X509'      => 'required|string',
//     ]);

//     $envPath = base_path('.env');
//     $envContent = File::exists($envPath) ? File::get($envPath) : '';
//     $envLines = explode("\n", $envContent);

//     $replacements = [
//         'APP_URL'                  => $request->APP_URL,
//         'FRONTEND_URL'             => $request->FRONTEND_URL,
//         'SAML2_TEST_IDP_HOST'      => $request->SAML2_TEST_IDP_HOST,
//         'SAML2_TEST_IDP_ENTITYID'  => $request->SAML2_TEST_IDP_ENTITYID,
//         'SAML2_TEST_IDP_SSO_URL'   => $request->SAML2_TEST_IDP_SSO_URL,
//         'SAML2_TEST_IDP_SLO_URL'   => $request->SAML2_TEST_IDP_SLO_URL,
//         'SAML2_TEST_IDP_X509'      => $request->SAML2_TEST_IDP_X509,
//     ];

//     foreach ($replacements as $key => $value) {
//         // safely escape multi-line or special characters
//         $escapedValue = '"' . str_replace(["\n", '"'], ['\n', '\"'], trim($value)) . '"';
//         $found = false;

//         foreach ($envLines as $i => $line) {
//             if (str_starts_with($line, "{$key}=")) {
//                 $envLines[$i] = "{$key}={$escapedValue}";
//                 $found = true;
//                 break;
//             }
//         }

//         if (! $found) {
//             $envLines[] = "{$key}={$escapedValue}";
//         }
//     }

//     File::put($envPath, implode("\n", $envLines));

//     Artisan::call('config:clear');
//     Artisan::call('cache:clear');
//     Artisan::call('config:cache');

//     return redirect()->route('directory.setting')->with('success', 'SAML & App settings updated successfully.');
// }

// Show settings page and read values from .env
    // Show form with current .env values
    public function adIndex()
    {
        $envPath = base_path('.env');
        $envContent = File::exists($envPath) ? File::get($envPath) : '';

        $keys = [
            'APP_URL',
            'FRONTEND_URL',
            'SAML2_TEST_IDP_HOST',
            'SAML2_TEST_IDP_ENTITYID',
            'SAML2_TEST_IDP_SSO_URL',
            'SAML2_TEST_IDP_SLO_URL',
            'SAML2_TEST_IDP_X509',
        ];

        $envValues = [];
        foreach ($keys as $key) {
            if (preg_match("/^{$key}=(.*)$/m", $envContent, $matches)) {
                $raw = trim($matches[1]);

                // Remove quotes and convert escaped characters
                if (strlen($raw) > 1 && $raw[0] === '"' && $raw[-1] === '"') {
                    $raw = trim($raw, '"');
                    $raw = str_replace(['\n', '\"'], ["\n", '"'], $raw);
                }

                $envValues[$key] = $raw;
            } else {
                $envValues[$key] = '';
            }
        }

        return view('backend.layouts.setting.activeDirectory', compact('envValues'));
    }

    // Update .env values safely
    public function adUpdate(Request $request)
    {
        $request->validate([
            'APP_URL'                  => 'required|string|url',
            'FRONTEND_URL'             => 'required|string',
            'SAML2_TEST_IDP_HOST'      => 'required|string',
            'SAML2_TEST_IDP_ENTITYID'  => 'required|string',
            'SAML2_TEST_IDP_SSO_URL'   => 'required|string',
            'SAML2_TEST_IDP_SLO_URL'   => 'required|string',
            'SAML2_TEST_IDP_X509'      => 'required|string',
        ]);

        $envPath = base_path('.env');
        $envContent = File::exists($envPath) ? File::get($envPath) : '';
        $envLines = $envContent === '' ? [] : explode("\n", $envContent);

        $replacements = [
            'APP_URL'                  => $request->APP_URL,
            'FRONTEND_URL'             => $request->FRONTEND_URL,
            'SAML2_TEST_IDP_HOST'      => $request->SAML2_TEST_IDP_HOST,
            'SAML2_TEST_IDP_ENTITYID'  => $request->SAML2_TEST_IDP_ENTITYID,
            'SAML2_TEST_IDP_SSO_URL'   => $request->SAML2_TEST_IDP_SSO_URL,
            'SAML2_TEST_IDP_SLO_URL'   => $request->SAML2_TEST_IDP_SLO_URL,
            'SAML2_TEST_IDP_X509'      => $request->SAML2_TEST_IDP_X509,
        ];

        $parsedUrl = parse_url($request->APP_URL);
        $replacements['SESSION_DOMAIN'] = $parsedUrl['host'] ?? '';

        foreach ($replacements as $key => $value) {
            // safely escape newlines and quotes
            $escaped = trim($value);
            $escaped = str_replace(["\r\n", "\r", "\n"], '\n', $escaped);
            $escaped = str_replace('"', '\"', $escaped);
            $line = "{$key}=\"{$escaped}\"";

            $found = false;
            foreach ($envLines as $i => $l) {
                if (strpos($l, "{$key}=") === 0) {
                    $envLines[$i] = $line;
                    $found = true;
                    break;
                }
            }

            if (! $found) {
                $envLines[] = $line;
            }
        }

        File::put($envPath, implode("\n", $envLines));

        // Clear and rebuild cache
        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        return redirect()->route('directory.setting')->with('success', 'Active Directory settings updated successfully.');
    }

}




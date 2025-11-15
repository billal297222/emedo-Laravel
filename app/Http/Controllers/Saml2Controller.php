<?php

namespace App\Http\Controllers;
use Aacotroneo\Saml2\Saml2Auth;
use OneLogin\Saml2\Auth as OneLoginAuth;
use Illuminate\Http\Request;
use OneLogin\Saml2\Auth;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\UserApi;







class Saml2Controller extends Controller
{
    protected $saml2Auth;

    public function __construct()
    {
        // Prepare the OneLogin\Saml2\Auth instance with your IdP settings
        $settings = config('saml2_settings'); // or 'saml2/test_idp_settings'

        $oneLoginAuth = new OneLoginAuth($settings);

        // Now create Saml2Auth with the correct argument
        $this->saml2Auth = new Saml2Auth($oneLoginAuth);
    }

    public function login()
    {
        return $this->saml2Auth->login();
    }

// public function acs()
// {
//     $settings = config('saml2_settings');


//     $auth = new Auth($settings);


//     $auth->setStrict(false);
//     $auth->processResponse();
//   //dd($auth);

//     $errors = $auth->getErrors();
//     if (!empty($errors)) {
//         \Log::error('SAML Error: ' . $auth->getLastErrorReason());
//         return response()->json([
//             'status' => 'error',
//             'errors' => $errors,
//             'last_error_reason' => $auth->getLastErrorReason()
//         ]);
//     }



//     $attributes = $auth->getAttributes();


//     $email = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? null;
//     // অথবা $uid = $attributes['uid'][0] ?? null;

//     if (!$email) {
//         return response()->json(['status' => 'error', 'message' => 'No email attribute found']);
//     }

//     // তোমার ইউজার মডেল দিয়ে খুঁজো এবং লগিন করো (Laravel Auth ইউজ করে)
//     $user = \App\Models\User::where('email', $email)->first();
//     if (!$user) {
//         // অটো ক্রিয়েট ইউজার যদি দরকার হয় (JIT provisioning)
//         $user = \App\Models\User::create([
//             'email' => $email,

//             'name' => $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name'][0] ?? 'Unknown',
//             // অন্য অ্যাট্রিবিউটস অ্যাড করো
//             'password' => bcrypt(Str::random(16)),
//         ]);
//     }

//     // লগিন করো
//     \Auth::login($user);
//     session()->put('samlNameId', $auth->getNameId());
// session()->put('samlSessionIndex', $auth->getSessionIndex());
// session()->save();

//     //------------------------------

//     // $data = session([
//     //     'samlNameId' => $auth->getNameId(),
//     //     'samlSessionIndex' => $auth->getSessionIndex(),
//     // ]);

//     $userEmail = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? $auth->getNameId();
//     $userUPN   = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? null;


//      session([
//     'user_email' => $userEmail,
//     'user_upn' => $userUPN,
// ]);

// // 2️⃣ Then check korte paro
// //dd(session('user_email'), session('user_upn'));

//     //--------------------------------



//     // // সাকসেস রিডাইরেক্ট বা JSON
//     // return redirect('')->with('success', 'Logged in via SAML');
//     //  return response()->json(['status' => 'success', 'attributes' => $attributes]);
//     return redirect()->away('https://www.youtube.com/');
// }




    // public function logout()
    // {

    //     $data=$this->saml2Auth;

    //     return $this->saml2Auth->logout();
    // }




//     public function logout()
// {

//     $nameId = session('samlNameId');
//     $sessionIndex = session('samlSessionIndex');

//     if (!$nameId || !$sessionIndex) {

//         \Auth::logout();
//         session()->invalidate();
//         session()->regenerateToken();
//         return redirect('https://www.youtube.com');
//     }

//     try {
//         // This sends SAML logout to IdP with NameID & SessionIndex
//         return $this->saml2Auth->logout(null, [], $nameId, $sessionIndex);
//     } catch (\Exception $e) {
//         \Log::error('SAML Logout Exception: ' . $e->getMessage(), [
//             'trace' => $e->getTraceAsString(),
//         ]);
//         // fallback local logout
//         \Auth::logout();
//         session()->invalidate();
//         session()->regenerateToken();
//         return redirect('https://www.youtube.com');
//     }
// }





    // public function metadata()
    // {
    //     return $this->saml2Auth->metadata();
    // }

    public function metadata()
{
    $saml2Auth = Saml2Auth::getSPMetadata();
    return response($saml2Auth, 200)->header('Content-Type', 'text/xml');
}








    //    extra for acs

public function acs()
{
    $settings = config('saml2_settings');
    $auth = new Auth($settings);

    $auth->setStrict(false);
    $auth->processResponse();

    $errors = $auth->getErrors();
    if (!empty($errors)) {
        \Log::error('SAML Error: ' . $auth->getLastErrorReason());
        return response()->json([
            'status' => 'error',
            'errors' => $errors,
            'last_error_reason' => $auth->getLastErrorReason()
        ]);
    }

    $attributes = $auth->getAttributes();
    $email = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? null;

    if (!$email) {
        return response()->json(['status' => 'error', 'message' => 'No email attribute found']);
    }

   $user = UserApi::where('email', $email)->first();

// User create korte hole (optional)
if (!$user) {
    $user = UserApi::create([
        'email' => $email,
        'name' => $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name'][0] ?? 'Unknown',
        'password' => bcrypt(Str::random(16)),
    ]);
}

// JWT token
$token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);

    \Auth::login($user);

        $userEmail = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? $auth->getNameId();
    $userUPN   = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? null;

    // Session optional (if needed)
    session([
        'user_email' => $email,
        'user_upn' => $email,
    ]);

    // ---------------- JWT Token ----------------
   // $token = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);

    $frontendBaseUrl = config('app.frontend_url', 'http://localhost:3000');
    $redirectUrl = rtrim($frontendBaseUrl, '/') . '/sign-in?token=' . urlencode($token);

    return redirect()->away($redirectUrl);
}







//-------------------------------------------------- 22/9/23
// public function acs()
// {
//     try {
//         $settings = config('saml2_settings');
//         $auth = new Auth($settings);

//         // Allow processing without strict NameID (if ADFS omits it)
//         $auth->setStrict(false);
//         $auth->processResponse();

//         // Check for SAML processing errors
//         $errors = $auth->getErrors();
//         if (!empty($errors)) {
//             \Log::error('SAML Processing Errors: ' . implode(', ', $errors));
//             \Log::error('Last Error Reason: ' . $auth->getLastErrorReason());
//             return response()->json([
//                 'status' => 'error',
//                 'errors' => $errors,
//                 'last_error_reason' => $auth->getLastErrorReason(),
//             ]);
//         }

//         // Retrieve SAML attributes
//         $attributes = $auth->getAttributes();

//         // Extract user email (UPN)
//         $email = $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/upn'][0] ?? null;

//         if (!$email) {
//             \Log::warning('SAML ACS: No email attribute found', ['attributes' => $attributes]);
//             return response()->json(['status' => 'error', 'message' => 'No email attribute found']);
//         }

//         // Create or find the user
//         $userApi = UserApi::firstOrCreate(
//             ['email' => $email],
//             [
//                 'name' => $attributes['http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name'][0] ?? 'Unknown',
//                 'password' => bcrypt(Str::random(16)),
//             ]
//         );

//         // Log the user in
//         \Auth::login($userApi);

//         // Generate JWT token
//         $token = JWTAuth::fromUser($userApi);

//         // Save SAML session info
//         session([
//             'samlNameId' => $auth->getNameId(),
//             'samlSessionIndex' => $auth->getSessionIndex(),
//         ]);

//         dd(session()->all());

//         // Redirect to frontend with token
//         $frontendBaseUrl = config('app.frontend_url', 'http://localhost:3000');
//         $redirectUrl = rtrim($frontendBaseUrl, '/') . '/calendar?token=' . urlencode($token);

//         return redirect()->away($redirectUrl);

//     } catch (\Exception $e) {
//         // ✅ Detailed exception logging
//         \Log::error('SAML ACS Exception: ' . $e->getMessage(), [
//             'trace' => $e->getTraceAsString(),
//             'post' => request()->all(),
//             'session' => session()->all()
//         ]);

//         return response()->json([
//             'status' => 'error',
//             'message' => 'SAML processing failed',
//             'exception' => $e->getMessage(),
//         ]);
//     }
// }



public function logout()
{
    // Logout Laravel session
    \Auth::logout();
    session()->flush();

    // SAML logout
    $auth = new Auth(config('saml2_settings'));
    $frontendUrl = rtrim(config('app.frontend_url'), '/') . '/sign-in';

    // Redirect to SAML logout URL
    return redirect()->away($auth->logout($frontendUrl));
}


public function downloadMetadata()
{
    $domain = rtrim(env('APP_URL', 'https://emedo.com'), '/');

    $metadata = <<<XML
<?xml version="1.0"?>
<EntityDescriptor xmlns="urn:oasis:names:tc:SAML:2.0:metadata" entityID="{$domain}/saml2/metadata">
    <SPSSODescriptor AuthnRequestsSigned="false" WantAssertionsSigned="true" protocolSupportEnumeration="urn:oasis:names:tc:SAML:2.0:protocol">
        <AssertionConsumerService index="1" isDefault="true" Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST" Location="{$domain}/saml2/acs"/>
        <SingleLogoutService Binding="urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect" Location="{$domain}/saml2/logout"/>
        <NameIDFormat>urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress</NameIDFormat>
    </SPSSODescriptor>
</EntityDescriptor>
XML;

    return response($metadata, 200, [
        'Content-Type' => 'application/xml',
        'Content-Disposition' => 'attachment; filename="metadata.xml"',
    ]);
}

}

<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SamlAcsController;
use App\Http\Controllers\Saml2Controller;
use App\Http\Controllers\API\UserAPIController;

use Illuminate\Support\Facades\Redirect;



use Aacotroneo\Saml2\Saml2Auth;


// Route::get('saml2/login', function () {
//     return Saml2Auth::login();
// });

// Route::post('saml2/acs', function () {
//     $errors = Saml2Auth::acs();

//     if (!empty($errors)) {
//         return response()->json(['errors' => $errors], 400);
//     }

//     $user = Saml2Auth::getSaml2User();

//     // Example: login user locally
//     $email = $user->getUserId(); // or $user->getAttributes()['email'][0]
//     $localUser = \App\Models\User::firstOrCreate(['email' => $email], [
//         'name' => $email,
//         'password' => bcrypt(str()->random(16)),
//     ]);

//     auth()->login($localUser);

//     return redirect('/home');
// });

// Route::get('saml2/logout', function () {
//     auth()->logout();
//     return Saml2Auth::logout();
// });

// Route::get('saml2/metadata', function () {
//     $metadata = Saml2Auth::getMetadata();
//     return response($metadata, 200, ['Content-Type' => 'text/xml']);
// });


// Route::get('/', function () {
//     return view('welcome');
// });





Route::prefix('saml2')->group(function () {
    Route::get('/login', [Saml2Controller::class, 'login']);
    Route::post('/acs', [Saml2Controller::class, 'acs']);
    Route::get('/logout', [Saml2Controller::class, 'logout']);
    //Route::get('/metadata.xml', [Saml2Controller::class, 'metadata']);

});



Route::get('/saml2/metadata.xml', function() {
    return response(Saml2::getSPMetadata())->header('Content-Type', 'text/xml');
});


Route::get('/sso/login', function () {
    // Just redirect to the SAML login
    return Redirect::to(url('/saml2/login'));
});



Route::get('/saml2/metadata', [Saml2Controller::class, 'downloadMetadata'])->name('download.metadata');





// Route::get('login/saml', [Saml2Controller::class, 'redirectToProvider']);
// Route::post('login/saml/acs', [Saml2Controller::class, 'handleProviderCallback']);
// Route::get('logout/saml', [Saml2Controller::class, 'logout']);

// routes/web.php
// Route::post('/saml2/test/acsCustom', [SamlAcsController::class, 'handleAcs']);
//Route::post('/saml2/acsCustom', [SamlAcsController::class, 'handleAcs']);

// Route::get('/saml2/login', [Saml2Controller ::class, 'login']);
// Route::get('/saml2/metadata', [Saml2Controller::class, 'metadata']);

// Route::get('/saml2/logout', [Saml2Controller::class, 'logout']);

Route::post('/saml2/test/acsCustom', [SamlAcsController::class, 'handleAcs']); // your custom ACS
Route::get('/saml2/test/hi', [SamlAcsController::class, 'he']); // your custom ACS

// Route::get('/dashboard', function () {
//     return view('backend.layouts.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
require __DIR__.'/backend.php';
 require __DIR__.'/frontend.php';




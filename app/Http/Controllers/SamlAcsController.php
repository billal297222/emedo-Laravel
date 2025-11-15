<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Aacotroneo\Saml2\Facades\Saml2Auth;

class SamlAcsController extends Controller
{
    public function handleAcs(Request $request)
    {
        $settings = Saml2Auth::getSettings(); // Saml2\Settings instance
            $idpData = $settings->getIdPData();   // Array of IdP info
            dd($idpData);
       
        // // Process the SAML response
         $errors = Saml2Auth::acs('test'); // no user handling, just process

        // if (!empty($errors)) {
        //     // Redirect to error page or fallback
        //     return redirect("https://www.facebook.com/");
        // }

        // Successful SAML login → just redirect anywhere
        return redirect("https://e-medo.vercel.app/");
    }
    
     public function he()
    {
        return "Hello! This route is working.";
    }
}

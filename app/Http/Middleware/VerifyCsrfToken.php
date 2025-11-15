<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
   // protected $except = ['saml2/acs'];
  protected $except = [
    'saml2/acs', // exclude this SAML endpoint from CSRF verification
];


}

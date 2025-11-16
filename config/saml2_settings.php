<?php

return [

    'useRoutes' => true,
    'routesPrefix' => 'saml2',
    'routesMiddleware' => ['web'],
    'retrieveParametersFromServer' => true,
    'logoutRoute' => '/',
    'loginRoute' => '/home',
    'errorRoute' => '/',

    'strict' => false,
    'debug' => true,


    'sp' => [
        'entityId' => env('APP_URL') . '/saml2/metadata',

        'assertionConsumerService' => [
            'url' => env('APP_URL') . '/saml2/acs',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        ],

        'singleLogoutService' => [
            'url' => env('APP_URL') . '/saml2/logout',
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified',

        'x509cert'   => file_get_contents(storage_path('saml/sp-public-cert.cer')),
        'privateKey' => file_get_contents(storage_path('saml/sp-private-key.key')),

        'allow_unsecure_http' => true,
    ],


    'idp' => [
        'entityId' => env('SAML2_TEST_IDP_ENTITYID'),

        'singleSignOnService' => [
            'url' => env('SAML2_TEST_IDP_SSO_URL'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'singleLogoutService' => [
            'url' => env('SAML2_TEST_IDP_SLO_URL'),
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        'x509cert' => env('SAML2_TEST_IDP_X509'),
    ],


    'security' => [
        'nameIdEncrypted' => false,
        'authnRequestsSigned' => false,
        'logoutRequestSigned' => false,
        'logoutResponseSigned' => false,
        'signMetadata' => false,
        'wantAssertionsSigned' => false,
        'wantMessagesSigned' => false,
        'wantNameId' => false,
        'wantNameIdEncrypted' => false,
        'requestedAuthnContext' => false,
        'allowRepeatAttributeName' => true,
    ],

];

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
       'entityId' => 'https://emedo.local/saml2/metadata',
'assertionConsumerService' => [
    'url' => 'https://emedo.local/saml2/acs',
    'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
],
'singleLogoutService' => [
    'url' => 'https://emedo.local/saml2/logout',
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
        ],
       'singleLogoutService' => [
          'url' => env('SAML2_TEST_IDP_SLO_URL'),
        // 'url' => 'https://win-obh8dtqmojh.emedo.com/adfs/ls/?wa=wsignout1.0',
        //'url' => 'https://win-obh8dtqmojh.emedo.com/adfs/ls/',   // ✅ ADFS logout URL বসাও
        'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
    ],
        'x509cert' =>env('SAML2_TEST_IDP_X509'),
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

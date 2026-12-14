<?php

/**
 * Core Tech Config File - 0.1.6 - 21 FEB 2020.
 *--------------------------------------------------------------------------- */

// Use a separate form key for each installation.
$formKeyPath = storage_path('whatsjet-form.key');
$formKey = is_readable($formKeyPath) ? file_get_contents($formKeyPath) : false;
$rsa = $formKey ? openssl_pkey_get_private($formKey) : false;
if (!$rsa) {
    throw new RuntimeException('Missing or invalid storage/whatsjet-form.key. See README.md for setup.');
}

return [

    /* Standard Reaction Codes
    ------------------------------------------------------------------------- */

    'reaction_codes' => [
        1 => 'Success',
        2 => 'Error!!',
        3 => 'Validation Error',
        4 => 'Client Side Validation',
        5 => 'Unauthorized Area',
        6 => 'Invalid Access Level',
        7 => 'Invalid Request',
        8 => 'Not Found',
        9 => 'Not Authenticated',
        10 => 'Authenticated',
        11 => 'Access Denied',
        12 => 'Email Sent',
        13 => 'Email Not Send',
        14 => 'No Changes',
        15 => 'Uploading',
        16 => 'Uploading Success',
        17 => 'Uploading Error',
        18 => 'Records Not Exist',
        19 => 'Serverside Unhandled Errors',
        20 => 'Request Token Mismatch',
        21 => 'Redirect', // Data should contains the key redirect_to
        22 => 'Restriction Imposed', // use for any restrictions like subscription restriction etc
        23 => 'Debug',
    ],

    /* Display Date Formats for Moment JS library
    ------------------------------------------------------------------------- */

    'display_date_formats' => [
        1 => 'L',       //moment().format('L');    // 05/20/2015
        2 => 'l',       //moment().format('l');    // 5/20/2015
        3 => 'LL',      //moment().format('LL');   // May 20, 2015
        4 => 'll',      //moment().format('ll');   // May 20, 2015
        5 => 'LLL',     //moment().format('LLL');  // May 20, 2015 3:35 PM
        6 => 'lll',     //moment().format('lll');  // May 20, 2015 3:35 PM
        7 => 'LLLL',    //moment().format('LLLL'); // Wednesday, May 20, 2015 3:35 PM
        8 => 'llll',     //moment().format('llll'); // Wed, May 20, 2015 3:35 PM
    ],

    'form_encryption' => [
        'default_rsa_passphrase' => '',
        'default_rsa_public_key' => trim(openssl_pkey_get_details($rsa)['key']),
        'default_rsa_private_key' => $formKey,
    ],
];

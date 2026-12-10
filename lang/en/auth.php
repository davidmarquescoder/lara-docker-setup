<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
    'inactive' => 'Your account is disabled. Please contact support.',

    'password_change' => [
        'required' => 'You need to change your password before continuing.',
        'success' => 'Password changed successfully.',
    ],

    'social' => [
        'failed' => 'The authorization expired or was already used. Please sign in again.',
        'unavailable' => 'Social sign-in could not be completed right now. Please try again shortly.',
    ],

    'two_factor' => [
        'setup' => 'Scan the QR code with your authenticator app and enter the code.',
        'enabled' => 'Two-factor authentication enabled.',
        'disabled' => 'Two-factor authentication disabled.',
        'recovery_codes' => 'New recovery codes generated.',
        'invalid' => 'Invalid code. Check your authenticator app and try again.',
        'expired' => 'The verification expired. Sign in with e-mail and password again.',
        'already_enabled' => 'Two-factor authentication is already enabled.',
        'not_started' => 'Start the setup again.',
        'not_enabled' => 'Two-factor authentication is not enabled.',
        'social' => 'Google accounts use the 2-step verification of the Google account.',
    ],

    'sessions' => [
        'listed' => 'Active sessions.',
        'revoked' => 'Session ended.',
        'not_found' => 'This session has already ended.',
        'current' => 'To end the current session, sign out.',
    ],

    'delete_account' => [
        'success' => 'Your account was deleted.',
        'confirmation' => 'Type :phrase to confirm.',
        'owner_with_members' => 'You own :company, which has other members. Remove them before deleting your account.',
    ],

];

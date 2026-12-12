<?php

return [
    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again after :seconds seconds.',
    'locked' => 'Your account has been locked. Please contact an administrator.',

    'ui' => [
        'login' => [
            'page_title' => 'Log In',
            'heading' => 'Welcome back 👋',
            'description' => 'Log in to continue your learning journey.',
            'email' => 'Email',
            'password' => 'Password',
            'email_placeholder' => 'you@email.com',
            'password_placeholder' => '••••••••',
            'forgot_password' => 'Forgot password?',
            'remember' => 'Remember me',
            'submit' => 'Log In',
            'no_account' => 'Don\'t have an account?',
            'register' => 'Sign up for free',
            'google' => 'Log in with Google',
            'demo_title' => 'Demo accounts (password: password)',
            'demo_roles' => [
                'admin' => 'Administrator',
                'instructor' => 'Instructor',
                'student' => 'Student',
            ],
        ],

        'register' => [
            'page_title' => 'Register',
            'heading' => 'Create a new account',
            'description' => 'It\'s free and takes less than a minute.',
            'name' => 'Full name',
            'name_placeholder' => 'John Smith',
            'email' => 'Email',
            'password' => 'Password',
            'password_hint' => 'At least 8 characters.',
            'password_confirmation' => 'Confirm password',
            'agreement' => 'By registering, you agree to our',
            'terms' => 'Terms of Service',
            'privacy' => 'Privacy Policy',
            'submit' => 'Create account',
            'have_account' => 'Already have an account?',
            'login' => 'Log in',
            'google' => 'Sign up with Google',
            'and' => 'and',
            'of_site' => 'of EduVerse.',
        ],

        'forgot' => [
            'page_title' => 'Forgot Password',
            'heading' => 'Forgot your password?',
            'description' => 'Enter your registered email address and we will send you a password reset link.',
            'email' => 'Email',
            'submit' => 'Send password reset link',
            'back_to_login' => 'Back to login',
        ],

        'reset' => [
            'page_title' => 'Reset Password',
            'heading' => 'Reset your password',
            'description' => 'Enter a new password for your account.',
            'email' => 'Email',
            'password' => 'New password',
            'password_hint' => 'At least 8 characters.',
            'password_confirmation' => 'Confirm password',
            'submit' => 'Reset password',
        ],

        'confirm' => [
            'page_title' => 'Confirm Password',
            'heading' => 'Confirm your password',
            'description' => 'This is a secure area. Please re-enter your password to continue.',
            'password' => 'Password',
            'submit' => 'Confirm',
        ],

        'verify' => [
            'page_title' => 'Verify Email',
            'heading' => 'Check your inbox',
            'description_before' => 'We have sent a verification link to',
            'description_after' => 'Please click the link in the email to activate your account.',
            'resent' => 'A new verification link has been sent to your email address.',
            'resend' => 'Resend verification email',
            'logout' => 'Log out',
            'local_notice' => 'Local environment: view your email at',
            'mailpit' => 'Mailpit (localhost:7003)',
        ],

        'google' => [
            'continue' => 'Continue with Google',
            'divider' => 'or continue with email',
        ],
    ],
    'mail' => [
        'greeting' => 'Hello :name!',
        'salutation' => 'Regards, the EduVerse team',
        'verify' => [
            'subject' => 'Verify your email address - EduVerse',
            'intro' => 'Thank you for registering with EduVerse. Please use the button below to verify your email address.',
            'action' => 'Verify email address',
            'ignore' => 'If you did not create an account, you can safely ignore this email.',
        ],
        'reset' => [
            'subject' => 'Reset your password - EduVerse',
            'intro' => 'You are receiving this email because a password reset was requested for your account.',
            'action' => 'Reset password',
            'expiry' => 'This link will expire in :minutes minutes.',
            'ignore' => 'If you did not request a password reset, you can safely ignore this email.',
        ],
    ],
];
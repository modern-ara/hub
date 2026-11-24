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

    'failed' => 'اطلاعات وارد شده صحیح نمی‌باشد',
    'password' => 'رمزعبور صحیح نیست',
    'throttle' => 'درخواست بیش از حد مجاز! لطفا بعد از :seconds ثانیه دوباره امتحان کنید',

    // Login form translations
    'login_register' => 'ورود / ثبت‌نام',
    'otp_code' => 'کد یک بار مصرف',
    'test_user_login_note' => 'با کلیک روی دکمه ورود به عنوان کاربر تستی لاگین خواهید شد',
    'login_membership' => 'ورود / عضویت',

    // SMS verification
    'demo_code_note' => 'برای ورود به حالت پیش نمایش از کد 123456 استفاده نمایید',
    'code_sent_to_mobile' => 'کد ارسال شده به موبایل',
    'verification_code' => 'کد تایید',
    'resend_code_in' => 'ارسال کد مجدد در',
    'logout_confirmation_message' => 'شما در حال خروج از حساب کاربری شماره :phone هستید',
    'sms_verification_required' => 'برای ورود مجدد نیاز به تایید پیامکی خواهید داشت !',
    'confirm_logout' => 'تایید و خروج از حساب',

    'login_page' => [
        'card_subtitle' => 'لطفاً روش ورود مورد نظر را انتخاب کنید و اطلاعات خود را وارد نمایید.',
        'phone_label' => 'شماره موبایل',
        'phone_placeholder' => '09xxxxxxxxx',
        'email_label' => 'ایمیل',
        'email_placeholder' => 'ایمیل شما',
        'continue_button' => 'ادامه',
        'google_button' => 'ورود با گوگل',
        'back_button' => 'بازگشت',
        'password_label' => 'رمز عبور',
        'password_placeholder' => '••••••••',
        'login_button' => 'ورود',
        'login_with_otp' => 'ورود با پیامک یکبار مصرف',
        'full_name_label' => 'نام و نام خانوادگی',
        'register_password_placeholder' => 'برای ورود بعدی رمز انتخاب کنید',
        'register_button' => 'ثبت نام',
        'accept_terms_html' => 'با <a href=":url" target="_blank" class="font-semibold text-blue-600 hover:text-blue-500 dark:text-blue-300 dark:hover:text-blue-200">شرایط و قوانین</a> موافقم.',
        'otp_label' => 'کد تایید ۶ رقمی',
        'otp_placeholder' => '••••••',
        'verify_code_button' => 'تایید کد',
        'resend_disabled' => 'ارسال مجدد غیرفعال (:count/:max)',
        'resend_button' => 'ارسال مجدد کد (:count/:max)',
        'resend_sms_button' => 'ارسال با پیامک',
        'resend_wait_prefix' => 'ارسال مجدد پس از',
        'resend_wait_message_prefix' => 'لطفاً',
        'resend_wait_message_suffix' => 'دیگر برای ارسال مجدد منتظر بمانید.',
        'referral_code_checkbox' => 'کد دعوت دارم',
        'referral_code_label' => 'کد دعوت (اختیاری)',
        'referral_code_placeholder' => 'کد دعوت را وارد کنید',
    ],

    // Validation messages
    'validation' => [
        'phone_required' => 'شماره موبایل الزامی است',
        'phone_regex' => 'فرمت شماره موبایل صحیح نیست',
        'phone_digits' => 'شماره موبایل باید 11 رقم باشد',
        'phone_numeric' => 'شماره موبایل باید عدد باشد',
        'email_required' => 'ایمیل الزامی است',
        'email_email' => 'فرمت ایمیل صحیح نیست',
        'password_required' => 'رمز عبور الزامی است',
        'password_min' => 'رمز عبور باید حداقل 6 کاراکتر باشد',
        'full_name_required' => 'نام و نام خانوادگی الزامی است',
        'full_name_min' => 'نام باید حداقل 2 کاراکتر باشد',
        'otp_code_required' => 'کد تایید الزامی است',
        'otp_code_digits' => 'کد تایید باید 6 رقم باشد',
        'otp_code_numeric' => 'کد تایید باید عدد باشد',
        'accept_terms_accepted' => 'پذیرش شرایط و قوانین الزامی است',
    ],

    // Error messages
    'errors' => [
        'email_login_disabled' => 'ورود با ایمیل غیرفعال است',
        'mobile_login_disabled' => 'ورود با موبایل غیرفعال است',
        'account_blocked' => 'حساب کاربری شما مسدود شده است',
        'email_not_verified' => 'ایمیل شما تایید نشده است. لطفا ابتدا ایمیل خود را تایید کنید',
        'email_verification_send_error' => 'خطا در ارسال ایمیل تایید. لطفا دوباره تلاش کنید',
        'wrong_password' => 'رمز عبور اشتباه است',
        'wrong_otp' => 'کد تایید اشتباه است',
        'user_not_found' => 'کاربر یافت نشد',
        'email_registration_disabled' => 'ثبت نام با ایمیل غیرفعال است',
        'mobile_registration_disabled' => 'ثبت نام با موبایل غیرفعال است',
        'sms_send_error' => 'خطا در ارسال پیامک',
        'email_send_error' => 'خطا در ارسال ایمیل',
        'email_otp_send_error' => 'خطا در ارسال ایمیل تایید',
        'account_creation_error' => 'خطا در ایجاد حساب کاربری',
        'resend_limit_reached' => 'تعداد مجاز ارسال مجدد کد تمام شده است. لطفاً بعداً تلاش کنید.',
        'resend_wait' => 'لطفاً :time دیگر برای ارسال مجدد منتظر بمانید.',
        'auth_type_unknown' => 'نوع احراز هویت مشخص نیست. لطفاً مجدداً تلاش کنید.',
        'phone_not_in_session' => 'شماره موبایل در session یافت نشد.',
        'email_not_in_session' => 'ایمیل در session یافت نشد.',
        'user_not_found_retry' => 'کاربر یافت نشد. لطفاً مجدداً تلاش کنید.',
        'otp_blocked_until' => 'به دلیل درخواست‌های متعدد، امکان ارسال کد تا :minutes دقیقه دیگر وجود ندارد.',
        'otp_blocked_future' => 'به دلیل درخواست‌های متعدد، حساب شما تا :minutes دقیقه آینده برای دریافت کد مسدود شد.',
        'google_login_disabled' => 'ورود با گوگل غیرفعال است',
    ],

    // Success messages
    'success' => [
        'otp_sent_mobile' => 'کد تایید به شماره موبایل شما ارسال شد',
        'otp_sent_bale' => 'کد تایید از طریق بله برای شما ارسال شد',
        'otp_sent_email' => 'کد تایید به ایمیل شما ارسال شد',
        'account_created_mobile' => 'حساب کاربری ایجاد شد. کد تایید به شماره موبایل شما ارسال شد',
        'account_created_bale' => 'حساب کاربری ایجاد شد. کد تایید از طریق بله برای شما ارسال شد',
        'account_created_email' => 'حساب کاربری ایجاد شد. کد تایید به ایمیل شما ارسال شد. لطفا ایمیل خود را تایید کنید',
        'otp_resent' => 'کد تایید مجدداً ارسال شد',
        'otp_resent_bale' => 'کد تایید مجدداً از طریق بله ارسال شد',
        'otp_resent_email' => 'کد تایید مجدداً به ایمیل شما ارسال شد',
    ],

    // Info messages
    'info' => [
        'user_not_found_phone' => 'کاربری با این شماره موبایل یافت نشد. لطفا ثبت نام کنید',
        'user_not_found_email' => 'کاربری با این ایمیل یافت نشد. لطفا ثبت نام کنید',
        'otp_resent_email' => 'کد تایید مجدداً به ایمیل شما ارسال شد',
        'user_email_not_found' => 'ایمیل کاربر یافت نشد',
    ],

    // Time units
    'time' => [
        'minute' => 'دقیقه',
        'minutes' => 'دقیقه',
        'second' => 'ثانیه',
        'seconds' => 'ثانیه',
        'and' => 'و',
        'minute_and_seconds' => ':minutes دقیقه و :seconds ثانیه',
    ],
];

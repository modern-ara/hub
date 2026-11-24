<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Vazirmatn", IRANSans, IRANYekanX,, Nazanin, "B Nazanin", "B Titr", Tahoma, sans-serif;
            direction: rtl !important;
            background-color: #f1f5f9;
            font-size: 0.875rem;
        }

        * {
            font-family: "Vazirmatn", IRANSans, IRANYekanX,, Nazanin, "B Nazanin", "B Titr", Tahoma, sans-serif;
            font-optical-sizing: auto;
            font-weight: < weight >;
            font-style: normal;
        }

        .container-wrapper {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f3f4f6;
            color: #ef4444;
        }

        .card {
            padding: 1.5rem 1rem; /* px-6 py-4 */
            background-color: #fff;
            background-image: linear-gradient(to right, rgba(100, 116, 139, 0.05), transparent); /* from-gray-700/50 via-transparent */
            border-radius: 0.5rem; /* rounded-lg */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 #0000; /* shadow-2xl */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-gray-500/20 */
            align-items: center;
            outline: none; /* focus:outline */
            outline-width: 2px; /* focus:outline-2 */
            outline-color: #ef4444; /* focus:outline-red-500 */
        }

        @media (min-width: 768px) {
            /* md */
            .card {
                min-width: 70%; /* md:min-w-[70%] */
                text-align: center; /* md:text-center */
            }
        }

        @media (min-width: 1024px) {
            /* lg */
            .card {
                min-width: 50%; /* lg:min-w-[50%] */
            }
        }

        .logo {
            height: 4rem; /* h-16 */
            margin-left: auto; /* mx-auto */
            margin-right: auto; /* mx-auto */
            margin-bottom: 2rem; /* mb-8 */
            display: block;
        }

        .bold-text {
            font-weight: 700; /* font-bold */
        }

        .divider {
            border-color: #cbd5e1; /* border-slate-300 */
            margin-top: 1.5rem; /* my-6 */
            margin-bottom: 1.5rem; /* my-6 */
        }

        .loading-icon {
            height: 2.5rem; /* size-10 */
            width: 2.5rem; /* size-10 */
            animation: spin 1s linear infinite; /* animate-spin */
            margin-left: auto; /* mx-auto */
            margin-right: auto; /* mx-auto */
            margin-bottom: 2rem; /* mb-8 */
            color: #22c55e; /* text-green-500 */
            display: block;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .loading-text {
            color: #475569; /* text-slate-700 */
        }
    </style>
</head>
<body>
<div class="container-wrapper">
    <div class="card">

        <?php
        /*
        $root = str_replace('public_html', '', getcwd() . '/');
        $root = str_replace('//', '/', $root);
        $default_env = str_replace('public_html', '', getcwd() . '/') . 'default.env';
        $default_env = str_replace('//', '/', $default_env);
        $env = str_replace('public_html', '', getcwd() . '/') . '.env';
        $env = str_replace('//', '/', $env);


        $unzip = new ZipArchive;
        $src = $unzip->open('source.zip');
        $success = false;
        */

        if (version_compare(PHP_VERSION, '8.2', '<')) {
            echo 'نسخه php باید 8.2 یا بالاتر باشد ، تغییر نسخه php معمولا پس از چند دقیقه اعمال می شود ، نسخه php فعلی شما : ' . phpversion();
        } elseif (extension_loaded('psr')) {
            echo 'اکستنشن psr را غیرفعال نمایید ، این اکستنشن در نسخه های جدید لاراول پشتیبانی نمی شود';

        } elseif (!extension_loaded('ctype')) {
            echo 'اکستنشن ctype برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('curl')) {
            echo 'اکستنشن curl برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('dom')) {
            echo 'اکستنشن dom برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('bcmath')) {
            echo 'اکستنشن bcmath برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('fileinfo')) {
            echo 'اکستنشن fileinfo برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('json')) {
            echo 'اکستنشن json برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('mbstring')) {
            echo 'اکستنشن mbstring برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('openssl')) {
            echo 'اکستنشن openssl برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('pcre')) {
            echo 'اکستنشن pcre برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('pdo')) {
            echo 'اکستنشن pdo برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('tokenizer')) {
            echo 'اکستنشن tokenizer برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('xml')) {
            echo 'اکستنشن xml برای اجرای لاراول اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';

        } elseif (!extension_loaded('gd')) {
            echo 'اکستنشن gd برای کار با تصاویر اجباری می باشد ، جهت نصب این مورد با میزبانی خود در ارتباط باشید';
        } else {
            $success = true;
            echo '<div class="bold-text">
                <span class="loading-text">
                تنظیمات فنی و پیشنیاز های وبسایت شما بدون مشکل در حال اجرا می باشد
                </span>
               </div>';
        }
        ?>

    </div>
</div>
</body>
<?php
/*
if (!$success || $_SERVER['SERVER_NAME'] == 'laravel.ir') {
    die();
}

if ($src === true) {
    $unzip->extractTo($root);
    $unzip->close();
    unlink('source.zip');
} else {
    echo 'source.zip not found !';
}

copy($default_env, $env);

try {
    rename($default_env, $env);
} catch (Exception $e) {

}

//sleep(1);
//header('Location: ' . '/setup');
*/
?>

</html>
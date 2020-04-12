<?php

return [

    'App\\Models\\User\\Passport\\AccessToken'  => 'اکسس توکن',
    'App\\Models\\User\\Passport\\RefreshToken' => 'رفرش توکن',
    'App\\Models\\User\\User'                   => 'کاربر',
    'App\\Models\\User\\Code'                   => 'کد',
    'App\\Models\\User\\Firebase'               => 'فایربیس',

    'App\\Models\\Common\\Photo'   => 'تصویر',
    'App\\Models\\Common\\Comment' => 'نظر',

    'App\\Models\\Location\\State' => 'استان',
    'App\\Models\\Location\\City'  => 'شهر',

    'App\\Models\\Package\\Package'     => 'بسته',
    'App\\Models\\Package\\UserPackage' => 'بسته کاربر',

    'App\\Models\\Artist\\Artist' => 'هنرمند',
    'App\\Models\\Artist\\Album'  => 'آلبوم',

    'App\\Models\\Category\\Category' => 'دسته بندی',
    'App\\Models\\Category\\Tag'      => 'تگ',

    'models.App\\Models\\Artist\\Music'  => 'موزیک',
    'models.App\\Models\\Artist\\Artist' => 'هنرمند',
    'models.App\\Models\\Artist\\Album'  => 'آلبوم',


    'user' => [
        'active'   => 'فعال',
        'inactive' => 'غیرفعال',
        'admin'    => 'کاربر ادمین',
        'user'     => 'کاربر عادی',
        'guest'    => 'کاربر مهمان',
        'operator' => 'اپراتور',
    ],

    'package' => [
        'free'    => 'رایگان',
        'minute'  => 'دقیقه ای',
        'monthly' => 'ماهیانه',
        'gift'    => 'جایزه',
        'payment' => 'پولی',
    ],

    'user_package' => [
        'reserved' => 'رزرو شده',
        'in_use'   => 'درحال استفاده',
        'used'     => 'استفاده شده',
        'expires'  => 'منقضی شده',
    ],

    'album' => [
        'single' => 'تک آهنگ',
        'album'  => 'آلبوم',
    ],

];

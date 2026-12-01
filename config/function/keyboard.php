<?php
include_once __DIR__ . "/../database/config.php";


$back                   = '◀️ بازگشت';
$shop_user            = '🛒 خرید سرویس';
$support_user           = '📬 تماس با پشتیبانی';
$account_user           = '👤 حساب کاربری';
$helptext_user          = '📋 حریم خصوصی و قوانین';
$panel_admin              = '🛠 پنل مدیریت';
$add_coin_user          = '💳 افزایش موجودی';




$reply_keyboard = [
    [
        ['text' => $shop_user, 'callback_data' => 'shop_user'],
        ['text' => $support_user, 'callback_data' => 'support_user']
    ],
    [
        ['text' => $account_user, 'callback_data' => 'account_user'],
        ['text' => $helptext_user, 'callback_data' => 'helptext_user']
    ],
    [
        ['text' => $add_coin_user, 'callback_data' => 'add_coin_user'],
    ],

];

$reply_kb_options = [
    'inline_keyboard' => $reply_keyboard,
    'resize_keyboard' => true,
    'one_time_keyboard' => false
];


$key11          = '📊 امار ربات';
$key21          = '📨 پیام همگانی';
$key51          = '📨 فوروارد همگانی';
$checkA         = '👀 چک کردن کاربر';
$suppprt_result = '📭 ارسال پیام به کاربر';
$addAdmin       = '👤 اضافه کردن ادمین';
$kasrAdmin      = '👤 کسر ادمین';
$onbot          = '✅ روشن کردن ربات';
$offBot         = '❌ خاموش کردن ربات';
$banUser        = '❌ بن یوزر';
$unbanU         = '✅ ازاد کردن کاربر';
$motonSeting    = '🗂 تنظیمات متن';
$setingbot      = '🤖 تنظیمات ربات';
$adminSetting     = '🛠 تنظیمات ادمین';

                                $reply_keyboard_panel = [
                                                        [$key11] ,
                                                        [$key21 , $key51] ,
                                                        [$checkA , $suppprt_result] ,
                                                        [$addAdmin , $kasrAdmin] ,
                                                        [$onbot , $offBot] ,
                                                        [$banUser , $unbanU] ,
                                                        [$motonSeting , $setingbot] ,
                                                        [$adminSetting] ,
                                                        [$back] ,
                                                        
                                                        ];
                                 
                                    $reply_kb_options_panel = [
                                                                                                'keyboard'          => $reply_keyboard_panel ,
                                                                                                'resize_keyboard'   => true ,
                                                                                                'one_time_keyboard' => false ,
];

$reply_keyboard_back = [
                                                                                            [$back] ,
                                                                                            
                                                                                        ];
                                                                                             
    $reply_kb_options_back = [
                                                                                                'keyboard'          => $reply_keyboard_back ,
                                                                                                'resize_keyboard'   => true ,
                                                                                                'one_time_keyboard' => false ,
];
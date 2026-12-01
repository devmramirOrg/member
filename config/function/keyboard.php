<?php
include_once __DIR__ . "/../database/config.php";

$back          = '⬅️ برگشت';
$shop_user     = '🛍 فروشگاه خدمات';
$support_user  = '💬 پشتیبانی آنلاین';
$account_user  = '🪪 پروفایل من';
$helptext_user = '📜 قوانین و راهنما';
$panel_admin   = '⚙️ مدیریت ربات';
$add_coin_user = '💎 شارژ کیف پول';

$reply_keyboard = [
    [
        ['text' => $shop_user, 'callback_data' => 'shop_user'],
    ],
    [
        ['text' => $account_user, 'callback_data' => 'account_user'],
        ['text' => $add_coin_user, 'callback_data' => 'add_coin_user'],
    ],
    [
        ['text' => $support_user, 'callback_data' => 'support_user'],
        ['text' => $helptext_user, 'callback_data' => 'helptext_user'],
    ],
];

$reply_kb_options = [
    'inline_keyboard'   => $reply_keyboard,
    'resize_keyboard'   => true,
    'one_time_keyboard' => false,
];

$key11          = '📈 آمار و گزارش';
$key21          = '📢 ارسال پیام به همه';
$key51          = '🔁 فوروارد به همه';
$checkA         = '🔎 بررسی کاربر';
$suppprt_result = '✉️ پیام به کاربر';
$addAdmin       = '🧑‍💼 افزودن مدیر';
$kasrAdmin      = '🗑 حذف مدیر';
$onbot          = '🟢 فعال‌سازی ربات';
$offBot         = '🔴 غیرفعال‌سازی ربات';
$banUser        = '🚫 مسدود کردن کاربر';
$unbanU         = '♻️ رفع مسدودی';
$motonSeting    = '📝 ویرایش متن‌ها';
$setingbot      = '🧩 تنظیمات ربات';
$adminSetting   = '👑 تنظیمات مدیران';

$reply_keyboard_panel = [
    [$key11],
    [$key21, $key51],
    [$checkA, $suppprt_result],
    [$banUser, $unbanU],
    [$addAdmin, $kasrAdmin],
    [$onbot, $offBot],
    [$motonSeting, $setingbot],
    [$adminSetting],
    [$back],
];

$reply_kb_options_panel = [
    'keyboard'          => $reply_keyboard_panel,
    'resize_keyboard'   => true,
    'one_time_keyboard' => false,
];

$reply_keyboard_back = [
    [$back],
];

$reply_kb_options_back = [
    'keyboard'          => $reply_keyboard_back,
    'resize_keyboard'   => true,
    'one_time_keyboard' => false,
];
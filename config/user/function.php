<?php

function show_menu($chat_id, $reply_kb_options, $start) {
    if (isset($reply_kb_options['inline_keyboard'])) {
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => $start,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode($reply_kb_options)
        ]);
    } else {
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => $start,
            'reply_markup' => json_encode($reply_kb_options)
        ]);
    }
}
function account_user($chat_id, $pdo, $message_id2, $callback_query_id) {

    try {
        
        $tableCheck = $pdo->query("SHOW TABLES LIKE 'users'");
        if ($tableCheck->rowCount() == 0) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "✏️ خطا: جدول کاربران یافت نشد.",
                'show_alert'        => false
            ]);
            return; 
        }

        
        $sql = "SELECT * FROM `users` WHERE `id` = :chat_id LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':chat_id' => $chat_id]);
        $restexts = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$restexts) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "✏️ اطلاعاتی یافت نشد.",
                'show_alert'        => false
            ]);
            return; 
        }

        
        $time    = !empty($restexts['time'])    ? $restexts['time']    : '—';
        $number  = !empty($restexts['number'])  ? $restexts['number']  : 'ثبت نشده';
        $coin    = !empty($restexts['coin'])    ? $restexts['coin']    : '0';
        $account = !empty($restexts['account']) ? $restexts['account'] : '—';
        $date    = !empty($restexts['date'])    ? $restexts['date']    : '—';

        $text  = "👤 <b>اطلاعات حساب کاربری</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━\n";
        $text .= "🆔 <b>شناسه کاربری:</b> <code>{$chat_id}</code>\n";
        $text .= "📌 <b>وضعیت حساب:</b> <code>{$account}</code>\n";
        $text .= "📱 <b>شماره موبایل:</b> <code>{$number}</code>\n";
        $text .= "💰 <b>موجودی:</b> <code>{$coin}</code>\n";
        $text .= "🕐 <b>زمان:</b> <code>{$time}</code>\n";
        $text .= "📅 <b>تاریخ:</b> <code>{$date}</code>\n";
        $text .= "━━━━━━━━━━━━━━━━━━";

        $inline_keyboard = [
            [
                ['text' => '🔙 بازگشت', 'callback_data' => 'back']
            ]
        ];

        bot('editMessageText', [
            'chat_id'      => $chat_id,
            'message_id'   => $message_id2,
            'text'         => $text,
            'parse_mode'   => 'HTML',
            'reply_markup' => json_encode(['inline_keyboard' => $inline_keyboard])
        ]);

    } catch (PDOException $e) {
        error_log("خطای دیتابیس در account_user: " . $e->getMessage());
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خطا در عملیات دیتابیس.",
            'show_alert'        => false
        ]);
    } catch (Exception $e) {
        error_log("خطای کلی در account_user: " . $e->getMessage());
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خطا در عملیات.",
            'show_alert'        => false
        ]);
    }
}

function back_user($chat_id, $pdo, $message_id2, $callback_query_id,$reply_kb_options,$start){

bot('editMessageText', [
            'chat_id'      => $chat_id,
            'message_id'   => $message_id2,
            'text'         => $start,
            'parse_mode'   => 'HTML',
            'reply_markup' => json_encode($reply_kb_options)
        ]);
        $sqlUpdate = "UPDATE `users` SET `step` = :step WHERE `id` = :id LIMIT 1";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':step' => 'none',
        ':id' => $chat_id
    ]);
}

function delete_service_A($chat_id, $pdo, $id_data,$message_id2,$callback_query_id){

 bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => 'fffff',
            'parse_mode' => 'Markdown',
        ]);
}

function delete_service_F($chat_id, $pdo, $id_data,$message_id2,$callback_query_id){
     bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => 'ggggg',
            'parse_mode' => 'Markdown',
        ]);
}
function support_user($chat_id, $reply_kb_options_back, $support,$support_setting,$callback_query_id,$pdo){

if ($support_setting == "on"){

 bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => $support,
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode($reply_kb_options_back)
        ]);

        $sqlUpdate = "UPDATE `users` SET `step` = :step WHERE `id` = :id LIMIT 1";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':step' => 'support_user_end',
        ':id' => $chat_id
    ]);
} else {
bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ پشتیبانی خاموش استب.",
            'show_alert'        => false
        ]);
}
}

function support_user_end($chat_id, $reply_kb_options, $text,$pdo,$admin,$message_id){
bot('forwardMessage', [
        'chat_id' => $admin,
        'from_chat_id' => $chat_id,
        'message_id' => $message_id,
    ]);

    bot('sendMessage', [
        'chat_id' => $admin,
        'text' => "👤 اطلاعات کاربر :\n\n👤 ایدی عددی : <code>$chat_id</code>\n\nجهت جواب دادن به کاربر از دکمه شیشه ای زیر استفاده کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [
                    ['text' => "📩 جواب", 'callback_data' => "sendmessagetouser:$chat_id"]
                ]
            ]
        ])
    ]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "📬 پیام شما با موفقیت ارسال شد.",
        'reply_markup' => json_encode($reply_kb_options),
    ]);

    $sqlUpdate = "UPDATE `users` SET `step` = 'none' WHERE `id` = :id LIMIT 1";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([':id' => $chat_id]);

}

function shop_user($chat_id, $reply_kb_options, $message_id2, $callback_query_id, $pdo, $shop_setting)
{
    if ($shop_setting == "off") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خرید توسط ادمین خاموش میباشد.",
            'show_alert'        => false
        ]);
        return false;
    }

    try {
        $stmt = $pdo->prepare("SELECT `id`, `name`, `desciption` FROM `servicesA` ORDER BY `name` ASC");
        $stmt->execute();
        $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($services)) {
            $text = "🛒 <b>فروشگاه</b>\n\n"
                  . "❌ در حال حاضر هیچ سرویسی برای فروش موجود نیست.";

            if (!empty($message_id2)) {
                bot('editMessageText', [
                    'chat_id'      => $chat_id,
                    'message_id'   => $message_id2,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => json_encode($reply_kb_options),
                ]);
            } else {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => json_encode($reply_kb_options),
                ]);
            }

            if (!empty($callback_query_id)) {
                bot('answerCallbackQuery', [
                    'callback_query_id' => $callback_query_id,
                ]);
            }

            return true;
        }

        $keyboard = [];
        foreach ($services as $service) {
            $keyboard[] = [
                [
                    'text'          => "🛍 " . $service['name'],
                    'callback_data' => "shop_service:" . $service['id'],
                ]
            ];
        }

        $keyboard[] = [
            [
                'text'          => "🔙 بازگشت",
                'callback_data' => "back",
            ]
        ];

        $text = "🛒 <b>فروشگاه</b>\n\n"
              . "👇 یکی از سرویس‌های زیر را انتخاب کنید:";

        $reply_markup = json_encode([
            'inline_keyboard' => $keyboard
        ]);

        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("shop_user Exception: " . $e->getMessage());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function shop_service($chat_id, $pdo, $id_data, $message_id2, $callback_query_id,$shop_setting)
{
  

    if (isset($shop_setting) && $shop_setting == "off") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خرید توسط ادمین خاموش میباشد.",
            'show_alert'        => false
        ]);
        return false;
    }

    try {
        
        $stmt = $pdo->prepare("SELECT `id`, `name`, `desciption` FROM `servicesA` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id_data]);
        $mainService = $stmt->fetch(PDO::FETCH_ASSOC);

        
        if ($mainService === false) {
            $text = "🛒 <b>فروشگاه</b>\n\n"
                  . "❌ سرویس مورد نظر یافت نشد.";

            if (!empty($message_id2)) {
                bot('editMessageText', [
                    'chat_id'      => $chat_id,
                    'message_id'   => $message_id2,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                ]);
            } else {
                bot('sendMessage', [
                    'chat_id'    => $chat_id,
                    'text'       => $text,
                    'parse_mode' => "HTML",
                ]);
            }

            if (!empty($callback_query_id)) {
                bot('answerCallbackQuery', [
                    'callback_query_id' => $callback_query_id,
                ]);
            }
            return false;
        }

        $mainName = $mainService['name'];

        
        $stmtF = $pdo->prepare("SELECT `id`, `name`, `desciption`, `lowest`, `most`, `coin`
                                FROM `servicesF`
                                WHERE `OriginalProduct` = :main_name
                                ORDER BY `name` ASC");
        $stmtF->execute(['main_name' => $mainName]);
        $subServices = $stmtF->fetchAll(PDO::FETCH_ASSOC);

        
        $text  = "🛒 <b>" . htmlspecialchars($mainName) . "</b>\n";

        if (!empty($mainService['desciption']) && $mainService['desciption'] !== 'none') {
            $text .= "📄 " . htmlspecialchars($mainService['desciption']) . "\n";
        }

        $text .= "\n";

        
        $keyboard = [];

        if (empty($subServices)) {
            $text .= "❌ در حال حاضر هیچ سرویسی برای این دسته موجود نیست.";
        } else {
            $text .= "👇 یکی از سرویس‌های زیر را انتخاب کنید:";

            foreach ($subServices as $sub) {
                $keyboard[] = [
                    [
                        'text'          => "🛍 " . $sub['name'],
                        'callback_data' => "shop_service_item:" . $sub['id'],
                    ]
                ];
            }
        }

        
        $keyboard[] = [
            [
                'text'          => "🔙 بازگشت",
                'callback_data' => "shop_user",
            ]
        ];

        $reply_markup = json_encode([
            'inline_keyboard' => $keyboard
        ]);

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("shop_service Exception: " . $e->getMessage());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function shop_service_item($chat_id, $pdo, $id_data, $message_id2, $callback_query_id, $shop_setting)
{
    
    if ($shop_setting == "off") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خرید توسط ادمین خاموش میباشد.",
            'show_alert'        => false
        ]);
        return false;
    }

    try {
        
        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id_data]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ سرویس یافت نشد.",
                'show_alert'        => true,
            ]);

            
            $text = "🛒 <b>فروشگاه</b>\n\n❌ سرویس مورد نظر یافت نشد.";

            $keyboard = [
                [
                    ['text' => "🔙 بازگشت", 'callback_data' => "shop_user"],
                ]
            ];

            if (!empty($message_id2)) {
                bot('editMessageText', [
                    'chat_id'      => $chat_id,
                    'message_id'   => $message_id2,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
                ]);
            } else {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
                ]);
            }

            return false;
        }

        
        $text  = "🛍 <b>اطلاعات سرویس</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";

        $text .= "📌 <b>نام سرویس:</b> " . htmlspecialchars($service['name'] ?? '-') . "\n";

        if (!empty($service['desciption']) && $service['desciption'] !== 'none') {
            $text .= "📝 <b>توضیحات:</b> " . htmlspecialchars($service['desciption']) . "\n";
        }

        if (!empty($service['lowest']) && $service['lowest'] !== 'none') {
            $text .= "⬇️ <b>حداقل سفارش:</b> " . htmlspecialchars($service['lowest']) . "\n";
        }

        if (!empty($service['most']) && $service['most'] !== 'none') {
            $text .= "⬆️ <b>حداکثر سفارش:</b> " . htmlspecialchars($service['most']) . "\n";
        }

        if (!empty($service['coin']) && $service['coin'] !== 'none') {
            $text .= "💰 <b>قیمت:</b> " . htmlspecialchars($service['coin']) . " تومان\n";
        }

        if (!empty($service['InitialValue']) && $service['InitialValue'] !== 'none') {
            $text .= "📊 <b>مقدار اولیه:</b> " . htmlspecialchars($service['InitialValue']) . "\n";
        }

        $text .= "\n➖➖➖➖➖➖➖➖➖➖\n";
        $text .= "👇 برای خرید روی دکمه زیر بزنید:";

        
        $keyboard = [
            [
                [
                    'text'          => "🛒 خرید",
                    'callback_data' => "shop_buy:" . $service['id'],
                ]
            ],
            [
                [
                    'text'          => "🔙 بازگشت",
                    'callback_data' => "shop_user",
                ]
            ]
        ];

        $reply_markup = json_encode([
            'inline_keyboard' => $keyboard
        ]);

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("shop_service_item Exception: " . $e->getMessage());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}


function shop_buy($chat_id, $pdo, $id_data, $message_id2, $callback_query_id, $shop_setting)
{
    
    if ($shop_setting == "off") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خرید توسط ادمین خاموش میباشد.",
            'show_alert'        => false
        ]);
        return false;
    }

    try {
        
        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id_data]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ سرویس یافت نشد.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $text  = "🛒 <b>خرید سرویس</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "📌 <b>سرویس:</b> " . htmlspecialchars($service['name']) . "\n\n";

        if (!empty($service['lowest']) && $service['lowest'] !== 'none') {
            $text .= "⬇️ <b>حداقل:</b> " . htmlspecialchars($service['lowest']) . "\n";
        }
        if (!empty($service['most']) && $service['most'] !== 'none') {
            $text .= "⬆️ <b>حداکثر:</b> " . htmlspecialchars($service['most']) . "\n";
        }
        if (!empty($service['coin']) && $service['coin'] !== 'none') {
            $text .= "💰 <b>قیمت:</b> " . htmlspecialchars($service['coin']) . " تومان\n";
        }

        $text .= "\n➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "✏️ لطفا <b>تعداد</b> مورد نظر خود را وارد کنید:";

        
        $keyboard = [
            [
                [
                    'text'          => "🔙 بازگشت",
                    'callback_data' => "shop_service_item:" . $service['id'],
                ]
            ]
        ];

        $reply_markup = json_encode([
            'inline_keyboard' => $keyboard
        ]);

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        
        
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE `id` = :chat_id LIMIT 1");
        $ok   = $stmt->execute([
            'step'    => "shop_buy_count," . $service['id'],
            'chat_id' => $chat_id,
        ]);

        if (!$ok) {
            error_log("shop_buy: failed to update step for chat_id=$chat_id");
        }

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("shop_buy Exception: " . $e->getMessage());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function shop_buy_count($chat_id, $pdo, $id_step, $text, $shop_setting)
{
    
    if ($shop_setting == "off") {
        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خرید توسط ادمین خاموش میباشد.",
            'parse_mode' => "HTML",
        ]);
        return false;
    }

    try {
        $text = trim($text);

        
        $text = str_replace(
            ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹',
             '٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
            ['0','1','2','3','4','5','6','7','8','9',
             '0','1','2','3','4','5','6','7','8','9'],
            $text
        );

        
        $text = str_replace([',', ' ', '،'], '', $text);

        
        if (!is_numeric($text) || (int)$text <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ لطفا فقط یک عدد معتبر وارد کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $count = (int)$text;

        
        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id_step]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ سرویس یافت نشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $lowest = (isset($service['lowest']) && is_numeric($service['lowest'])) ? (int)$service['lowest'] : 0;
        $most   = (isset($service['most'])   && is_numeric($service['most']))   ? (int)$service['most']   : 0;

        if ($lowest > 0 && $count < $lowest) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ حداقل سفارش <b>{$lowest}</b> عدد میباشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        if ($most > 0 && $count > $most) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ حداکثر سفارش <b>{$most}</b> عدد میباشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $pricePerUnit = 0;
        if (!empty($service['coin']) && is_numeric($service['coin'])) {
            $pricePerUnit = (float)$service['coin'];
        }

        $initialValue = 1;
        if (!empty($service['InitialValue']) && is_numeric($service['InitialValue']) && (int)$service['InitialValue'] > 0) {
            $initialValue = (int)$service['InitialValue'];
        }

        $packages   = (int)ceil($count / $initialValue);
        $totalPrice = $packages * $pricePerUnit;

        
        $stmtUser = $pdo->prepare("SELECT `id`, `coin` FROM `users` WHERE `id` = :chat_id LIMIT 1");
        $stmtUser->execute(['chat_id' => $chat_id]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ کاربر یافت نشد.",
            ]);
            return false;
        }

        
        $balance = (float)($user['coin'] ?? 0);

        if ($balance < $totalPrice) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ <b>موجودی کافی نیست!</b>\n\n"
                              . "💰 موجودی شما: <b>" . number_format($balance) . "</b> تومان\n"
                              . "💵 مبلغ مورد نیاز: <b>" . number_format($totalPrice) . "</b> تومان\n\n"
                              . "لطفا ابتدا حساب خود را شارژ کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $stepValue = "shop_buy_id,{$service['id']},{$count},{$totalPrice}";

        $stmtStep = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE `id` = :chat_id LIMIT 1");
        $ok = $stmtStep->execute([
            'step'    => $stepValue,
            'chat_id' => $chat_id,
        ]);

        if (!$ok) {
            error_log("shop_buy_count: failed to update step for chat_id=$chat_id");
        }

        
        $textSend  = "🛒 <b>خلاصه سفارش</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "📌 <b>سرویس:</b> " . htmlspecialchars($service['name']) . "\n";
        $textSend .= "🔢 <b>تعداد:</b> " . $count . "\n";
        $textSend .= "📦 <b>تعداد بسته:</b> " . $packages . " (هر بسته " . $initialValue . " عدد)\n";
        $textSend .= "💰 <b>مبلغ کل:</b> " . number_format($totalPrice) . " تومان\n\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "✏️ لطفا <b>آیدی (لینک/یوزرنیم)</b> خود را وارد کنید:";

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $textSend,
            'parse_mode'   => "HTML",
        ]);

        return true;

    } catch (Throwable $e) {
        $errorMsg = "shop_buy_count Exception: " . $e->getMessage()
                  . " | File: " . $e->getFile()
                  . " | Line: " . $e->getLine()
                  . " | chat_id: $chat_id | id_step: $id_step | text: $text";

        error_log($errorMsg);

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function shop_buy_id($chat_id, $pdo, $id_step, $text, $shop_setting, $id_step2, $id_step3)
{
    
    if ($shop_setting == "off") {
        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خرید توسط ادمین خاموش میباشد.",
            'parse_mode' => "HTML",
        ]);
        return false;
    }

    try {
        $text = trim($text);

        

        $service_id = $id_step;
        $count      = $id_step2;
        $totalPrice = $id_step3;

        
        if ($text === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی نمی‌تواند خالی باشد. لطفا دوباره وارد کنید:",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $target_id = ltrim($text, '@');

        
        if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $target_id)) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی وارد شده معتبر نیست.\n"
                              . "فقط حروف انگلیسی، عدد، _ و - مجاز است.\n\n"
                              . "✏️ لطفا دوباره وارد کنید:",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        if (strlen($target_id) < 5 || strlen($target_id) > 32) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ طول آیدی باید بین 5 تا 32 کاراکتر باشد.\n\n"
                              . "✏️ لطفا دوباره وارد کنید:",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $service_id]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ سرویس یافت نشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $stmtUser = $pdo->prepare("SELECT `id`, `coin` FROM `users` WHERE `id` = :chat_id LIMIT 1");
        $stmtUser->execute(['chat_id' => $chat_id]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ کاربر یافت نشد.",
            ]);
            return false;
        }

        
        $balance = (float)($user['coin'] ?? 0);

        
        if ($balance < $totalPrice) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ <b>موجودی کافی نیست!</b>\n\n"
                              . "💰 موجودی شما: <b>" . number_format($balance) . "</b> تومان\n"
                              . "💵 مبلغ مورد نیاز: <b>" . number_format($totalPrice) . "</b> تومان",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $initialValue = 1;
        if (!empty($service['InitialValue']) && is_numeric($service['InitialValue']) && (int)$service['InitialValue'] > 0) {
            $initialValue = (int)$service['InitialValue'];
        }

        $packages = (int)ceil($count / $initialValue);

        
        
        $stepValue = "shop_buy_confirm,{$service['id']},{$count},{$totalPrice},{$target_id}";

        $stmtStep = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE `id` = :chat_id LIMIT 1");
        $ok = $stmtStep->execute([
            'step'    => $stepValue,
            'chat_id' => $chat_id,
        ]);

        if (!$ok) {
            error_log("shop_buy_id: failed to update step for chat_id=$chat_id");
        }

        
        $textSend  = "🛒 <b>تایید سفارش</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "📌 <b>سرویس:</b> " . htmlspecialchars($service['name']) . "\n";
        $textSend .= "👤 <b>آیدی هدف:</b> <code>" . htmlspecialchars($target_id) . "</code>\n";
        $textSend .= "🔢 <b>تعداد:</b> " . $count . "\n";
        $textSend .= "📦 <b>تعداد بسته:</b> " . $packages . " (هر بسته " . $initialValue . " عدد)\n";
        $textSend .= "💰 <b>مبلغ کل:</b> " . number_format($totalPrice) . " تومان\n";
        $textSend .= "💳 <b>موجودی شما:</b> " . number_format($balance) . " تومان\n";
        $textSend .= "💵 <b>موجودی بعد از خرید:</b> " . number_format($balance - $totalPrice) . " تومان\n\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "✅ اگه اطلاعات درسته، روی <b>تایید</b> بزن:";

        $keyboard = [
            [
                [
                    'text'          => "✅ تایید و پرداخت",
                    'callback_data' => "shop_confirm:" . $service['id'],
                ]
            ],
            [
                [
                    'text'          => "❌ لغو",
                    'callback_data' => "shop_cancel",
                ]
            ]
        ];

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $textSend,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
        ]);

        return true;

    } catch (Throwable $e) {
        $errorMsg = "shop_buy_id Exception: " . $e->getMessage()
                  . " | File: " . $e->getFile()
                  . " | Line: " . $e->getLine();

        error_log($errorMsg);

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد:\n\n<code>" . htmlspecialchars($e->getMessage()) . "</code>",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function shop_cancel($chat_id, $pdo, $message_id2, $callback_query_id, $reply_kb_options)
{
    try {
        
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmt->execute(['chat_id' => $chat_id]);

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ سفارش لغو شد.",
                'show_alert'        => false,
            ]);
        }

        
        $text = "👤 به پنل کاربری خوش آمدید";

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode($reply_kb_options),
            ]);

            
            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => json_encode($reply_kb_options),
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode($reply_kb_options),
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("shop_cancel Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ خطایی رخ داد.",
                'show_alert'        => true,
            ]);
        }

        return false;
    }
}


function send_order_to_api($service, $link, $quantity, $runs = null, $interval = null, $apiKey = null, $apiUrl = null)
{
    
    if ($apiKey === null) {
        
        $apiKey = defined('ARZAN_API_KEY') ? ARZAN_API_KEY : 'MuM1bkVFU7923jcqbQxkXkAjJ46RacbN';
    }

    
    if ($apiUrl === null) {
        $apiUrl = 'https://www.arzanpanel-iran.com/arzanpanel/api/v1';
    }

    
    $postData = [
        'key'      => $apiKey,
        'action'   => 'add',
        'service'  => $service,
        'link'     => $link,
        'quantity' => $quantity,
    ];

    
    if ($runs !== null && $runs !== '') {
        $postData['runs'] = $runs;
    }
    if ($interval !== null && $interval !== '') {
        $postData['interval'] = $interval;
    }

    
    try {
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL            => $apiUrl,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($postData),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false, 
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        
        if ($response === false || !empty($curlErr)) {
            error_log("send_order_to_api: cURL error: " . $curlErr);
            return [
                'status'  => 'error',
                'message' => 'خطا در ارتباط با سرور: ' . $curlErr,
                'code'    => $httpCode,
            ];
        }

        
        $decoded = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("send_order_to_api: invalid JSON: " . $response);
            return [
                'status'  => 'error',
                'message' => 'پاسخ نامعتبر از سرور',
                'raw'     => $response,
                'code'    => $httpCode,
            ];
        }

        
        error_log("send_order_to_api: service=$service, link=$link, qty=$quantity, response=" . $response);

        return $decoded;

    } catch (Throwable $e) {
        error_log("send_order_to_api Exception: " . $e->getMessage());
        return [
            'status'  => 'error',
            'message' => 'خطای داخلی: ' . $e->getMessage(),
        ];
    }
}
function shop_confirm($chat_id, $pdo, $id_data, $message_id2, $callback_query_id, $shop_setting, $step)
{
    
    if ($shop_setting == "off") {
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✏️ خرید توسط ادمین خاموش میباشد.",
            'show_alert'        => true,
        ]);
        return false;
    }

    try {
        
        
        $parts = explode(",", $step);

        $service_id = $parts[1] ?? '';
        $count      = (int)($parts[2] ?? 0);
        $totalPrice = (float)($parts[3] ?? 0);
        $target_id  = $parts[4] ?? '';

        if ($service_id === '' || $count <= 0 || $totalPrice <= 0 || $target_id === '') {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ اطلاعات سفارش ناقص است، لطفا دوباره شروع کنید.",
                'show_alert'        => true,
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $service_id]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($service === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ سرویس یافت نشد.",
                'show_alert'        => true,
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $stmtUser = $pdo->prepare("SELECT `id`, `coin` FROM `users` WHERE `id` = :chat_id LIMIT 1");
        $stmtUser->execute(['chat_id' => $chat_id]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ کاربر یافت نشد.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $balance = (float)str_replace([',', ' '], '', $user['coin'] ?? '0');

        
        if ($balance < $totalPrice) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ موجودی کافی نیست!",
                'show_alert'        => true,
            ]);

            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ <b>موجودی کافی نیست!</b>\n\n"
                              . "💰 موجودی شما: <b>" . number_format($balance) . "</b> تومان\n"
                              . "💵 مبلغ مورد نیاز: <b>" . number_format($totalPrice) . "</b> تومان",
                'parse_mode' => "HTML",
            ]);

            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $initialValue = 1;
        if (!empty($service['InitialValue']) && is_numeric($service['InitialValue']) && (int)$service['InitialValue'] > 0) {
            $initialValue = (int)$service['InitialValue'];
        }

        $packages        = (int)ceil($count / $initialValue);
        $pricePerUnit    = (float)($service['coin'] ?? 0);
        $calculatedPrice = $packages * $pricePerUnit;

        if (abs($calculatedPrice - $totalPrice) > 0.01) {
            error_log("shop_confirm: price mismatch sent=$totalPrice calculated=$calculatedPrice");
            $totalPrice = $calculatedPrice;
        }

        
        
        
        $apiResult   = null;
        $apiSuccess  = false;
        $apiOrderId  = null;
        $apiError    = null;

        $apiService  = trim($service['servisId'] ?? '');
        $apiQuantity = trim((string)$count);

        if ($apiService === '') {
            $apiError = "Service ID (servisId) خالی است.";
            error_log("shop_confirm: servisId empty for service_id=$service_id");
        } else {
            
            $apiResult = send_order_to_api(
                $apiService,   
                $target_id,    
                (int)$count    
            );

            if (is_array($apiResult) && isset($apiResult['status']) && $apiResult['status'] === 'success') {
                $apiSuccess = true;
                $apiOrderId = $apiResult['order'] ?? null;
            } else {
                $apiSuccess = false;
                $apiError   = is_array($apiResult)
                    ? ($apiResult['message'] ?? json_encode($apiResult, JSON_UNESCAPED_UNICODE))
                    : 'پاسخ نامعتبر از API';
                error_log("shop_confirm: API failed: " . $apiError);
            }
        }

        
        if (!$apiSuccess) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ خطا در ثبت سفارش. لطفا دوباره تلاش کنید.",
                'show_alert'        => true,
            ]);

            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ <b>خطا در ثبت سفارش</b>\n\n"
                              . "متاسفانه در ارتباط با سرور خطایی رخ داد.\n"
                              . "مبلغی از حساب شما کسر نشد.\n\n"
                              . "🔁 لطفا دوباره تلاش کنید یا با پشتیبانی تماس بگیرید.",
                'parse_mode' => "HTML",
            ]);

            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $pdo->beginTransaction();

        try {
            
            $newBalance = $balance - $totalPrice;

            $stmtUpdate = $pdo->prepare("UPDATE `users` SET `coin` = :new_balance WHERE `id` = :chat_id LIMIT 1");
            $ok = $stmtUpdate->execute([
                'new_balance' => (string)$newBalance,
                'chat_id'     => $chat_id,
            ]);

            if (!$ok) {
                throw new Exception("خطا در کم کردن موجودی");
            }

            
            $orderId = null;
            try {
                $stmtOrder = $pdo->prepare("INSERT INTO `orders`
                    (`user_id`, `service_id`, `service_name`, `target_id`, `count`, `packages`, `price`, `status`, `api_order_id`, `api_response`)
                    VALUES
                    (:user_id, :service_id, :service_name, :target_id, :count, :packages, :price, :status, :api_order_id, :api_response)");

                $okOrder = $stmtOrder->execute([
                    'user_id'      => $chat_id,
                    'service_id'   => $service['id'],
                    'service_name' => $service['name'],
                    'target_id'    => $target_id,
                    'count'        => $count,
                    'packages'     => $packages,
                    'price'        => $totalPrice,
                    'status'       => 'completed',
                    'api_order_id' => $apiOrderId,
                    'api_response' => json_encode($apiResult, JSON_UNESCAPED_UNICODE),
                ]);

                if ($okOrder) {
                    $orderId = $pdo->lastInsertId();
                }
            } catch (Throwable $e) {
                
                error_log("shop_confirm: order insert failed: " . $e->getMessage());
            }

            $pdo->commit();

        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        
        reset_user_step($pdo, $chat_id);

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "✅ سفارش با موفقیت ثبت شد!",
                'show_alert'        => false,
            ]);
        }

        
        $textSend  = "✅ <b>سفارش با موفقیت ثبت شد!</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "🧾 <b>شماره سفارش:</b> <code>" . ($orderId ?? $apiOrderId ?? '---') . "</code>\n";
        if ($apiOrderId) {
            $textSend .= "🔖 <b>کد سفارش API:</b> <code>" . htmlspecialchars($apiOrderId) . "</code>\n";
        }
        $textSend .= "📌 <b>سرویس:</b> " . htmlspecialchars($service['name']) . "\n";
        $textSend .= "👤 <b>آیدی هدف:</b> <code>" . htmlspecialchars($target_id) . "</code>\n";
        $textSend .= "🔢 <b>تعداد:</b> " . $count . "\n";
        $textSend .= "📦 <b>تعداد بسته:</b> " . $packages . "\n";
        $textSend .= "💰 <b>مبلغ پرداختی:</b> " . number_format($totalPrice) . " تومان\n";
        $textSend .= "💳 <b>موجودی جدید:</b> " . number_format($newBalance) . " تومان\n\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "🙏 از خرید شما سپاسگزاریم.";

        
        if (!empty($message_id2)) {
            $editResult = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $textSend,
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode(['inline_keyboard' => [
                    [['text' => "🔙 بازگشت به فروشگاه", 'callback_data' => "shop_user"]],
                ]]),
            ]);

            if ($editResult === false) {
                bot('sendMessage', [
                    'chat_id'    => $chat_id,
                    'text'       => $textSend,
                    'parse_mode' => "HTML",
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => $textSend,
                'parse_mode' => "HTML",
            ]);
        }

        return true;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $errorMsg = "shop_confirm Exception: " . $e->getMessage()
                  . " | File: " . $e->getFile()
                  . " | Line: " . $e->getLine()
                  . " | chat_id: $chat_id | service_id: $service_id";

        error_log($errorMsg);

        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ خطایی در ثبت سفارش رخ داد.",
                'show_alert'        => true,
            ]);
        }

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی در ثبت سفارش رخ داد.\n"
                          . "در صورت کسر مبلغ، به پشتیبانی اطلاع دهید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}


function reset_user_step($pdo, $chat_id)
{
    try {
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmt->execute(['chat_id' => $chat_id]);
    } catch (Throwable $e) {
        error_log("reset_user_step Exception: " . $e->getMessage());
    }
}
function back($chat_id, $reply_kb_options, $pdo)
{
    try {
        
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok) {
            error_log("back: failed to update step for chat_id=$chat_id");
        }

        
        $result = bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ بازگشتیم",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options),
        ]);

        if ($result === false) {
            error_log("back: sendMessage (inline) failed for chat_id=$chat_id");
            return false;
        }

        
        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "دکمه کیبورد حذف شد",   
            'reply_markup' => json_encode([
                'remove_keyboard' => true,
            ]),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("back Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}


function sendmessagetouser($chat_id, $pdo, $text, $id_data, $reply_kb_options_back) {
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "📬 پیام خود را برای کاربر ارسال کنید:",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $sqlUpdate = "UPDATE `users` SET `step` = :step WHERE `id` = :id LIMIT 1";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':step' => 'sendmessagetouser_end,' . $id_data,
        ':id' => $chat_id
    ]);
}

function sendmessagetouser_end($chat_id, $pdo, $text, $id_step, $reply_kb_options) {
    bot('sendMessage', [
        'chat_id' => $id_step,
        'text' => "پیام پشتیبانی : $text",
    ]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "📬 پیام شما با موفقیت ارسال شد.",
        'reply_markup' => json_encode($reply_kb_options),
    ]);

    $sqlUpdate = "UPDATE `users` SET `step` = :step WHERE `id` = :id LIMIT 1";
    $stmtUpdate = $pdo->prepare($sqlUpdate);
    $stmtUpdate->execute([
        ':step' => 'none',
        ':id' => $chat_id
    ]);
}


function helptext_user($chat_id, $pdo, $message_id2, $callback_query_id,$reply_kb_options,$help){

$inline_keyboard = [
            [
                ['text' => '🔙 بازگشت', 'callback_data' => 'back']
            ]
        ];

        bot('editMessageText', [
            'chat_id'      => $chat_id,
            'message_id'   => $message_id2,
            'text'         => $help,
            'parse_mode'   => 'HTML',
            'reply_markup' => json_encode(['inline_keyboard' => $inline_keyboard])
        ]);

}

function add_coin_user($chat_id, $message_id2, $pay_setting)
{
    
    if ($pay_setting == "off") {
        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "📬 افزایش موجودی توسط مدیر خاموش میباشد.",
            'parse_mode' => "HTML",
        ]);
        return false;
    }

    try {
        $text = "💰 به بخش افزایش موجودی خوش آمدید\n\n"
              . "👇 از قسمت‌های زیر استفاده کنید:";

        $keyboard = [
            [
                ['text' => "💳 کارت به کارت", 'callback_data' => "carttocart"],
            ],
            [
                ['text' => "🔙 بازگشت", 'callback_data' => "back"],
            ]
        ];

        $reply_markup = json_encode(['inline_keyboard' => $keyboard]);

        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("add_coin_user Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function carttocart($chat_id, $pdo, $reply_kb_options_back, $pay_setting, $cartNumber, $message_id2 = null, $callback_query_id = null)
{
    
    if ($pay_setting == "off") {
        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "📬 افزایش موجودی توسط مدیر خاموش میباشد.",
            'parse_mode' => "HTML",
        ]);
        return false;
    }

    try {
        
        $cartNumber = trim($cartNumber ?? '');

        if ($cartNumber === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ شماره کارت توسط مدیر تنظیم نشده است.\n"
                              . "لطفا بعدا تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        $formattedCard = trim(chunk_split($cartNumber, 4, ' '));

        
        $text  = "💳 <b>پرداخت کارت به کارت</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "👇 لطفا مبلغ مورد نظر را به شماره کارت زیر واریز کنید:\n\n";
        $text .= "💳 <b>شماره کارت:</b>\n";
        $text .= "<code>" . htmlspecialchars($formattedCard) . "</code>\n\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "⚠️ <b>توجه:</b>\n";
        $text .= "• بعد از واریز، روی دکمه <b>تایید</b> بزنید.\n";
        $text .= "• سپس تصویر رسید را ارسال کنید.\n\n";
        $text .= "✅ اگه واریز کردید، روی دکمه زیر بزنید:";

        
        $keyboard = [
            [
                ['text' => "✅ تایید و ارسال رسید", 'callback_data' => "send_receipt"],
            ],
            [
                ['text' => "🔙 بازگشت", 'callback_data' => "back"],
            ]
        ];

        $reply_markup = json_encode(['inline_keyboard' => $keyboard]);

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("carttocart Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}

function send_receipt($chat_id, $pdo, $reply_kb_options_back, $pay_setting, $cartNumber, $message_id2, $callback_query_id)
{
    
    if ($pay_setting == "off") {
        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "📬 افزایش موجودی توسط مدیر خاموش میباشد.",
            'parse_mode' => "HTML",
        ]);
        return false;
    }

    try {
        
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'send_receipt_photo' WHERE `id` = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok) {
            error_log("send_receipt: failed to update step for chat_id=$chat_id");
        }

        
        $text  = "📸 <b>ارسال رسید</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "لطفا <b>تصویر رسید واریز</b> خود را ارسال کنید.\n\n";
        $text .= "⚠️ <b>توجه:</b>\n";
        $text .= "• فقط عکس قبول می‌شود (نه فایل، نه متن).\n";
        $text .= "• عکس باید واضح و خوانا باشد.\n";
        $text .= "• بعد از ارسال، منتظر تایید مدیر باشید.\n\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖";

        
        $keyboard = [
            [
                ['text' => "🔙 بازگشت", 'callback_data' => "back"],
            ]
        ];

        $reply_markup = json_encode(['inline_keyboard' => $keyboard]);

        
        if (!empty($message_id2)) {
            $result = bot('editMessageText', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);

            if ($result === false) {
                bot('sendMessage', [
                    'chat_id'      => $chat_id,
                    'text'         => $text,
                    'parse_mode'   => "HTML",
                    'reply_markup' => $reply_markup,
                ]);
            }
        } else {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => $text,
                'parse_mode'   => "HTML",
                'reply_markup' => $reply_markup,
            ]);
        }

        
        if (!empty($callback_query_id)) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("send_receipt Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('sendMessage', [
            'chat_id'    => $chat_id,
            'text'       => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode' => "HTML",
        ]);

        return false;
    }
}
function send_receipt_photo($chat_id, $pdo, $reply_kb_options, $update, $admin)
{
    try {
        
        if (!isset($update->message->photo) || empty($update->message->photo)) {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => "❌ لطفا فقط <b>عکس</b> ارسال کنید.\n\n"
                                . "فایل، متن، ویس و... قبول نمی‌شود.",
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode($reply_kb_options),
            ]);
            return false;
        }

        $photo      = $update->message->photo ?? null;

        
        
        $largest = end($photo);
        $fileId = $photo[count($photo) - 1]->file_id;

        if (empty($fileId)) {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => "❌ خطا در دریافت عکس، لطفا دوباره تلاش کنید.",
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode($reply_kb_options),
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmt->execute(['chat_id' => $chat_id]);

        
        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ <b>رسید شما دریافت شد</b>\n\n"
                            . "⏳ لطفا منتظر تایید مدیر باشید.\n"
                            . "نتیجه به اطلاع شما خواهد رسید.",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options),
        ]);

        
        if (empty($admin)) {
            error_log("send_receipt_photo: admin is empty for chat_id=$chat_id");
            return false;
        }

        
        $stmtUser = $pdo->prepare("SELECT `id`, `coin`, `number` FROM `users` WHERE `id` = :chat_id LIMIT 1");
        $stmtUser->execute(['chat_id' => $chat_id]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        $caption  = "📸 <b>رسید جدید</b>\n";
        $caption .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $caption .= "👤 <b>کاربر:</b> <code>" . $chat_id . "</code>\n";

        if ($user !== false) {
            if (!empty($user['number'])) {
                $caption .= "📱 <b>شماره:</b> <code>" . htmlspecialchars($user['number']) . "</code>\n";
            }
            $balance = (float)str_replace([',', ' '], '', $user['coin'] ?? '0');
            $caption .= "💰 <b>موجودی فعلی:</b> " . number_format($balance) . " تومان\n";
        }

        $caption .= "\n➖➖➖➖➖➖➖➖➖➖\n\n";
        $caption .= "👇 برای افزایش موجودی روی دکمه زیر بزنید:";

        
        $adminKeyboard = [
            [
                ['text' => "➕ افزایش موجودی", 'callback_data' => "inc_balance:" . $chat_id],
            ]
        ];

        bot('sendPhoto', [
            'chat_id'      => $admin,
            'photo'        => $fileId,
            'caption'      => $caption,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode(['inline_keyboard' => $adminKeyboard]),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("send_receipt_photo Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options),
        ]);

        return false;
    }
}
?>

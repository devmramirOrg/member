<?php

function admin($chat_id, $reply_kb_options_panel){

        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "به پنل مدیریت خوش امدید",
            'parse_mode' => 'Markdown',
            'reply_markup' => json_encode($reply_kb_options_panel)
        ]);
}

function global_message($pdo,$chat_id,$reply_kb_options_back){

bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را بنویسید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'key_hmgani' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function key_hmgani_send($text, $pdo, $chat_id, $reply_kb_options_panel) {
    
    set_time_limit(0);
    ini_set('memory_limit', '512M');
    
    try {
        $stmt = $pdo->prepare("SELECT `id` FROM `users`");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $totalUsers = count($users);
        
        if ($totalUsers == 0) {
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text' => "❌ هیچ کاربری در دیتابیس وجود ندارد.",
                'reply_markup' => json_encode($reply_kb_options_panel)
            ]);
            return;
        }
        
        $startMessage = bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "⏳ شروع ارسال به <b>" . number_format($totalUsers) . "</b> کاربر...\n\n" .
                      "🔄 ارسال در پس‌زمینه انجام می‌شود...",
            'parse_mode' => "HTML"
        ]);
        
        $startMessageId = $startMessage['result']['message_id'] ?? null;
        
       
        $chunkSize = 10; 
        $chunks = array_chunk($users, $chunkSize);
        $childPids = [];
        
        $logFile = sys_get_temp_dir() . '/send_log_' . uniqid() . '.txt';
        
        foreach ($chunks as $chunkIndex => $chunk) {
            $pid = pcntl_fork();
            
            if ($pid == -1) {
                error_log("Failed to fork process for chunk " . $chunkIndex);
                continue;
            } elseif ($pid == 0) {
                
                $childSuccess = 0;
                $childFail = 0;
                
                foreach ($chunk as $user) {
                    $user_id = $user['id'];
                    
                    try {
                        $result = bot('sendMessage', [
                            'chat_id' => $user_id,
                            'text' => $text,
                            'parse_mode' => "HTML",
                        ]);
                        
                        if (isset($result['ok']) && $result['ok'] === true) {
                            $childSuccess++;
                        } else {
                            $childFail++;
                        }
                    } catch (Exception $e) {
                        $childFail++;
                    }
                    
                    usleep(100000);
                }
                
                file_put_contents($logFile, "chunk_{$chunkIndex}:{$childSuccess}:{$childFail}\n", FILE_APPEND);
                
                exit(0);
            } else {
                $childPids[] = $pid;
            }
        }

        
        $status = null;
        foreach ($childPids as $pid) {
            pcntl_waitpid($pid, $status);
        }
     
        
        $successCount = 0;
        $failCount = 0;
        
        if (file_exists($logFile)) {
            $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(':', $line);
                if (count($parts) == 3) {
                    $successCount += intval($parts[1]);
                    $failCount += intval($parts[2]);
                }
            }
            unlink($logFile); 
        }
        
  
        
        $finalText = "✅ <b>ارسال پیام همگانی کامل شد</b>\n";
        $finalText .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        $finalText .= "👥 کل کاربران: <b>" . number_format($totalUsers) . "</b>\n";
        $finalText .= "✅ ارسال موفق: <b>" . number_format($successCount) . "</b>\n";
        $finalText .= "❌ ارسال ناموفق: <b>" . number_format($failCount) . "</b>\n";
        $finalText .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $finalText .= "📅 تاریخ: " . date('Y/m-d H:i:s') . "\n\n";
        $finalText .= "⚡ ارسال به صورت موازی (Async) انجام شد.\n";
        $finalText .= "📊 تعداد فرآیندهای موازی: " . count($chunks);
        
        if ($startMessageId) {
            bot('editMessageText', [
                'chat_id' => $chat_id,
                'message_id' => $startMessageId,
                'text' => $finalText,
                'parse_mode' => "HTML",
                'reply_markup' => json_encode($reply_kb_options_panel)
            ]);
        }
        
        $stmtUpdate = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmtUpdate->execute([':chat_id' => $chat_id]);
        
    } catch (PDOException $e) {
        error_log("Database Error in key_hmgani_send: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "❌ خطای دیتابیس: " . $e->getMessage(),
            'reply_markup' => json_encode($reply_kb_options_panel)
        ]);
        $stmtUpdate = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmtUpdate->execute([':chat_id' => $chat_id]);
    } catch (Exception $e) {
        error_log("Error in key_hmgani_send: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "❌ خطا: " . $e->getMessage(),
            'reply_markup' => json_encode($reply_kb_options_panel)
        ]);
        $stmtUpdate = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE `id` = :chat_id LIMIT 1");
        $stmtUpdate->execute([':chat_id' => $chat_id]);
    }
}

function suppprt_result($pdo,$chat_id,$reply_kb_options_back){

$stmt = $pdo->prepare("UPDATE `users` SET `step` = 'suppprt_result_send' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);

    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "👤 کاربری که میخای براش پیام بفرستی پیام را به صورت زیر بنویس\nid,message",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);
    
}

function suppprt_result_send($text,$pdo,$chat_id,$reply_kb_options_panel){

$stmt = $pdo->prepare("UPDATE `users` SET `step`='none' WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $chat_id]);

    $text_admin = explode(",", $text, 2); 
    $user_id = trim($text_admin[0]);
    $msg = trim($text_admin[1]);

    bot('sendMessage', [
        'chat_id' => $user_id,
        'text' => "👨‍💻 یک پیام از طرف مدیریت براتون امد

📝 : $msg",
    ]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ انجام شد",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);
    
}
function global_forward($pdo,$chat_id,$reply_kb_options_back){

bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را فوروارد کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'key_forvard' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function key_forvard_send($text,$pdo,$chat_id,$reply_kb_options_panel,$message_id){

$stmt = $pdo->prepare("UPDATE `users` SET `step`='none' WHERE `id` = :chat_id LIMIT 1");
    $stmt->execute([':chat_id' => $chat_id]);

    $stmt = $pdo->query("SELECT `id` FROM `users`");
    while ($row = $stmt->fetch()) {
        bot('ForwardMessage', [
            'chat_id' => $row['id'],
            'from_chat_id' => $chat_id,
            'message_id' => $message_id,
        ]);
    }

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ انجام شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);
}

function Statistics($pdo, $chat_id) {
    
    try {

        
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM `users`");
        $stmt->execute();
        $total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        $today = date('Y-m-d');
        $stmt = $pdo->prepare("SELECT COUNT(*) as today FROM `users` WHERE `date` = ?");
        $stmt->execute([$today]);
        $today_users = $stmt->fetch(PDO::FETCH_ASSOC)['today'] ?? 0;
        
        $seven_days_ago = date('Y-m-d', strtotime('-7 days'));
        $stmt = $pdo->prepare("SELECT COUNT(*) as week FROM `users` WHERE `date` >= ?");
        $stmt->execute([$seven_days_ago]);
        $week_users = $stmt->fetch(PDO::FETCH_ASSOC)['week'] ?? 0;
        
        $thirty_days_ago = date('Y-m-d', strtotime('-30 days'));
        $stmt = $pdo->prepare("SELECT COUNT(*) as month FROM `users` WHERE `date` >= ?");
        $stmt->execute([$thirty_days_ago]);
        $month_users = $stmt->fetch(PDO::FETCH_ASSOC)['month'] ?? 0;
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as active FROM `users` WHERE `step` != 'none'");
        $stmt->execute();
        $active_users = $stmt->fetch(PDO::FETCH_ASSOC)['active'] ?? 0;
        
        $inactive_users = $total_users - $active_users;
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as ban FROM `users` WHERE `account` = 'ban'");
        $stmt->execute();
        $banned_users = $stmt->fetch(PDO::FETCH_ASSOC)['ban'] ?? 0;
        
 

        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM `channels`");
        $stmt->execute();
        $total_channels = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
     


        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM `admin`");
        $stmt->execute();
        $total_admins = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
      
        
        $stmt = $pdo->prepare("SELECT * FROM `setting` LIMIT 1");
        $stmt->execute();
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $bot_status = ($settings && $settings['bot'] == 'on') ? '🟢 روشن' : '🔴 خاموش';
        $support_status = ($settings && $settings['support'] == 'on') ? '🟢 فعال' : '🔴 غیرفعال';
        $join_status = ($settings && $settings['join'] == 'on') ? '🟢 فعال' : '🔴 غیرفعال';
        
        
        
        
        
        $text = "📊 <b>آمار جامع ربات</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $text .= "👥 <b>آمار کاربران</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "👤 کل کاربران: <b>" . number_format($total_users) . "</b>\n";
        $text .= "🟢 کاربران فعال: <b>" . number_format($active_users) . "</b>\n";
        $text .= "🔴 کاربران غیرفعال: <b>" . number_format($inactive_users) . "</b>\n";
        $text .= "🚫 کاربران مسدود: <b>" . number_format($banned_users) . "</b>\n\n";
        
        $text .= "📈 <b>آمار رشد کاربران</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "📅 امروز: <b>" . number_format($today_users) . "</b> کاربر\n";
        $text .= "📆 ۷ روز اخیر: <b>" . number_format($week_users) . "</b> کاربر\n";
        $text .= "📊 ۳۰ روز اخیر: <b>" . number_format($month_users) . "</b> کاربر\n\n";
        
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "📡 کل کانال‌ها: <b>" . number_format($total_channels) . "</b>\n\n";
        
        $text .= "🔘 <b>آمار دکمه‌ها</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";        
        $text .= "👨‍💼 <b>آمار ادمین‌ها</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "🛡️ تعداد ادمین‌ها: <b>" . number_format($total_admins) . "</b>\n\n";
        
        $text .= "⚙️ <b>وضعیت ربات</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "🤖 وضعیت ربات: <b>" . $bot_status . "</b>\n";
        $text .= "💬 وضعیت پشتیبانی: <b>" . $support_status . "</b>\n";
        $text .= "📢 وضعیت جوین: <b>" . $join_status . "</b>\n";
        
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $text .= "📅 تاریخ: " . date('Y/m/d H:i:s');
        
   
        $inline_keyboard = [
            [
                ['text' => "🔄 بروزرسانی", 'callback_data' => "refresh_statistics"]
            ],
            [
                ['text' => "🔙 بازگشت به پنل ادمین", 'callback_data' => "back_to_admin"]
            ]
        ];
        
       
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => "HTML",
            'reply_markup' => json_encode([
                'inline_keyboard' => $inline_keyboard
            ])
        ]);
        
    } catch (PDOException $e) {
        error_log("Statistics error: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "❌ خطا در دریافت آمار: " . $e->getMessage(),
        ]);
    } catch (Exception $e) {
        error_log("Statistics error: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "❌ خطا: " . $e->getMessage(),
        ]);
    }
}
function kasrAdmin($pdo,$chat_id,$reply_kb_options_back){

    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "👤 ایدی عددی کاربر را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'kasr_admin' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function ad_admin($pdo,$chat_id,$reply_kb_options_back){
    
    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "👤 ایدی عددی کاربر را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'add_admin' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function kasr_admin_send($text,$pdo,$chat_id,$reply_kb_options_panel){

    $user_id = trim($text);

    $stmt = $pdo->prepare("DELETE FROM `admin` WHERE `id` = :id");
    $stmt->execute([':id' => $user_id]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ کاربر با موفقیت از ادمین حذف شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    bot('sendMessage', [
        'chat_id' => $text,
        'text' => "✅ مدیر شما را از مدیریت حذف کرد",
        'parse_mode' => "HTML",
    ]);
    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $chat_id]);

    
}

function add_admin_send($text,$pdo,$chat_id,$reply_kb_options_panel){

    $user_id = trim($text);

    $stmt = $pdo->prepare("INSERT INTO `admin` (`id`) VALUES (:id)");
    $stmt->execute([':id' => $user_id]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ کاربر با موفقیت به عنوان ادمین اضافه شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    bot('sendMessage', [
        'chat_id' => $user_id,
        'text' => "✅ شما توسط مالک ربات به عنوان ادمین اضافه شدید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);
    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $chat_id]);

    
}

function onbot($pdo, $chat_id,$admin){

if ($chat_id == $admin){

    $stmt = $pdo->prepare("UPDATE `setting` SET `bot` = 'on' WHERE 1");
    $stmt->execute();

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ ربات با موفقیت روشن شد",
        'parse_mode' => "HTML",
    ]);
    }else {
        
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "❌ شما اجازه دسترسی به این بخش را ندارید",
            'parse_mode' => "HTML",
        ]);
    }
}

function offbot($pdo, $chat_id,$admin){

if ($chat_id == $admin){

    $stmt = $pdo->prepare("UPDATE `setting` SET `bot` = 'off' WHERE 1");
    $stmt->execute();

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ ربات با موفقیت خاموش شد",
        'parse_mode' => "HTML",
    ]);
}else {
    
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "❌ شما اجازه دسترسی به این بخش را ندارید",
        'parse_mode' => "HTML",
    ]);
}
}

function banUser($pdo, $chat_id, $reply_kb_options_back){

    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "👤 ایدی عددی کاربر را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'ban_user' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function unbanU($pdo, $chat_id, $reply_kb_options_back){

    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "👤 ایدی عددی کاربر را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'unban_user' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function ban_user_send($text,$pdo,$chat_id,$reply_kb_options_panel){

    $user_id = trim($text);

    $stmt = $pdo->prepare("UPDATE `users` SET `account` = 'ban' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $text]);
    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);



    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ کاربر با موفقیت بن شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    bot('sendMessage', [
        'chat_id' => $user_id,
        'text' => "❌ شما توسط مدیریت ربات بن شدید",
        'parse_mode' => "HTML",
    ]);
}

function unban_user_send($text,$pdo,$chat_id,$reply_kb_options_panel){

    $user_id = trim($text);

    $stmt = $pdo->prepare("UPDATE `users` SET `account` = 'ok' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $text]);
    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ کاربر با موفقیت از بن خارج شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    bot('sendMessage', [
        'chat_id' => $user_id,
        'text' => "✅ شما توسط مدیریت ربات از بن خارج شدید",
        'parse_mode' => "HTML",
    ]);
}

function motonSeting($chat_id){
       
  bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "👤 به تنظیمات متن ها خوش امدید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [
                    ['text' => "📩 استارت", 'callback_data' => "start_Txt"]
                ],
                [
                    ['text' => "📩 قوانین", 'callback_data' => "rules_Txt"]
                ],
                [
                    ['text' => "📩 راهنما", 'callback_data' => "help_Txt"]
                ],
                [
                    ['text' => "📩 پشتیبانی", 'callback_data' => "support_Txt"]
                ],
                [
                    ['text' => "📩 جوین", 'callback_data' => "join_Txt"]
                ]
            ]
        ])
    ]);
}

function support_Txt($chat_id,$reply_kb_options_back,$pdo){

    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'support_Txt_end' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function adminSetting($chat_id, $pdo) {
    
    
    $admins = get_admins_list($pdo);
    $admin_count = count($admins);
    
    $text = "👥 <b>مدیریت ادمین‌ها</b>\n";
    $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    $text .= "📊 تعداد ادمین‌ها: <b>" . $admin_count . "</b>\n";
    $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    $text .= "از دکمه‌های زیر برای مدیریت ادمین‌ها استفاده کنید:\n\n";
    
    
    if ($admin_count > 0) {
        $text .= "📋 <b>لیست ادمین‌ها:</b>\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        $index = 1;
        foreach ($admins as $admin_id) {
            
            $admin_name = get_user_name($pdo, $admin_id);
            $text .= "{$index}. 🆔 <code>{$admin_id}</code>";
            if (!empty($admin_name)) {
                $text .= " - {$admin_name}";
            }
            $text .= "\n";
            $index++;
        }
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    } else {
        $text .= "⚠️ هیچ ادمینی ثبت نشده است.\n";
        $text .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
    
    
    $inline_keyboard = [];
    
    
    
    if ($admin_count > 0) {
        foreach ($admins as $admin_id) {
            
            $short_id = mb_substr($admin_id, 0, 8);
            $admin_name = get_user_name($pdo, $admin_id);
            $button_text = "🗑️ حذف " . $short_id;
            if (!empty($admin_name)) {
                $button_text = "🗑️ حذف " . $admin_name;
            }
            $inline_keyboard[] = [
                ['text' => $button_text, 'callback_data' => "delete_admins:$admin_id"]
            ];
        }
    }
    
    
    $inline_keyboard[] = [
        ['text' => "🔙 بازگشت به پنل ادمین", 'callback_data' => "back_to_admin"]
    ];
    
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => $inline_keyboard
        ])
    ]);
}





function get_admins_list($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT `id` FROM `admin` ORDER BY `id` ASC");
        $stmt->execute();
        $admins = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $admins ?: [];
    } catch (PDOException $e) {
        error_log("get_admins_list error: " . $e->getMessage());
        return [];
    }
}





function get_user_name($pdo, $user_id) {
    try {
        
        $stmt = $pdo->prepare("SELECT `first_name`, `username` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            $name = $user['first_name'] ?? '';
            if (!empty($user['username'])) {
                $name = '@' . $user['username'];
            }
            return $name;
        }
        
        
        global $token;
        $url = "https://api.telegram.org/bot$token/getChat?chat_id=$user_id";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response) {
            $result = json_decode($response, true);
            if (isset($result['ok']) && $result['ok'] === true) {
                $first_name = $result['result']['first_name'] ?? '';
                $username = $result['result']['username'] ?? '';
                if (!empty($username)) {
                    return '@' . $username;
                }
                return $first_name;
            }
        }
        
        return '';
    } catch (PDOException $e) {
        error_log("get_user_name error: " . $e->getMessage());
        return '';
    }
}


function delete_admins($update,$chat_id, $pdo, $admin_id, $message_id2 = null) {
   
    
    try {
        
        $stmt = $pdo->prepare("SELECT `id` FROM `admin` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$admin) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $update->callback_query->id ?? null,
                'text' => "❌ ادمین مورد نظر یافت نشد.",
                'show_alert' => true
            ]);
            return;
        }
        
        
        $stmt = $pdo->prepare("DELETE FROM `admin` WHERE `id` = :id LIMIT 1");
        $stmt->execute([':id' => $admin_id]);
        
        
        bot('answerCallbackQuery', [
            'callback_query_id' => $update->callback_query->id ?? null,
            'text' => "✅ ادمین با موفقیت حذف شد",
            'show_alert' => false
        ]);
        
        
        $admin_name = get_user_name($pdo, $admin_id);
        $name_text = !empty($admin_name) ? " ({$admin_name})" : "";
        
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text' => "✅ ادمین با آیدی <code>$admin_id</code>{$name_text} با موفقیت حذف شد.",
            'parse_mode' => "HTML",
        ]);
        
        
        bot('sendMessage', [
            'chat_id' => $admin_id,
            'text' => "⚠️ دسترسی ادمین شما حذف شد.",
            'parse_mode' => "HTML",
        ]);
        
        
        adminSetting($chat_id, $pdo);
        
    } catch (PDOException $e) {
        error_log("delete_admin error: " . $e->getMessage());
        bot('answerCallbackQuery', [
            'callback_query_id' => $update->callback_query->id ?? null,
            'text' => "❌ خطا در حذف ادمین",
            'show_alert' => true
        ]);
    }
}

function back_to_admin_setting($chat_id, $pdo, $message_id2 = null) {
    if ($message_id2) {
        
        adminSetting($chat_id, $pdo);
    } else {
        adminSetting($chat_id, $pdo);
    }
}

function support_Txt_end($text, $pdo, $chat_id, $reply_kb_options_panel){

    $stmt = $pdo->prepare("UPDATE `texts` SET `support` = :text WHERE 1");
    $stmt->execute(['text' => $text]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ متن پشتیبانی با موفقیت تغییر کرد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}
function rules_Txt($chat_id,$reply_kb_options_back,$pdo){
    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'rules_Txt_end' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function rules_Txt_end($text,$pdo,$chat_id,$reply_kb_options_panel){
    $stmt = $pdo->prepare("UPDATE `texts` SET `rules` = :text WHERE 1");
    $stmt->execute(['text' => $text]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ متن قوانین با موفقیت تغییر کرد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function help_Txt($chat_id,$reply_kb_options_back,$pdo){
    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'help_Txt_end' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function help_Txt_end($text,$pdo,$chat_id,$reply_kb_options_panel){
    $stmt = $pdo->prepare("UPDATE `texts` SET `help` = :text WHERE 1");
    $stmt->execute(['text' => $text]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ متن راهنما با موفقیت تغییر کرد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function join_Txt($chat_id,$reply_kb_options_back,$pdo){
    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'join_Txt_end' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function join_Txt_end($text,$pdo,$chat_id,$reply_kb_options_panel){
    $stmt = $pdo->prepare("UPDATE `texts` SET `join` = :text WHERE 1");
    $stmt->execute(['text' => $text]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ متن جوین با موفقیت تغییر کرد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function start_Txt($chat_id,$reply_kb_options_back,$pdo){
    bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 پیام خود را ارسال کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'start_Txt_end' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function start_Txt_end($text,$pdo,$chat_id,$reply_kb_options_panel){
    $stmt = $pdo->prepare("UPDATE `texts` SET `start` = :text WHERE 1");
    $stmt->execute(['text' => $text]);

    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "✅ متن استارت با موفقیت تغییر کرد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);

    $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
    $stmt->execute(['chat_id' => $chat_id]);
}

function setingbot($chat_id){


  bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "👤 به تنظیمات ربات خوش امدید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [
                    ['text' => "📢 کانال جوین", 'callback_data' => "chaneljoinseting"],
                    ['text' => "📢 تبلیغات", 'callback_data' => "advertisementseting"],
                ],
                [
                    ['text' => "📢 مدیریت سرویس", 'callback_data' => "servisseting"],
                ],

            ]
        ])
    ]);
}
function servisseting($chat_id){
    bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "👤 به سرویس های ربات خوش آمدید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [
                    ['text' => "📢 اضافه کردن", 'callback_data' => "addservies"],
                ],
            ]
        ])
    ]);
}

function srvissetting_edit($chat_id,$pdo){

}

function addservies($chat_id,$pdo){

bot('sendMessage', [
        'chat_id' => $chat_id,
        'text' => "👤 به سرویس های ربات خوش امدید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode([
            'inline_keyboard' => [
                [
                    ['text' => "📢 اضافه کردن اصلی", 'callback_data' => "addservies_Sa"],
                    ['text' => "📢 حذف کردن اصلی", 'callback_data' => "deletserves_Sa"],
                ],
                [
                    ['text' => "📢 اضافه کردن فرعی", 'callback_data' => "addservies_Sf"],
                    ['text' => "📢 حذف کردن فرعی", 'callback_data' => "deletserves_Sf"],
                ],

            ]
        ])
    ]);
}

function deletserves($chat_id,$pdo){


}

function deletserves_Sf($chat_id, $pdo){
try {
        
        $stmt = $pdo->prepare("SELECT `id`, `name`, `desciption` FROM `servicesF` ORDER BY `name` ASC");
        $stmt->execute();
        $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

        
        if (empty($services)) {
            $keyboard = [
                [
                    ['text' => "🔙 بازگشت", 'callback_data' => "back"],
                ]
            ];

            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => "📂 <b>حذف سرویس‌های اصلی</b>\n\n"
                                . "❌ هیچ سرویس فرعی ثبت نشده است.",
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
            ]);

            return true;
        }

        
        $text  = "📂 <b>حذف سرویس‌های اصلی</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "👇 روی دکمه <b>🗑 حذف</b> کنار هر سرویس بزنید:\n\n";
        $text .= "📊 تعداد سرویس‌ها: <b>" . count($services) . "</b>";

        
        $keyboard = [];

        foreach ($services as $service) {
            $serviceId   = $service['id'];
            $serviceName = htmlspecialchars($service['name']);

            $keyboard[] = [
                [
                    'text'          => "📦 " . $serviceName,
                    'callback_data' => "show_service_F:" . $serviceId,
                ],
                [
                    'text'          => "🗑 حذف",
                    'callback_data' => "delete_service_F:" . $serviceId,
                ],
            ];
        }

        
        $keyboard[] = [
            ['text' => "🔙 بازگشت", 'callback_data' => "back"],
        ];

        
        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $text,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("deletserves_Sa Exception: " . $e->getMessage()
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
function deletserves_Sa($chat_id, $pdo)
{
    try {
        
        $stmt = $pdo->prepare("SELECT `id`, `name`, `desciption` FROM `servicesA` ORDER BY `name` ASC");
        $stmt->execute();
        $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

        
        if (empty($services)) {
            $keyboard = [
                [
                    ['text' => "🔙 بازگشت", 'callback_data' => "back"],
                ]
            ];

            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => "📂 <b>حذف سرویس‌های اصلی</b>\n\n"
                                . "❌ هیچ سرویس اصلی ثبت نشده است.",
                'parse_mode'   => "HTML",
                'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
            ]);

            return true;
        }

        
        $text  = "📂 <b>حذف سرویس‌های اصلی</b>\n";
        $text .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $text .= "👇 روی دکمه <b>🗑 حذف</b> کنار هر سرویس بزنید:\n\n";
        $text .= "📊 تعداد سرویس‌ها: <b>" . count($services) . "</b>";

        
        $keyboard = [];

        foreach ($services as $service) {
            $serviceId   = $service['id'];
            $serviceName = htmlspecialchars($service['name']);

            $keyboard[] = [
                [
                    'text'          => "📦 " . $serviceName,
                    'callback_data' => "show_service_A:" . $serviceId,
                ],
                [
                    'text'          => "🗑 حذف",
                    'callback_data' => "delete_service_A:" . $serviceId,
                ],
            ];
        }

        
        $keyboard[] = [
            ['text' => "🔙 بازگشت", 'callback_data' => "back"],
        ];

        
        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $text,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("deletserves_Sa Exception: " . $e->getMessage()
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
function addservies_Sf($chat_id, $pdo, $reply_kb_options_back){

try {
        $result = bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ نام سرویس را وارد کنید",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_back),
        ]);

        if ($result === false) {
            error_log("addservies_Sa: sendMessage failed for chat_id=$chat_id");
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_name' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa: failed to update step for chat_id=$chat_id");
            return false;
        }

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_name($chat_id, $pdo, $text, $reply_kb_options_back){

try {
        $text = trim($text);

        if ($text === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ نام سرویس نمی‌تواند خالی باشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }



        $stmt = $pdo->prepare("SELECT * FROM `servicesF` WHERE `name` = :name LIMIT 1");
        $stmt->execute(['name' => $text]);
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($settings === false) {
            $uid = uniqid();

            $sqlInsert = "INSERT INTO `servicesF` (`id`, `name`, `desciption`, `lowest`, `most`, `coin`, `InitialValue`, `OriginalProduct`, `servisId`, `ProductId`) 
                          VALUES (:id, :names, 'none', 'none', 'none', 'none', 'none', 'none', 'none', 'none')";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $ok = $stmtInsert->execute([
                ':id'   => $uid,
                ':names' => $text,
            ]);

            if (!$ok) {
                error_log("addservies_Sa_name: insert failed for chat_id=$chat_id, name=$text");
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text'    => "❌ خطا در ذخیره سرویس، لطفا دوباره تلاش کنید.",
                ]);
                return false;
            }

            $send = bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "✅ توضیحات سرویس را وارد کنید",
                'parse_mode' => "HTML",
            ]);

            if ($send === false) {
                error_log("addservies_Sa_name: sendMessage (desc prompt) failed for chat_id=$chat_id");
                return false;
            }

            $stmt = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE id = :chat_id LIMIT 1");
            $ok   = $stmt->execute([
                'step'    => "addservies_Sf_name_end,$uid",
                'chat_id' => $chat_id,
            ]);

            if (!$ok || $stmt->rowCount() === 0) {
                error_log("addservies_Sa_name: failed to update step for chat_id=$chat_id");
                return false;
            }

            return true;
        } else {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "✅ این نام سرویس قبلا ثبت شده",
                'parse_mode' => "HTML",
            ]);
            return false;
        }
    } catch (Throwable $e) {
        error_log("addservies_Sa_name Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_name_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){


try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `desciption` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره توضیحات، لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_most_end,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ حداکثر سفارش را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_most_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `most` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره حداکثر لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_lowest_end,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ حداقل سفارش را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_lowest_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `lowest` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_coin_end,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ مبلغ سفارش را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_coin_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `coin` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_InitialValue_end,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ مقدار اولیه مبلغ را وارد کنید این مقدار اینطوریه مثلا شما قیمت رو تنظیم کردید 1000 تومان این مقدار یعنی مثلا هر 100 سفارش 1000 تومان",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_InitialValue_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `InitialValue` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_OriginalProduct,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ نام سرویس اصلی را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_OriginalProduct($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `OriginalProduct` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_servisId,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ نام سرویس در api را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sf_servisId($chat_id, $pdo, $text, $reply_kb_options_back,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `servisId` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sf_ProductId,$id_step' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ پروداکت ایدی را وارد کنید",
            'parse_mode'   => "HTML",
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function check_user($pdo, $chat_id, $reply_kb_options_back){

$stmt = $pdo->prepare("UPDATE `users` SET `step` = 'checkA_end' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

         bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 ایدی عددی را وارد کنید",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_back),
    ]);
}
function checkA_end($chat_id, $pdo, $text, $reply_kb_options_panel)
{
    try {
        $text = trim($text);

        
        $text = str_replace(
            ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹',
             '٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
            ['0','1','2','3','4','5','6','7','8','9',
             '0','1','2','3','4','5','6','7','8','9'],
            $text
        );

        
        if (!is_numeric($text) || (int)$text <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ لطفا یک آیدی عددی معتبر وارد کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $target_id = (int)$text;

        
        $stmt = $pdo->prepare("SELECT `id`, `coin`, `account`, `number` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('sendMessage', [
                'chat_id'      => $chat_id,
                'text'         => "❌ کاربری با این آیدی یافت نشد.",
                'parse_mode'   => "HTML",
            ]);
            return false;
        }

        
        $account = strtolower(trim($user['account'] ?? 'none'));

        if ($account === 'ban' || $account === 'banned') {
            $statusText  = "🚫 <b>وضعیت:</b> بن شده";
            $banButton   = ['text' => "✅ آن بن کردن", 'callback_data' => "unban_user:" . $target_id];
        } else {
            $statusText  = "✅ <b>وضعیت:</b> آزاد";
            $banButton   = ['text' => "🚫 بن کردن", 'callback_data' => "ban_user:" . $target_id];
        }

        
        $balance = (float)str_replace([',', ' '], '', $user['coin'] ?? '0');

        
        $textSend  = "👤 <b>اطلاعات کاربر</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "🆔 <b>آیدی:</b> <code>" . $user['id'] . "</code>\n";
        if (!empty($user['number'])) {
            $textSend .= "📱 <b>شماره:</b> <code>" . htmlspecialchars($user['number']) . "</code>\n";
        }
        $textSend .= "💰 <b>موجودی:</b> " . number_format($balance) . " تومان\n";
        $textSend .= $statusText . "\n\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "👇 یکی از گزینه‌ها را انتخاب کنید:";

        
        $keyboard = [
            [
                $banButton,
            ],
            [
                ['text' => "➕ افزایش موجودی", 'callback_data' => "inc_balance:" . $target_id],
                ['text' => "➖ کاهش موجودی",  'callback_data' => "dec_balance:" . $target_id],
            ],
            [
                ['text' => "🔙 بازگشت", 'callback_data' => "back"],
            ]
        ];

        
        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $textSend,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
        ]);

        bot('sendMessage',[
        'chat_id' => $chat_id,
        'text' => "📝 انجام شد",
        'parse_mode' => "HTML",
        'reply_markup' => json_encode($reply_kb_options_panel),
    ]);
        return true;

    } catch (Throwable $e) {
        error_log("checkA_end Exception: " . $e->getMessage()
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

function ban_user($chat_id, $pdo, $id_data, $message_id2, $callback_query_id)
{
    try {
        $target_id = (int)$id_data;

        if ($target_id <= 0) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ آیدی نامعتبر است.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT `id`, `account` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ کاربری با این آیدی یافت نشد.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("UPDATE `users` SET `account` = 'ban' WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute(['id' => $target_id]);

        if (!$ok) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ خطا در بن کردن کاربر.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "🚫 کاربر بن شد.",
            'show_alert'        => false,
        ]);

        
        if (!empty($message_id2)) {
            $keyboard = [
                [
                    ['text' => "✅ آن بن کردن", 'callback_data' => "unban_user:" . $target_id],
                ],
                [
                    ['text' => "➕ افزایش موجودی", 'callback_data' => "inc_balance:" . $target_id],
                    ['text' => "➖ کاهش موجودی",  'callback_data' => "dec_balance:" . $target_id],
                ],
                [
                    ['text' => "🔙 بازگشت", 'callback_data' => "back"],
                ]
            ];

            bot('editMessageReplyMarkup', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("ban_user Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "❌ خطایی رخ داد.",
            'show_alert'        => true,
        ]);

        return false;
    }
}
function unban_user($chat_id, $pdo, $id_data, $message_id2, $callback_query_id)
{
    try {
        $target_id = (int)$id_data;

        if ($target_id <= 0) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ آیدی نامعتبر است.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT `id`, `account` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ کاربری با این آیدی یافت نشد.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        $stmt = $pdo->prepare("UPDATE `users` SET `account` = 'none' WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute(['id' => $target_id]);

        if (!$ok) {
            bot('answerCallbackQuery', [
                'callback_query_id' => $callback_query_id,
                'text'              => "❌ خطا در آن بن کردن کاربر.",
                'show_alert'        => true,
            ]);
            return false;
        }

        
        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "✅ کاربر آن بن شد.",
            'show_alert'        => false,
        ]);

        
        if (!empty($message_id2)) {
            $keyboard = [
                [
                    ['text' => "🚫 بن کردن", 'callback_data' => "ban_user:" . $target_id],
                ],
                [
                    ['text' => "➕ افزایش موجودی", 'callback_data' => "inc_balance:" . $target_id],
                    ['text' => "➖ کاهش موجودی",  'callback_data' => "dec_balance:" . $target_id],
                ],
                [
                    ['text' => "🔙 بازگشت", 'callback_data' => "back"],
                ]
            ];

            bot('editMessageReplyMarkup', [
                'chat_id'      => $chat_id,
                'message_id'   => $message_id2,
                'reply_markup' => json_encode(['inline_keyboard' => $keyboard]),
            ]);
        }

        return true;

    } catch (Throwable $e) {
        error_log("unban_user Exception: " . $e->getMessage()
                . " | File: " . $e->getFile()
                . " | Line: " . $e->getLine());

        bot('answerCallbackQuery', [
            'callback_query_id' => $callback_query_id,
            'text'              => "❌ خطایی رخ داد.",
            'show_alert'        => true,
        ]);

        return false;
    }
}


function inc_balance($chat_id, $pdo, $id_data, $reply_kb_options_back)
{
    try {
        $target_id = (int)$id_data;

        if ($target_id <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی نامعتبر است.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE `id` = :chat_id LIMIT 1");
        $stmt->execute([
            'step'    => "inc_balance_end," . $target_id,
            'chat_id' => $chat_id,
        ]);

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "📝 مبلغ را وارد کنید\n\n"
                            . "👤 آیدی هدف: <code>" . $target_id . "</code>",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_back),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("inc_balance Exception: " . $e->getMessage());
        return false;
    }
}


function dec_balance($chat_id, $pdo, $id_data, $reply_kb_options_back)
{
    try {
        $target_id = (int)$id_data;

        if ($target_id <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی نامعتبر است.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE `id` = :chat_id LIMIT 1");
        $stmt->execute([
            'step'    => "dec_balance_end," . $target_id,
            'chat_id' => $chat_id,
        ]);

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "📝 مبلغ را وارد کنید\n\n"
                            . "👤 آیدی هدف: <code>" . $target_id . "</code>",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_back),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("dec_balance Exception: " . $e->getMessage());
        return false;
    }
}


function inc_balance_end($chat_id, $pdo, $text, $reply_kb_options_panel, $id_step)
{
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

        
        if (!is_numeric($text) || (float)$text <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ لطفا یک عدد معتبر وارد کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $amount = (float)$text;

        
        $target_id = (int)$id_step;

        if ($target_id <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی هدف نامعتبر است، لطفا دوباره شروع کنید.",
                'parse_mode' => "HTML",
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT `id`, `coin` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ کاربری با آیدی <code>" . $target_id . "</code> یافت نشد.",
                'parse_mode' => "HTML",
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $currentBalance = (float)str_replace([',', ' '], '', $user['coin'] ?? '0');
        $newBalance     = $currentBalance + $amount;

        
        $stmt = $pdo->prepare("UPDATE `users` SET `coin` = :coin WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'coin' => (string)$newBalance,
            'id'   => $target_id,
        ]);

        if (!$ok) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ خطا در ذخیره موجودی.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        reset_user_step($pdo, $chat_id);

        
        $textSend  = "✅ <b>موجودی افزایش یافت</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "👤 <b>آیدی کاربر:</b> <code>" . $target_id . "</code>\n";
        $textSend .= "➕ <b>مبلغ افزوده:</b> " . number_format($amount) . " تومان\n";
        $textSend .= "💰 <b>موجودی قبلی:</b> " . number_format($currentBalance) . " تومان\n";
        $textSend .= "💳 <b>موجودی جدید:</b> " . number_format($newBalance) . " تومان";

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $textSend,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_panel),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("inc_balance_end Exception: " . $e->getMessage()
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


function dec_balance_end($chat_id, $pdo, $text, $reply_kb_options_panel, $id_step)
{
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

        
        if (!is_numeric($text) || (float)$text <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ لطفا یک عدد معتبر وارد کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $amount = (float)$text;

        
        $target_id = (int)$id_step;

        if ($target_id <= 0) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ آیدی هدف نامعتبر است، لطفا دوباره شروع کنید.",
                'parse_mode' => "HTML",
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $stmt = $pdo->prepare("SELECT `id`, `coin` FROM `users` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $target_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ کاربری با آیدی <code>" . $target_id . "</code> یافت نشد.",
                'parse_mode' => "HTML",
            ]);
            reset_user_step($pdo, $chat_id);
            return false;
        }

        
        $currentBalance = (float)str_replace([',', ' '], '', $user['coin'] ?? '0');

        
        if ($amount > $currentBalance) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ <b>مبلغ کسر بیشتر از موجودی کاربر است!</b>\n\n"
                              . "💰 موجودی فعلی: <b>" . number_format($currentBalance) . "</b> تومان\n"
                              . "➖ مبلغ درخواستی: <b>" . number_format($amount) . "</b> تومان\n\n"
                              . "✏️ لطفا مبلغ کمتری وارد کنید:",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $newBalance = $currentBalance - $amount;

        
        $stmt = $pdo->prepare("UPDATE `users` SET `coin` = :coin WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'coin' => (string)$newBalance,
            'id'   => $target_id,
        ]);

        if (!$ok) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ خطا در ذخیره موجودی.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        
        reset_user_step($pdo, $chat_id);

        
        $textSend  = "✅ <b>موجودی کاهش یافت</b>\n";
        $textSend .= "➖➖➖➖➖➖➖➖➖➖\n\n";
        $textSend .= "👤 <b>آیدی کاربر:</b> <code>" . $target_id . "</code>\n";
        $textSend .= "➖ <b>مبلغ کسر شده:</b> " . number_format($amount) . " تومان\n";
        $textSend .= "💰 <b>موجودی قبلی:</b> " . number_format($currentBalance) . " تومان\n";
        $textSend .= "💳 <b>موجودی جدید:</b> " . number_format($newBalance) . " تومان";

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => $textSend,
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_panel),
        ]);

        return true;

    } catch (Throwable $e) {
        error_log("dec_balance_end Exception: " . $e->getMessage()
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



function addservies_Sf_ProductId($chat_id, $pdo, $text, $reply_kb_options_panel,$id_step){

try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesF` SET `ProductId` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره مبلغ لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ سرویس اضافه شد",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_panel),
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}
function addservies_Sa($chat_id, $pdo, $reply_kb_options_back)
{
    try {
        $result = bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ نام سرویس را وارد کنید",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_back),
        ]);

        if ($result === false) {
            error_log("addservies_Sa: sendMessage failed for chat_id=$chat_id");
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'addservies_Sa_name' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa: failed to update step for chat_id=$chat_id");
            return false;
        }

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sa_name($chat_id, $pdo, $text, $reply_kb_options_back)
{
    try {
        $text = trim($text);

        if ($text === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ نام سرویس نمی‌تواند خالی باشد.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("SELECT * FROM `servicesA` WHERE `name` = :name LIMIT 1");
        $stmt->execute(['name' => $text]);
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($settings === false) {
            $uid = uniqid();

            $sqlInsert = "INSERT INTO `servicesA` (`id`, `name`, `desciption`) 
                          VALUES (:id, :name, 'none')";
            $stmtInsert = $pdo->prepare($sqlInsert);
            $ok = $stmtInsert->execute([
                ':id'   => $uid,
                ':name' => $text,
            ]);

            if (!$ok) {
                error_log("addservies_Sa_name: insert failed for chat_id=$chat_id, name=$text");
                bot('sendMessage', [
                    'chat_id' => $chat_id,
                    'text'    => "❌ خطا در ذخیره سرویس، لطفا دوباره تلاش کنید.",
                ]);
                return false;
            }

            $send = bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "✅ توضیحات سرویس را وارد کنید",
                'parse_mode' => "HTML",
            ]);

            if ($send === false) {
                error_log("addservies_Sa_name: sendMessage (desc prompt) failed for chat_id=$chat_id");
                return false;
            }

            $stmt = $pdo->prepare("UPDATE `users` SET `step` = :step WHERE id = :chat_id LIMIT 1");
            $ok   = $stmt->execute([
                'step'    => "addservies_Sa_name_end,$uid",
                'chat_id' => $chat_id,
            ]);

            if (!$ok || $stmt->rowCount() === 0) {
                error_log("addservies_Sa_name: failed to update step for chat_id=$chat_id");
                return false;
            }

            return true;
        } else {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "✅ این نام سرویس قبلا ثبت شده",
                'parse_mode' => "HTML",
            ]);
            return false;
        }
    } catch (Throwable $e) {
        error_log("addservies_Sa_name Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}

function addservies_Sa_name_end($chat_id, $pdo, $text, $reply_kb_options_panel, $id_step)
{
    try {
        $text = trim($text);

        if ($text === '' || $id_step === '') {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ اطلاعات ناقص است، لطفا دوباره تلاش کنید.",
                'parse_mode' => "HTML",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `servicesA` SET `desciption` = :desciption WHERE `id` = :id LIMIT 1");
        $ok   = $stmt->execute([
            'desciption' => $text,
            'id'         => $id_step,
        ]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: update description failed for id=$id_step");
            bot('sendMessage', [
                'chat_id' => $chat_id,
                'text'    => "❌ خطا در ذخیره توضیحات، لطفا دوباره تلاش کنید.",
            ]);
            return false;
        }

        $stmt = $pdo->prepare("UPDATE `users` SET `step` = 'none' WHERE id = :chat_id LIMIT 1");
        $ok   = $stmt->execute(['chat_id' => $chat_id]);

        if (!$ok || $stmt->rowCount() === 0) {
            error_log("addservies_Sa_name_end: reset step failed for chat_id=$chat_id");
        }

        bot('sendMessage', [
            'chat_id'      => $chat_id,
            'text'         => "✅ سرویس با موفقیت اضافه شد",
            'parse_mode'   => "HTML",
            'reply_markup' => json_encode($reply_kb_options_panel),
        ]);

        return true;
    } catch (Throwable $e) {
        error_log("addservies_Sa_name_end Exception: " . $e->getMessage());
        bot('sendMessage', [
            'chat_id' => $chat_id,
            'text'    => "❌ خطایی رخ داد، لطفا دوباره تلاش کنید.",
        ]);
        return false;
    }
}
?>

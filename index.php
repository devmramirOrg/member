<?php

$client_ip = null;

if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
    $client_ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
} elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
    $client_ip = $_SERVER['HTTP_X_REAL_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $client_ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
} elseif (!empty($_SERVER['REMOTE_ADDR'])) {
    $client_ip = $_SERVER['REMOTE_ADDR'];
} else {
    exit;
}

date_default_timezone_set('Asia/Tehran');

$telegram_ip_ranges = [
    ['lower' => '91.108.4.0',   'upper' => '91.108.7.255'],
    ['lower' => '149.154.160.0', 'upper' => '149.154.175.255'],
    ['lower' => '185.94.188.0',  'upper' => '185.94.191.255'],
    ['lower' => '91.105.192.0',  'upper' => '91.105.255.255'],
    ['lower' => '91.108.8.0',    'upper' => '91.108.15.255'],
    ['lower' => '91.108.16.0',   'upper' => '91.108.31.255'],
    ['lower' => '91.108.56.0',   'upper' => '91.108.63.255'],
];

$ip_dec = sprintf("%u", ip2long($client_ip));

$ok = false;
foreach ($telegram_ip_ranges as $range) {
    $lower_dec = sprintf("%u", ip2long($range['lower']));
    $upper_dec = sprintf("%u", ip2long($range['upper']));
    if ($ip_dec >= $lower_dec && $ip_dec <= $upper_dec) {
        $ok = true;
        break;
    }
}

$files_to_include = [
    __DIR__ . "/config/database/config.php",
    __DIR__ . "/config/function/function.php",
    __DIR__ . "/config/function/keyboard.php",
    __DIR__ . "/config/user/function.php",
    __DIR__ . "/config/admin/function.php",
];

foreach ($files_to_include as $file) {
    if (file_exists($file)) {
        include $file;
    } else {
        error_log("فایل مورد نیاز وجود ندارد: " . $file);
        http_response_code(200);
        echo "OK";
        exit;
    }
}

$date  = date("Y/m/d");
$time  = date("H:i:s");
$next  = date('Y/m/d', strtotime('+30 day'));

$text              = '';
$data              = '';
$photo             = null;
$video             = null;
$document          = null;
$file_id           = null;
$file_id1          = null;
$file_id2          = null;
$message_id        = null;
$message_id2       = null;
$from_id           = null;
$first             = '';
$captio            = '';
$callback_query_id = null;
$phoneid           = null;
$update            = null;

$sticker           = null;
$vice              = null;
$location          = null;
$animation         = null;
$audio             = null;
$contact           = null;
$venue             = null;
$poll              = null;
$dice              = null;
$media_group_id    = null;
$video_note        = null;

$input = file_get_contents('php://input');
if (!empty($input)) {
    $update = json_decode($input);
}

if (is_array($update)) {
    $update = json_decode(json_encode($update));
}

if (!$update) {
    http_response_code(200);
    echo "OK";
    exit;
}

if (isset($update->message)) {
    $chat_id    = $update->message->chat->id ?? null;
    $from_id    = $update->message->from->id ?? null;
    $text       = $update->message->text ?? '';
    $first      = $update->message->from->first_name ?? '';
    $message_id = $update->message->message_id ?? null;
    $captio     = $update->message->caption ?? '';
    $video      = $update->message->video ?? null;
    $file_id    = $update->message->video->file_id ?? null;
    $photo      = $update->message->photo ?? null;
    $document   = $update->message->document ?? null;
    $file_id2   = $update->message->document->file_id ?? null;
    $phoneid    = $update->message->contact->user_id ?? null;
    $sticker    = $update->message->sticker ?? null;
    $vice       = $update->message->voice ?? null;
    $location   = $update->message->location ?? null;
    $animation  = $update->message->animation ?? null;
    $audio      = $update->message->audio ?? null;
    $contact    = $update->message->contact ?? null;
    $venue      = $update->message->venue ?? null;
    $poll       = $update->message->poll ?? null;
    $dice       = $update->message->dice ?? null;
    $media_group_id = $update->message->media_group_id ?? null;

    $video_note          = $update->message->video_note ?? null;
    $video_note_file_id  = $video_note->file_id ?? null;
    $video_note_duration = $video_note->duration ?? null;
    $video_note_length   = $video_note->length ?? null;
    $video_note_size     = $video_note->file_size ?? null;
    $video_note_thumb    = $video_note->thumb ?? null;
}

if (isset($update->callback_query)) {
    $callback_query_id = $update->callback_query->id ?? null;
    $chat_id           = $update->callback_query->message->chat->id ?? null;
    $data              = $update->callback_query->data ?? '';
    $message_id2       = $update->callback_query->message->message_id ?? null;
    $from_id           = $update->callback_query->from->id ?? null;
    if (empty($text)) {
        $text = $data;
    }
}

if (isset($update->inline_query)) {
    $inline_query    = $update->inline_query;
    $inline_query_id = $inline_query->id;
    $query           = $inline_query->query ?? '';
    $from_id         = $inline_query->from->id ?? null;

    if (function_exists('handleInlineQuery')) {
        handleInlineQuery($inline_query_id, $query, $pdo);
    } else {
        error_log("تابع handleInlineQuery تعریف نشده است");
    }

    http_response_code(200);
    echo "OK";
    exit;
}

if (isset($photo) && is_array($photo) && count($photo) > 0) {
    $file_id1 = $photo[count($photo) - 1]->file_id;
} else {
    $file_id1 = null;
}

if ($chat_id === null) {
    http_response_code(200);
    echo "OK";
    exit;
}

if (!isset($admin)) {
    try {
        if (isset($pdo)) {
            $stmt = $pdo->prepare("SELECT `id` FROM `admin` LIMIT 1");
            $stmt->execute();
            $admin_result = $stmt->fetch(PDO::FETCH_ASSOC);
            $admin = $admin_result ? $admin_result['id'] : null;
        } else {
            $admin = null;
        }
    } catch (Exception $e) {
        $admin = null;
        error_log("خطا در دریافت ادمین: " . $e->getMessage());
    }
}

if (!empty($text) && is_string($text) && $chat_id != $admin) {
    $blocked_patterns = [
        'system(', 'exec(', 'shell_exec(', 'passthru(', 'eval(', 'assert(',
        'popen(', 'proc_open(', 'pcntl_exec(',
        'fopen(', 'file_get_contents(', 'file_put_contents(', 'unlink(', 'rmdir(',
        'mkdir(', 'chmod(', 'chown(', 'copy(', 'rename(',
        'mysql_query(', 'mysqli_query(', 'PDO::exec(', 'PDO::query(',
        'sqlite_query(', 'pg_query(',
        '<?php', '<?=', '<?', '?>', 'phpinfo(', 'ini_set(', 'ini_get(',
        'base64_decode(', 'base64_encode(', 'gzinflate(', 'gzcompress(',
        'str_rot13(', 'convert_uudecode(', 'pack(', 'unpack(',
        'kajserver', 'ZipArchive', 'getme', 'GetMe',
        'DROP TABLE', 'TRUNCATE TABLE', 'DELETE FROM', 'INSERT INTO', 'CREATE TABLE', 'ALTER TABLE',
        '${', '{$', '${@', '${::',
        'ReflectionClass', 'ReflectionMethod', 'ReflectionFunction',
        'Closure::bind', 'Closure::bindTo',
        '$_GET', '$_POST', '$_REQUEST', '$_SESSION', '$_COOKIE',
        '$_SERVER', '$_ENV', '$GLOBALS',
    ];

    $is_blocked       = false;
    $detected_pattern = '';

    foreach ($blocked_patterns as $pattern) {
        if (strpos($text, $pattern) !== false) {
            if (function_exists('is_code_context') && is_code_context($text, $pattern)) {
                $is_blocked       = true;
                $detected_pattern = $pattern;
                break;
            } elseif (!function_exists('is_code_context')) {
                $is_blocked       = true;
                $detected_pattern = $pattern;
                break;
            }
        }
    }

    if ($is_blocked) {
        if (function_exists('bot')) {
            bot('sendMessage', [
                'chat_id'    => $chat_id,
                'text'       => "❌ | از ارسال کد مخرب خودداری کنید\n\n" .
                                "🔍 الگوی شناسایی شده: <code>" . htmlspecialchars($detected_pattern) . "</code>",
                'parse_mode' => "HTML",
            ]);
        }
        exit;
    }
}

if (!function_exists('is_code_context')) {
    function is_code_context($text, $pattern)
    {
        $url_pattern = '/https?:\/\/[^\s]+/i';
        preg_match_all($url_pattern, $text, $matches);

        foreach ($matches[0] as $url) {
            if (strpos($url, $pattern) !== false) {
                return false;
            }
        }

        $code_block_pattern = '/```[\s\S]*?```|`[^`]*`/';
        preg_match_all($code_block_pattern, $text, $code_matches);

        foreach ($code_matches[0] as $code_block) {
            if (strpos($code_block, $pattern) !== false) {
                return true;
            }
        }

        return true;
    }
}

try {
    if (!isset($chat_id) || !is_numeric($chat_id) || $chat_id <= 0) {
        throw new Exception("chat_id معتبر نیست");
    }

    if (!isset($pdo)) {
        throw new Exception("اتصال به دیتابیس وجود ندارد");
    }

    $sql2users = "SELECT * FROM `users` WHERE `id` = :chat_id LIMIT 1";
    $stmtUsers = $pdo->prepare($sql2users);
    $stmtUsers->execute([':chat_id' => $chat_id]);
    $resusers  = $stmtUsers->fetch(PDO::FETCH_ASSOC);

    if (!$resusers) {
        $time = $time ?? date('Y-m-d H:i:s');
        $date = $date ?? date('Y-m-d');

        $sqlInsert = "INSERT INTO `users` (`id`, `step`, `time`, `number`, `coin`, `account`, `date`, `code`) 
                      VALUES (:chat_id, 'none', :time, '0', '0', 'none', :date, 'none')";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':chat_id' => $chat_id,
            ':time'    => $time,
            ':date'    => $date,
        ]);

        $stmtUsers->execute([':chat_id' => $chat_id]);
        $resusers = $stmtUsers->fetch(PDO::FETCH_ASSOC);
    }

    if ($resusers) {
        $step        = $resusers['step'] ?? 'none';
        $timeuser    = $resusers['time'] ?? date('Y-m-d H:i:s');
        $numberuser  = $resusers['number'] ?? '0';
        $coinuser    = $resusers['coin'] ?? '0';
        $accountuser = $resusers['account'] ?? 'none';
        $dateuser    = $resusers['date'] ?? date('Y-m-d');
        $code        = $resusers['code'] ?? 'none';
    }
} catch (PDOException $e) {
    error_log("خطای دیتابیس: " . $e->getMessage());
    http_response_code(200);
    echo "OK";
    exit;
} catch (Exception $e) {
    error_log("خطا: " . $e->getMessage());
    http_response_code(200);
    echo "OK";
    exit;
}

// // ==================== پردازش step کاربر ====================
// if (!empty($step)) {
//     if ((!isset($back) || $text != $back) && !isset($data)) {
//         switch ($step) {
            
//         }
//     }
// }

if (!empty($text)) {
    $main_buttons = [
        $shop_user      ?? '',
        $support_user   ?? '',
        $account_user   ?? '',
        $helptext_user  ?? '',
        $back           ?? '',
        "/start",
        "/admin",
    ];

    if (in_array($text, $main_buttons)) {
        switch ($text) {
            case "/start":
                if (isset($reply_kb_options) && isset($start)) {
                    if (function_exists('show_menu')) {
                        show_menu($chat_id, $reply_kb_options, $start);
                    }
                }
                break;

            case "$back":
                if (isset($reply_kb_options) && isset($start)) {
                    if (function_exists('back')) {
                        back($chat_id, $reply_kb_options,$pdo);
                    }
                }
                break;
        }
    }
}

if ($chat_id == $admin) {
    if (!empty($text)) {
        $main_buttons = [
            $key11          ?? '',
            $key21          ?? '',
            $key51          ?? '',
            $checkA         ?? '',
            $suppprt_result ?? '',
            $addAdmin       ?? '',
            $kasrAdmin      ?? '',
            $onbot          ?? '',
            $offBot         ?? '',
            $banUser        ?? '',
            $unbanU         ?? '',
            $motonSeting    ?? '',
            $setingbot      ?? '',
            $adminSetting   ?? '',
            "/start",
            "/admin",
            $back,
        ];

        if (in_array($text, $main_buttons)) {
            if ($text == $back){

            exit;
            }
            switch ($text) {
                case "/admin":
                    if (isset($reply_kb_options_panel) && function_exists('admin')) {
                        admin($chat_id, $reply_kb_options_panel);
                    }
                    break;

                case $key11 ?? '':
                    if (function_exists('Statistics')) {
                        Statistics($pdo, $chat_id);
                    }
                    break;

                case $key21 ?? '':
                    global_message($pdo, $chat_id, $reply_kb_options_back ?? []);
                    break;

                case $key51 ?? '':
                    global_forward($pdo, $chat_id, $reply_kb_options_back ?? []);
                    break;

                case $checkA ?? '':
                    check_user($pdo, $chat_id, $reply_kb_options_back);
                    break;

                case $suppprt_result ?? '':
                    suppprt_result($pdo, $chat_id, $reply_kb_options_back ?? []);
                    break;

                case $addAdmin ?? '':
                    if ($chat_id == $admin) {
                        ad_admin($pdo, $chat_id, $reply_kb_options_back ?? []);
                    } else {
                        bot('sendMessage', [
                            'chat_id'    => $chat_id,
                            'text'       => "❌ شما دسترسی به این بخش ندارید.",
                            'parse_mode' => "HTML",
                        ]);
                    }
                    break;

                case $kasrAdmin ?? '':
                    if ($chat_id == $admin) {
                        kasrAdmin($pdo, $chat_id, $reply_kb_options_back ?? []);
                    } else {
                        bot('sendMessage', [
                            'chat_id'    => $chat_id,
                            'text'       => "❌ شما دسترسی به این بخش ندارید.",
                            'parse_mode' => "HTML",
                        ]);
                    }
                    break;

                case $onbot ?? '':
                    onbot($pdo, $chat_id, $admin);
                    break;

                case $offBot ?? '':
                    offBot($pdo, $chat_id, $admin);
                    break;

                case $banUser ?? '':
                    banUser($pdo, $chat_id, $reply_kb_options_back ?? []);
                    break;

                case $unbanU ?? '':
                    unbanU($pdo, $chat_id, $reply_kb_options_back ?? []);
                    break;

                case $motonSeting ?? '':
                    motonSeting($chat_id);
                    break;

                case $setingbot ?? '':
                    setingbot($chat_id);
                    break;

                case $adminSetting ?? '':
                    if ($chat_id == $admin) {
                        adminSetting($chat_id, $pdo);
                    } else {
                        bot('sendMessage', [
                            'chat_id'    => $chat_id,
                            'text'       => "❌ شما دسترسی به این بخش ندارید.",
                            'parse_mode' => "HTML",
                        ]);
                    }
                    break;
            }
        }
    }
}

if (!empty($data)) {
    $main_buttons = [
        'shop_user',
        'support_user',
        'account_user',
        'helptext_user',
        'add_coin_user',
        'back',

        'servisseting',
        'srvissetting_edit',
        'addservies',
        'deletserves',
        'addservies_Sa',
        'deletserves_Sa',
        'addservies_Sf',
        'deletserves_Sf',
        'carttocart',
        'send_receipt',
        'start_Txt',
    ];

    if (in_array($data, $main_buttons)) {
        switch ($data) {
            case "start_Txt":
                start_Txt($chat_id,$reply_kb_options_back,$pdo);
                break;
                case "rules_Txt":
                rules_Txt($chat_id,$reply_kb_options_back,$pdo);
                break;
                case "help_Txt":
                help_Txt($chat_id,$reply_kb_options_back,$pdo);
                break;
                case "support_Txt":
                support_Txt($chat_id,$reply_kb_options_back,$pdo);
                break;
                case "join_Txt":
                join_Txt($chat_id,$reply_kb_options_back,$pdo);
                break;
            case "send_receipt":
                send_receipt($chat_id,$pdo,$reply_kb_options_back,$pay_setting,$cartNumber,$message_id2, $callback_query_id);
                break;

            case "carttocart":
                carttocart($chat_id,$pdo,$reply_kb_options_back,$pay_setting,$cartNumber,$message_id2, $callback_query_id);
                break;
            case "add_coin_user":
                add_coin_user($chat_id,$message_id2,$pay_setting);
                break;
            
            case 'shop_user':
                if (function_exists('shop_user')) {
                    shop_user($chat_id, $reply_kb_options, $message_id2, $callback_query_id,$pdo,$shop_setting);
                }
                break;

            case 'support_user':
                if (function_exists('support_user')) {
                    support_user(
                        $chat_id,
                        $reply_kb_options_back ?? null,
                        $support ?? null,
                        $support_setting ?? null,
                        $callback_query_id,
                        $pdo
                    );
                }
                break;

            case "servisseting":
                if (function_exists('servisseting')) {
                    servisseting($chat_id);
                }
                break;

            case "srvissetting_edit":
                if (function_exists('srvissetting_edit')) {
                    srvissetting_edit($chat_id, $pdo);
                }
                break;

            case "addservies":
                if (function_exists('addservies')) {
                    addservies($chat_id, $pdo);
                }
                break;

            case "deletserves":
                if (function_exists('deletserves')) {
                    deletserves($chat_id, $pdo);
                }
                break;

            case "addservies_Sa":
                if (function_exists('addservies_Sa')) {
                    addservies_Sa($chat_id, $pdo, $reply_kb_options_back);
                }
                break;

            case "deletserves_Sa":
                if (function_exists('deletserves_Sa')) {
                    deletserves_Sa($chat_id, $pdo);
                }
                break;

            case "addservies_Sf":
                if (function_exists('addservies_Sf')) {
                    addservies_Sf($chat_id, $pdo, $reply_kb_options_back);
                }
                break;

            case "deletserves_Sf":
                if (function_exists('deletserves_Sf')) {
                    deletserves_Sf($chat_id, $pdo);
                }
                break;

            case 'account_user':
                if (function_exists('account_user')) {
                    account_user($chat_id, $pdo, $message_id2, $callback_query_id);
                }
                break;

            case 'helptext_user':
                if (function_exists('helptext_user')) {
                    helptext_user(
                        $chat_id,
                        $pdo,
                        $message_id2,
                        $callback_query_id,
                        $reply_kb_options ?? null,
                        $help ?? null
                    );
                }
                break;

            case 'back':
                if (function_exists('back_user')) {
                    back_user(
                        $chat_id,
                        $pdo,
                        $message_id2,
                        $callback_query_id,
                        $reply_kb_options ?? null,
                        $start ?? null
                    );
                }
                break;
        }
    }
}

if (isset($data) && !empty($data)) {
    $text_data   = explode(":", $data, 4);
    $object_data = trim($text_data[0]);
    $id_data     = isset($text_data[1]) ? trim($text_data[1]) : '';
    $id_uuid     = isset($text_data[2]) ? trim($text_data[2]) : '';

    $message_id2       = $update->callback_query->message->message_id ?? null;
    $callback_query_id = $update->callback_query->id ?? null;

    if (isset($text) && (!isset($back) || $text != $back)) {
        switch ($object_data) {

        case "delete_service_F":
            delete_service_F($chat_id, $pdo, $id_data,$message_id2,$callback_query_id);
            break;

        case "delete_service_A":
            delete_service_A($chat_id, $pdo, $id_data,$message_id2,$callback_query_id);
            break;
        

        case "inc_balance":
            inc_balance($chat_id, $pdo, $id_data,$reply_kb_options_back);
             break;

             case "dec_balance":
            dec_balance($chat_id, $pdo, $id_data,$reply_kb_options_back);
             break;

        case "unban_user":
            unban_user($chat_id, $pdo, $id_data,$message_id2,$callback_query_id);
                break;
        case "ban_user":
            ban_user($chat_id, $pdo, $id_data,$message_id2,$callback_query_id);
            break;
            case "sendmessagetouser":
                sendmessagetouser($chat_id, $pdo, $text, $id_data, $reply_kb_options_back ?? []);
                break;
            
            case "shop_service":
                shop_service($chat_id, $pdo, $id_data, $message_id2,$callback_query_id,$shop_setting);
                break;

            case "shop_service_item":
                shop_service_item($chat_id, $pdo, $id_data, $message_id2,$callback_query_id,$shop_setting);
                break;

            case "shop_buy":
                shop_buy($chat_id, $pdo, $id_data, $message_id2,$callback_query_id,$shop_setting);
                break;

            case "shop_confirm":
                shop_confirm($chat_id, $pdo, $id_data, $message_id2,$callback_query_id,$shop_setting,$step);
                break;
            case "shop_cancel":
                shop_cancel($chat_id, $pdo,$message_id2,$callback_query_id,$reply_kb_options);
                break;
            default:
                break;
        }
    }
}

if (isset($step) && !empty($step)) {
    $text_step   = explode(",", $step, 5);
    $object_step = isset($text_step[0]) ? trim($text_step[0]) : '';
    $id_step     = isset($text_step[1]) ? trim($text_step[1]) : '';
    $id_step2     = isset($text_step[2]) ? trim($text_step[2]) : '';
    $id_step3     = isset($text_step[3]) ? trim($text_step[3]) : '';
    $id_step4     = isset($text_step[4]) ? trim($text_step[4]) : '';

    $main_buttons = [
        $shop_user       ?? '',
        $support_user    ?? '',
        $account_user    ?? '',
        $helptext_user   ?? '',
        $sendsms_user    ?? '',
        $sevices_user    ?? '',
        $myservies       ?? '',
        $filter_messages ?? '',
        $panel_admin     ?? '',
        $back            ?? '',
        "/start",
        "/admin",
    ];

    $is_main_button = in_array($text ?? '', $main_buttons);

    $has_media = isset($photo) || isset($video) || isset($audio) || isset($document)
              || isset($sticker) || isset($vice) || isset($location)
              || isset($animation) || isset($contact) || isset($venue)
              || isset($poll) || isset($dice) || isset($video_note);

    $is_album = isset($media_group_id) && !empty($media_group_id) && isset($photo);

    if (!empty($object_step) && (!isset($data) || empty($data))) {
        if (($text != ($back ?? '') && !$is_main_button) || $has_media || $is_album) {

            switch ($object_step) {

            case "support_user_end":
                if (isset($reply_kb_options) && isset($start)) {
                    support_user_end($chat_id, $reply_kb_options, $text, $pdo, $admin, $message_id);
                }
                break;

            
            case "send_receipt_photo":
                send_receipt_photo($chat_id, $pdo,$reply_kb_options,$update,$admin);
                break;


            case "inc_balance_end":
                inc_balance_end($chat_id, $pdo, $text,$reply_kb_options_panel,$id_step);
                break;

                case "dec_balance_end":
                dec_balance_end($chat_id, $pdo, $text,$reply_kb_options_panel,$id_step);
                break;
            case "checkA_end":
                checkA_end($chat_id, $pdo, $text,$reply_kb_options_panel);
                break;
            case "shop_buy_count":
                shop_buy_count($chat_id, $pdo, $id_step, $text, $shop_setting);
                break;
            case "shop_buy_id":
                shop_buy_id($chat_id, $pdo, $id_step, $text, $shop_setting,$id_step2,$id_step3);
                break;

                case "addservies_Sf_name":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_name($chat_id, $pdo, $text, $reply_kb_options_back);
                    }
                    break;

                case "addservies_Sf_name_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_name_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_most_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_most_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_lowest_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_lowest_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_coin_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_coin_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;
                
                case "addservies_Sf_InitialValue_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_InitialValue_end($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_OriginalProduct":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_OriginalProduct($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_servisId":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_servisId($chat_id, $pdo, $text, $reply_kb_options_back,$id_step);
                    }
                    break;

                case "addservies_Sf_ProductId":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sf_ProductId($chat_id, $pdo, $text, $reply_kb_options_panel,$id_step);
                    }
                    break;


                case "addservies_Sa_name":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sa_name($chat_id, $pdo, $text, $reply_kb_options_back);
                    }
                    break;
                
                case "addservies_Sa_name_end":
                    if (isset($reply_kb_options_panel)) {
                        addservies_Sa_name_end($chat_id, $pdo, $text, $reply_kb_options_panel,$id_step);
                    }
                    break;

                case "addadvertisement_step":
                    if (isset($reply_kb_options_panel)) {
                        addadvertisement_step($chat_id, $pdo, $text, $reply_kb_options_panel);
                    }
                    break;

                case "sendmessagetouser_end":
                    if (isset($reply_kb_options)) {
                        sendmessagetouser_end($chat_id, $pdo, $text, $id_step, $reply_kb_options);
                    }
                    break;

                case "set_welcome_text":
                    if (!empty($text)) {
                        set_welcome_text($chat_id, $pdo, $text, $message_id2 ?? null);
                    } else {
                        bot('sendMessage', [
                            'chat_id' => $chat_id,
                            'text'    => "❌ لطفاً یک متن معتبر وارد کنید.",
                        ]);
                    }
                    break;

                case "set_name":
                    set_name($chat_id, $pdo, $text, $message_id2 ?? null);
                    break;

                case "set_link":
                    set_link($chat_id, $pdo, $text, $message_id2 ?? null);
                    break;

                case "support_send":
                    if (isset($reply_kb_options) && isset($admin)) {
                        support_send($chat_id, $reply_kb_options, $pdo, $text, $message_id, $admin);
                    }
                    break;

                case "key_hmgani":
                    if (isset($reply_kb_options_panel)) {
                        key_hmgani_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "key_forvard":
                    if (isset($reply_kb_options_panel)) {
                        key_forvard_send($text, $pdo, $chat_id, $reply_kb_options_panel, $message_id ?? null);
                    }
                    break;

                case "suppprt_result_send":
                    if (isset($reply_kb_options_panel)) {
                        suppprt_result_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "kasr_admin":
                    if (isset($reply_kb_options_panel)) {
                        kasr_admin_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "add_admin":
                    if (isset($reply_kb_options_panel)) {
                        add_admin_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "ban_user":
                    if (isset($reply_kb_options_panel)) {
                        ban_user_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "unban_user":
                    if (isset($reply_kb_options_panel)) {
                        unban_user_send($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "start_Txt_end":
                    if (isset($reply_kb_options_panel)) {
                        start_Txt_end($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "support_Txt_end":
                    if (isset($reply_kb_options_panel)) {
                        support_Txt_end($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "rules_Txt_end":
                    if (isset($reply_kb_options_panel)) {
                        rules_Txt_end($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "help_Txt_end":
                    if (isset($reply_kb_options_panel)) {
                        help_Txt_end($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "addchanel_step":
                    if (isset($reply_kb_options_panel)) {
                        addchanel_step($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "removechanel_step":
                    if (isset($reply_kb_options_panel)) {
                        removechanel_step($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "check_user_step":
                    if (isset($reply_kb_options_panel)) {
                        check_user_step($text, $pdo, $chat_id, $reply_kb_options_panel);
                    }
                    break;

                case "set_channel":
                    set_channel($chat_id, $pdo, $text, $message_id2 ?? null);
                    break;

                
                default:
                    break;
            }
        } else {
            if (isset($chat_id)) {
                $sqlUpdate  = "UPDATE `users` SET `step` = 'none' WHERE `id` = :id LIMIT 1";
                $stmtUpdate = $pdo->prepare($sqlUpdate);
                $stmtUpdate->execute([':id' => $chat_id]);
            }
        }
    }
}

http_response_code(200);
echo "OK";
exit;
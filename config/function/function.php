<?php



include_once __DIR__ . "/../database/config.php";


if (!isset($token) || empty($token)) {
    
}


if (!function_exists('bot')) {
    function bot($method, $data = []) {
        global $token;
        
        
        if (empty($token)) {
            error_log("Telegram API Error: Token not set");
            return false;
        }
        
        $url = "https://api.telegram.org/bot$token/$method";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        
        if (is_array($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        } else {
            
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        
        if ($response === false) {
            error_log("CURL Error: $curlError");
            return false;
        }
        
        
        $result = json_decode($response, true);
        
        
        if ($httpCode != 200 || !isset($result['ok']) || $result['ok'] !== true) {
            $error = $result['description'] ?? 'Unknown error';
            error_log("Telegram API Error: $method - $error (HTTP Code: $httpCode)");
            
            
            if ($httpCode == 429 && isset($result['parameters']['retry_after'])) {
                $retryAfter = $result['parameters']['retry_after'];
                error_log("Rate limited. Retry after $retryAfter seconds");
                sleep($retryAfter);
            }
        }
        
        return $result;
    }
}


if (!function_exists('sendMessageWithKeyboard')) {
    function sendMessageWithKeyboard($chat_id, $text, $keyboard, $parse_mode = 'HTML') {
        $data = [
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => $parse_mode,
            'reply_markup' => json_encode([
                'keyboard' => $keyboard,
                'resize_keyboard' => true,
                'one_time_keyboard' => false
            ])
        ];
        return bot('sendMessage', $data);
    }
}


if (!function_exists('sendMessage')) {
    function sendMessage($chat_id, $text, $parse_mode = 'HTML') {
        $data = [
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => $parse_mode
        ];
        return bot('sendMessage', $data);
    }
}


try {
    
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'setting'");
    if ($tableCheck->rowCount() == 0) {
        
        $createTable = "CREATE TABLE IF NOT EXISTS `setting` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `bot` text,
            `pay` text,
            `shop` text,
            `join` text,
            `support` text,
            PRIMARY KEY (`id`)
        ) DEFAULT CHARSET=utf8mb4";
        $pdo->exec($createTable);
    }
    
    $sql2setting = "SELECT * FROM `setting` LIMIT 1";
    $stmtSetting = $pdo->query($sql2setting);
    $ressetting = $stmtSetting->fetch(PDO::FETCH_ASSOC);
    
    if (!$ressetting) {
        $sqlInsert = "INSERT INTO `setting` (`bot`, `pay`, `shop`, `join`, `support`) VALUES ('on', 'on', 'on', 'on', 'on')";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute();
        
        $botsetting = 'on';
        $pay_setting = 'on';
        $shop_setting = 'on';
        $join_setting = 'on';
        $support_setting = 'on';
    } else {
        $botsetting = $ressetting['bot'] ?? 'on';
        $pay_setting = $ressetting['pay'] ?? 'on';
        $shop_setting = $ressetting['shop'] ?? 'on';
        $join_setting = $ressetting['join'] ?? 'on';
        $support_setting = $ressetting['support'] ?? 'on';
    }
    
    
    $GLOBALS['botsetting'] = $botsetting;
    $GLOBALS['pay_setting'] = $pay_setting;
    $GLOBALS['shop_setting'] = $shop_setting;
    $GLOBALS['join_setting'] = $join_setting;
    $GLOBALS['support_setting'] = $support_setting;
    
} catch (PDOException $e) {
    error_log("خطای دیتابیس هنگام گرفتن اطلاعات setting: " . $e->getMessage());
    
    $botsetting = 'on';
    $pay_setting = 'on';
    $shop_setting = 'on';
    $join_setting = 'on';
    $support_setting = 'on';
} catch (Exception $e) {
    error_log("خطا: " . $e->getMessage());
    
    $botsetting = 'on';
    $pay_setting = 'on';
    $shop_setting = 'on';
    $join_setting = 'on';
    $support_setting = 'on';
}


try {
    
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'texts'");
    if ($tableCheck->rowCount() == 0) {
        
        $createTable = "CREATE TABLE IF NOT EXISTS `texts` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `start` text,
            `help` text,
            `rules` text,
            `join` text,
            `support` text,
            PRIMARY KEY (`id`)
        ) DEFAULT CHARSET=utf8mb4";
        $pdo->exec($createTable);
    }
    
    $sql2stexts = "SELECT * FROM `texts` LIMIT 1";
    $stmttexts = $pdo->query($sql2stexts);
    $restexts = $stmttexts->fetch(PDO::FETCH_ASSOC);

    if (!$restexts) {
        $sqlInsert = "INSERT INTO `texts` (`start`, `help`, `rules`, `join`, `support`) VALUES ('none', 'none', 'none', 'none', 'none')";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute();
        
        
        $stmttexts = $pdo->query($sql2stexts);
        $restexts = $stmttexts->fetch(PDO::FETCH_ASSOC);
    }

    
    $start = $restexts['start'] ?? '🔰 به ربات خوش آمدید!';
    $help = $restexts['help'] ?? '📋 راهنمای ربات';
    $rules = $restexts['rules'] ?? '📋 قوانین و مقررات';
    $join = $restexts['join'] ?? '🔰 برای استفاده از ربات به کانال ما بپیوندید';
    $support = $restexts['support'] ?? '📬 پشتیبانی';

} catch (PDOException $e) {
    error_log("خطای دیتابیس هنگام گرفتن اطلاعات texts: " . $e->getMessage());
    
    $start = '🔰 به ربات خوش آمدید!';
    $help = '📋 راهنمای ربات';
    $rules = '📋 قوانین و مقررات';
    $join = '🔰 برای استفاده از ربات به کانال ما بپیوندید';
    $support = '📬 پشتیبانی';
} catch (Exception $e) {
    error_log("خطا: " . $e->getMessage());
    
    $start = '🔰 به ربات خوش آمدید!';
    $help = '📋 راهنمای ربات';
    $rules = '📋 قوانین و مقررات';
    $join = '🔰 برای استفاده از ربات به کانال ما بپیوندید';
    $support = '📬 پشتیبانی';
}


if (!function_exists('isSettingEnabled')) {
    function isSettingEnabled($settingName) {
        global $$settingName;
        return isset($$settingName) && $$settingName === 'on';
    }
}


if (!function_exists('updateSetting')) {
    function updateSetting($settingName, $value, $pdo) {
        try {
            $sql = "UPDATE `setting` SET `$settingName` = :value";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([':value' => $value]);
        } catch (Exception $e) {
            error_log("خطا در به‌روزرسانی تنظیمات: " . $e->getMessage());
            return false;
        }
    }
}


if (!function_exists('updateText')) {
    function updateText($textName, $value, $pdo) {
        try {
            $sql = "UPDATE `texts` SET `$textName` = :value";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([':value' => $value]);
        } catch (Exception $e) {
            error_log("خطا در به‌روزرسانی متن: " . $e->getMessage());
            return false;
        }
    }
}


if (!function_exists('getUserInfo')) {
    function getUserInfo($chat_id, $pdo) {
        try {
            $sql = "SELECT * FROM `users` WHERE `id` = :chat_id LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':chat_id' => $chat_id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("خطا در دریافت اطلاعات کاربر: " . $e->getMessage());
            return false;
        }
    }
}


if (!function_exists('updateUserInfo')) {
    function updateUserInfo($chat_id, $data, $pdo) {
        try {
            $setParts = [];
            $params = [':chat_id' => $chat_id];
            
            foreach ($data as $key => $value) {
                $setParts[] = "`$key` = :$key";
                $params[":$key"] = $value;
            }
            
            $sql = "UPDATE `users` SET " . implode(', ', $setParts) . " WHERE `id` = :chat_id";
            $stmt = $pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("خطا در به‌روزرسانی اطلاعات کاربر: " . $e->getMessage());
            return false;
        }
    }
}


if (!function_exists('logActivity')) {
    function logActivity($chat_id, $action, $details = '') {
        $log = date('Y-m-d H:i:s') . " | User: $chat_id | Action: $action | Details: $details\n";
        error_log($log);
        
        
    }
}

?>
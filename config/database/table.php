<?php

include "config.php";

try {
    $sql = "
        CREATE TABLE `users` (
            `id` bigint PRIMARY KEY,
            `step` text,
            `time` text,
            `number` text,
            `coin` text,
            `account` text,
            `date` text,
            `code` text
        ) DEFAULT CHARSET=utf8mb4;

        CREATE TABLE `pays` (
            `id` text,
            `channelId` text,
            `number` text,
            `user` text,
            `result` text
        ) DEFAULT CHARSET=utf8mb4;
        
        CREATE TABLE `setting` (
            `bot` text,
            `pay` text,
            `shop` text,
            `join` text,
            `support` text
        ) DEFAULT CHARSET=utf8mb4;
        
        CREATE TABLE `admin` (
            `id` bigint PRIMARY KEY
        ) DEFAULT CHARSET=utf8mb4;
        
        CREATE TABLE `texts` (
            `start` text,
            `help` text,
            `rules` text,
            `join` text,
            `support` text
        ) DEFAULT CHARSET=utf8mb4;

        CREATE TABLE `servicesA` (
            `id` text,
            `name` text,
            `desciption` text
        ) DEFAULT CHARSET=utf8mb4;

        CREATE TABLE `servicesF` (
            `id` text,
            `name` text,
            `desciption` text,
            `lowest` text,
            `most` text,
            `coin` text,
            `InitialValue` text,
            `OriginalProduct` text,
            `servisId` text,
            `ProductId` text
        ) DEFAULT CHARSET=utf8mb4;
        
        CREATE TABLE `channels` (
            `id` text,
            `name` text
        ) DEFAULT CHARSET=utf8mb4;

        CREATE TABLE `orders` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `user_id`       BIGINT        NOT NULL,
    `service_id`    VARCHAR(64)   NOT NULL,
    `service_name`  VARCHAR(255)  NOT NULL,
    `target_id`     VARCHAR(255)  NOT NULL,
    `count`         INT           NOT NULL DEFAULT 0,
    `packages`      INT           NOT NULL DEFAULT 0,
    `price`         DECIMAL(15,2) NOT NULL DEFAULT 0,
    `status`        VARCHAR(32)   NOT NULL DEFAULT 'pending',
    `api_order_id`  VARCHAR(64)   NULL,
    `api_response`  TEXT          NULL,
    `created_at`    DATETIME      DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX `idx_user_id`     (`user_id`),
    INDEX `idx_service_id`  (`service_id`),
    INDEX `idx_status`      (`status`),
    INDEX `idx_created_at`  (`created_at`),
    INDEX `idx_api_order`   (`api_order_id`)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

    ";

    $pdo->exec($sql);

    echo "دیتابیس متصل و نصب شد ."; ضضض
} catch (\Throwable $th) {

echo "خطا در ساخت دیتابیس";
}

    


?>

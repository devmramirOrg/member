# 🤖 Telegram Social Media Services Selling Bot | ربات فروش خدمات شبکه‌های اجتماعی

\<p align="center">   \<img src="[https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge\&logo=php\&logoColor=white)" alt="PHP">   \<img src="[https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge\&logo=mysql\&logoColor=white)" alt="MySQL">   \<img src="[https://img.shields.io/badge/Telegram-Bot-26A5E4?style=for-the-badge&logo=telegram&logoColor=white](https://img.shields.io/badge/Telegram-Bot-26A5E4?style=for-the-badge\&logo=telegram\&logoColor=white)" alt="Telegram">   \<img src="[https://img.shields.io/badge/Developer-AlaCode-6C63FF?style=for-the-badge](https://img.shields.io/badge/Developer-AlaCode-6C63FF?style=for-the-badge)" alt="AlaCode"> \</p>

\<p align="center">   A powerful Telegram shop bot for selling social media services.   \<br>   ربات فروشگاهی تلگرام برای فروش خدمات شبکه‌های اجتماعی. \</p>

---

## 🌐 Select Your Language | انتخاب زبان

\<p align="center">   \<a href="#فارسی">     \<img src="[https://img.shields.io/badge/🇮🇷-راهنمای_فارسی-239B56?style=for-the-badge](https://img.shields.io/badge/🇮🇷-راهنمای_فارسی-239B56?style=for-the-badge)" alt="راهنمای فارسی">   \</a>   \&nbsp;   \<a href="#english">     \<img src="[https://img.shields.io/badge/🇬🇧-English_Documentation-2874A6?style=for-the-badge](https://img.shields.io/badge/🇬🇧-English_Documentation-2874A6?style=for-the-badge)" alt="English Documentation">   \</a> \</p>

---

# English

## 🤖 About the Project

A Telegram-based shop bot developed using **PHP and MySQL**, designed to sell social media services such as Telegram members, Instagram followers, post views, and other SMM services.

Users can top up their wallet balance, browse available service categories, select a service, and place orders automatically through a compatible **SMM Panel API**.

The bot also provides a comprehensive administration panel directly inside Telegram, allowing administrators to manage users, services, payments, orders, messages, and bot settings.

## ✨ Features

### 👤 User Features

- 🛒 **Service Purchasing:** Browse categories, select services, enter quantities and target links or usernames, review and confirm orders.
- 💳 **Wallet Top-up:** Add balance through card-to-card payments and submit payment receipt images for administrator approval.
- 👤 **User Account:** View account information and wallet balance.
- 📬 **Support System:** Send messages to administrators and receive replies directly through the bot.
- 📋 **Editable Information:** Privacy policy, terms of service, and help documentation.
- 🔰 **Mandatory Channel Membership:** Require users to join configured Telegram channels.

### 🛠 Administration Panel (`/admin`)

- 📊 **Statistics Dashboard:** View total users, daily users, weekly and monthly statistics, active and blocked users, channels, and administrators.
- 📨 **Broadcast Messaging:** Send broadcast messages and forwarded messages to users.
- 👀 **User Management:** View user information and increase or decrease wallet balances.
- 📭 **Direct Messaging:** Send private messages to individual users.
- ❌ **User Moderation:** Block and unblock users.
- 👤 **Administrator Management:** Add or remove administrators.
- ✅ **Bot Controls:** Enable or disable the bot, purchasing system, payment system, and support section.
- 🗂 **Text Management:** Edit welcome messages, rules, help text, support messages, and mandatory membership messages.
- ⚙️ **Service Management:** Manage service categories and services, including names, descriptions, minimum and maximum quantities, prices, and external service IDs.
- 🛡 **Security Filter:** Automatically filter messages containing potentially malicious code sent by regular users.

## 🧱 Project Structure

```text
member/
├── index.php
└── config/
    ├── database/
    │   ├── config.php
    │   └── table.php
    ├── function/
    │   ├── function.php
    │   └── keyboard.php
    ├── user/
    │   └── function.php
    └── admin/
        └── function.php
```

| File                    | Description                                                    |
| ----------------------- | -------------------------------------------------------------- |
| `index.php`             | Main webhook entry point, update handling, and request routing |
| `database/config.php`   | Database connection and bot configuration                      |
| `database/table.php`    | Database table creation                                        |
| `function/function.php` | Core functions, settings, and default messages                 |
| `function/keyboard.php` | Telegram keyboards and button labels                           |
| `user/function.php`     | User operations, purchases, wallet, payments, and support      |
| `admin/function.php`    | Administration panel logic                                     |

## 🗄 Database Tables

| Table       | Description                                        |
| ----------- | -------------------------------------------------- |
| `users`     | User information, current step, and wallet balance |
| `admin`     | Administrator accounts                             |
| `setting`   | Bot and feature settings                           |
| `texts`     | Editable bot messages                              |
| `servicesA` | Service categories                                 |
| `servicesF` | Services and pricing information                   |
| `channels`  | Mandatory membership channels                      |
| `pays`      | Payments and submitted receipts                    |
| `orders`    | Orders and their statuses                          |

## ⚙️ Requirements

- PHP 7.4 or newer (PHP 8+ recommended)
- PHP extensions:
  - `pdo_mysql`
  - `curl`
  - `json`
  - `mbstring`
- MySQL or MariaDB
- A web hosting account or server with a valid HTTPS certificate
- Telegram Bot API token from [@BotFather](https://t.me/BotFather)
- An account and API key from a compatible SMM panel

Expected SMM API request parameters:

```text
key / action / service / link / quantity
```

## 🚀 Installation and Setup

### 1. Upload the Source Code

Upload the `member` directory to your web hosting account or server.

### 2. Configure Database and Bot Credentials

Open:

```text
config/database/config.php
```

Configure your database credentials and Telegram bot information:

```php
$serverName   = "localhost";
$db_name      = "YOUR_DATABASE";
$db_user      = "YOUR_DATABASE_USER";
$db_pass      = "YOUR_DATABASE_PASSWORD";

$token        = "YOUR_BOT_TOKEN";
$admin        = "YOUR_ADMIN_TELEGRAM_ID";
$bot_username = "YOUR_BOT_USERNAME";
$cartNumber   = "YOUR_CARD_NUMBER";
```

### 3. Create Database Tables

Run the following file once:

```text
config/database/table.php
```

After the tables have been created successfully, **delete this file from your server** for security reasons.

### 4. Configure the SMM Panel API

Configure your SMM panel API URL and API key in the `send_order_to_api` function located in:

```text
config/user/function.php
```

For better security, store your API key in a protected configuration file or environment variable instead of hardcoding it into the source code.

### 5. Configure the Telegram Webhook

Replace the placeholders with your actual bot token and domain:

```text
https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://YOUR-DOMAIN/member/index.php
```

### 6. Start Using the Bot

- Send `/start` to your bot to access the user interface.
- Send `/admin` to access the administration panel.
- Create your service categories and services through the admin panel before accepting orders.

## 🔄 Order Processing Workflow

```text
Select a Category
       ↓
Select a Service
       ↓
Enter Quantity and Target Link
       ↓
Check Wallet Balance
       ↓
Confirm the Order
       ↓
Deduct User Balance
       ↓
Submit Order to SMM Panel API
       ↓
Save Order in the Database
```

## 🔐 Security Recommendations

- Never upload real database credentials or sensitive configuration files to a public repository.
- Keep your Telegram bot token, SMM API key, and payment information secure.
- Delete `table.php` after the initial database setup.
- Set `CURLOPT_SSL_VERIFYPEER` to `true` in production environments.
- Use secure backups for your database and configuration files.
- Restrict access to sensitive configuration files on your server.

## 🤝 Contributing

Contributions and suggestions are welcome!

You can help improve this project by:

- Opening an Issue to report bugs or suggest new features.
- Submitting a Pull Request with improvements or additional functionality.
- Reviewing the source code and suggesting security or performance improvements.

---

# فارسی

\<a href="#-telegram-social-media-services-selling-bot--ربات-فروش-خدمات-شبکههای-اجتماعی">🔝 بازگشت به انتخاب زبان\</a>

## 🤖 معرفی پروژه

یک ربات فروشگاهی تلگرام با **PHP و MySQL** برای فروش خدمات شبکه‌های اجتماعی مانند ممبر تلگرام، فالوور اینستاگرام، بازدید و سایر سرویس‌ها.

کاربران می‌توانند موجودی کیف پول خود را افزایش دهند، سرویس موردنظر را انتخاب کنند و سفارش خود را به‌صورت خودکار از طریق **API پنل SMM** ثبت کنند.

مدیریت کامل ربات شامل سرویس‌ها، کاربران، پیام‌ها، پرداخت‌ها و تنظیمات از طریق پنل مدیریتی داخل تلگرام انجام می‌شود.

## ✨ امکانات

### 👤 بخش کاربر

- 🛒 **خرید سرویس:** انتخاب دسته‌بندی، انتخاب سرویس، وارد کردن تعداد و لینک یا آیدی، تأیید نهایی و ثبت سفارش
- 💳 **افزایش موجودی:** پرداخت کارت‌به‌کارت و ارسال تصویر رسید برای تأیید مدیر
- 👤 **حساب کاربری:** مشاهده اطلاعات حساب و موجودی کیف پول
- 📬 **پشتیبانی:** ارسال پیام به مدیر و دریافت پاسخ از طریق ربات
- 📋 **حریم خصوصی، قوانین و راهنما:** متن‌های قابل ویرایش
- 🔰 **عضویت اجباری:** امکان تنظیم عضویت کاربران در کانال‌های مشخص

### 🛠 پنل مدیریت (`/admin`)

- 📊 نمایش آمار ربات شامل کاربران کل، کاربران امروز، ۷ روز و ۳۰ روز اخیر، کاربران فعال و مسدود، تعداد کانال‌ها و مدیران
- 📨 ارسال پیام همگانی و فوروارد همگانی
- 👀 مشاهده اطلاعات کاربران و افزایش یا کاهش موجودی
- 📭 ارسال پیام مستقیم به کاربران
- ❌ مسدودسازی و آزادسازی کاربران
- 👤 افزودن و حذف مدیران
- ✅ فعال و غیرفعال کردن ربات، خرید، پرداخت و پشتیبانی
- 🗂 مدیریت و ویرایش متن‌های ربات
- ⚙️ مدیریت دسته‌بندی‌ها و سرویس‌ها شامل نام، توضیحات، حداقل و حداکثر تعداد، قیمت و شناسه سرویس در پنل
- 🛡 فیلتر خودکار پیام‌های حاوی کد مخرب از کاربران عادی

## 🧱 ساختار پروژه

```text
member/
├── index.php
└── config/
    ├── database/
    │   ├── config.php
    │   └── table.php
    ├── function/
    │   ├── function.php
    │   └── keyboard.php
    ├── user/
    │   └── function.php
    └── admin/
        └── function.php
```

| فایل                    | توضیحات                                            |
| ----------------------- | -------------------------------------------------- |
| `index.php`             | نقطه ورود وب‌هوک، دریافت آپدیت‌ها و مسیریابی       |
| `database/config.php`   | تنظیمات دیتابیس، توکن ربات، آیدی مدیر و شماره کارت |
| `database/table.php`    | ساخت جدول‌های دیتابیس                              |
| `function/function.php` | توابع اصلی، تنظیمات و متن‌های پیش‌فرض              |
| `function/keyboard.php` | مدیریت کیبوردها و دکمه‌های ربات                    |
| `user/function.php`     | منطق بخش کاربران، خرید، کیف پول، رسید و پشتیبانی   |
| `admin/function.php`    | منطق پنل مدیریت                                    |

## 🗄 جدول‌های دیتابیس

| جدول        | کاربرد                             |
| ----------- | ---------------------------------- |
| `users`     | اطلاعات کاربران، مرحله و موجودی    |
| `admin`     | لیست مدیران                        |
| `setting`   | وضعیت فعال یا غیرفعال بخش‌های ربات |
| `texts`     | متن‌های قابل ویرایش ربات           |
| `servicesA` | دسته‌بندی سرویس‌ها                 |
| `servicesF` | سرویس‌ها و قیمت‌ها                 |
| `channels`  | کانال‌های عضویت اجباری             |
| `pays`      | پرداخت‌ها و رسیدها                 |
| `orders`    | سفارش‌ها و وضعیت آن‌ها             |

## ⚙️ پیش‌نیازها

- PHP نسخه 7.4 یا بالاتر (پیشنهاد: PHP 8+)
- اکستنشن‌های PHP:
  - `pdo_mysql`
  - `curl`
  - `json`
  - `mbstring`
- MySQL یا MariaDB
- هاست یا سرور دارای دامنه و گواهی SSL فعال (HTTPS)
- توکن ربات تلگرام از [@BotFather](https://t.me/BotFather)
- حساب کاربری و کلید API در یک پنل SMM سازگار

ساختار API مورد انتظار:

```text
key / action / service / link / quantity
```

## 🚀 نصب و راه‌اندازی

### 1. آپلود سورس

پوشه `member` را روی هاست یا سرور خود آپلود کنید.

### 2. تنظیم دیتابیس و اطلاعات ربات

فایل زیر را باز کنید:

```text
config/database/config.php
```

اطلاعات اتصال دیتابیس و ربات را مطابق نمونه زیر تنظیم کنید:

```php
$serverName   = "localhost";
$db_name      = "نام_دیتابیس";
$db_user      = "کاربر_دیتابیس";
$db_pass      = "رمز_دیتابیس";

$token        = "توکن_ربات";
$admin        = "آیدی_عددی_ادمین";
$bot_username = "یوزرنیم_ربات";
$cartNumber   = "شماره_کارت_برای_واریز";
```

### 3. ساخت جدول‌های دیتابیس

فایل زیر را یک‌بار اجرا کنید:

```text
config/database/table.php
```

پس از ایجاد جدول‌ها، **حتماً این فایل را از روی سرور حذف کنید.**

### 4. تنظیم API پنل SMM

آدرس API و کلید دسترسی پنل خود را در تابع `send_order_to_api` در فایل زیر تنظیم کنید:

```text
config/user/function.php
```

توصیه می‌شود کلید API را در فایل تنظیمات به‌صورت امن نگهداری کنید و مقدار پیش‌فرض آن را داخل کد قرار ندهید.

### 5. تنظیم وب‌هوک تلگرام

آدرس زیر را با توکن ربات و دامنه خود جایگزین کنید:

```text
https://api.telegram.org/bot<TOKEN>/setWebhook?url=https://YOUR-DOMAIN/member/index.php
```

### 6. شروع کار

- برای شروع ربات دستور `/start` را ارسال کنید.
- برای ورود به پنل مدیریت دستور `/admin` را ارسال کنید.
- ابتدا از بخش مدیریت، دسته‌بندی‌ها و سرویس‌های موردنظر خود را ایجاد کنید.

## 🔄 روند ثبت سفارش

```text
انتخاب دسته‌بندی
       ↓
انتخاب سرویس
       ↓
وارد کردن تعداد و لینک
       ↓
بررسی موجودی کیف پول
       ↓
تأیید نهایی سفارش
       ↓
کسر موجودی کاربر
       ↓
ارسال سفارش به API پنل SMM
       ↓
ذخیره سفارش در جدول orders
```

## 🔐 نکات امنیتی

- فایل‌های `config.php` و `table.php` را با اطلاعات واقعی در مخزن عمومی قرار ندهید.
- توکن ربات، کلید API و اطلاعات حساس را فقط روی سرور نگهداری کنید.
- پس از نصب، فایل `table.php` را از سرور حذف کنید.
- در محیط عملیاتی، گزینه `CURLOPT_SSL_VERIFYPEER` را روی `true` قرار دهید.
- از اطلاعات حساس و فایل‌های تنظیمات نسخه پشتیبان امن تهیه کنید.

## 🤝 مشارکت در پروژه

از پیشنهادها، گزارش مشکلات و مشارکت توسعه‌دهندگان برای بهبود این پروژه استقبال می‌کنیم.

برای مشارکت می‌توانید از طریق بخش‌های زیر اقدام کنید:

- ایجاد Issue برای گزارش مشکل یا پیشنهاد قابلیت جدید
- ارسال Pull Request برای بهبود کد و افزودن امکانات

---

## 💙 طراحی و توسعه توسط تیم الا کد

**Designed and Developed with ❤️ by AlaCode Team**

📣 **کانال تلگرام:** [@AlaCode](https://t.me/alacode)

🌐 **وب‌سایت رسمی:** [alateam.ir](https://alateam.ir)

💻 **مخزن گیت‌هاب:** [devmramirOrg/member](https://github.com/devmramirOrg/member)

---

\<p align="center">
&#x20; \<b>© AlaCode Team\</b>
&#x20; \<br>
&#x20; \<i>Build Your Idea\</i>
\</p>\</WritingBlock}


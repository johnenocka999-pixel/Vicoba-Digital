# VICOBA Digital Management System - Windows Deployment Guide

> **Version:** 1.0 | **Laravel:** 10.x | **PHP:** 8.1+ | **Last Updated:** July 2026
>
> This guide walks you through deploying the VICOBA Digital Management System on a Windows PC using XAMPP. Follow every step in order. Do not skip any section.

---

## Table of Contents

1. [System Requirements](#1-system-requirements)
2. [Step 1: Install XAMPP](#2-step-1-install-xampp)
3. [Step 2: Install Composer](#3-step-2-install-composer)
4. [Step 3: Install Node.js](#4-step-3-install-nodejs)
5. [Step 4: Create Project Folder](#5-step-4-create-project-folder)
6. [Step 5: Create Database](#6-step-5-create-database)
7. [Step 6: Configure Environment (.env file)](#7-step-6-configure-environment-env-file)
8. [Step 7: Install PHP Dependencies](#8-step-7-install-php-dependencies)
9. [Step 8: Generate Application Key](#9-step-8-generate-application-key)
10. [Step 9: Run Database Migrations](#10-step-9-run-database-migrations)
11. [Step 10: Seed Demo Data](#11-step-10-seed-demo-data)
12. [Step 11: Create Storage Link](#12-step-11-create-storage-link)
13. [Step 12: Install Frontend Dependencies](#13-step-12-install-frontend-dependencies)
14. [Step 13: Set Folder Permissions](#14-step-13-set-folder-permissions)
15. [Step 14: Start the Application](#15-step-14-start-the-application)
16. [Step 15: Set Up Scheduled Tasks](#16-step-15-set-up-scheduled-tasks)
17. [Step 16: Verify Installation](#17-step-16-verify-installation)
18. [Troubleshooting](#18-troubleshooting)
19. [Default Login Credentials](#19-default-login-credentials)
20. [Project Features Quick Reference](#20-project-features-quick-reference)
21. [Important Notes](#21-important-notes)

---

## 1. System Requirements

You MUST have all of the following installed before proceeding. Download links are provided for each.

| Software | Version Required | Purpose | Download Link |
|----------|-----------------|---------|---------------|
| **XAMPP** | 8.1+ (includes PHP 8.1+ and MySQL 8.0+) | Web server and database | https://www.apachefriends.org/ |
| **Composer** | 2.x | PHP dependency manager | https://getcomposer.org/ |
| **Node.js** | 18+ (LTS version recommended) | JavaScript runtime for frontend build | https://nodejs.org/ |
| **Git** | Any recent version (optional but recommended) | Version control | https://git-scm.com/ |

**PHP Extensions Required** (all enabled via php.ini):
`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `gd`, `zip`, `fileinfo`, `curl`

**Required Packages** (installed automatically by Composer):
- `barryvdh/laravel-dompdf` (PDF generation)
- `maatwebsite/excel` (Excel import/export)
- `simplesoftwareio/simple-qrcode` (QR code generation)
- `laravel/sanctum` (API authentication)

---

## 2. Step 1: Install XAMPP

XAMPP provides Apache (web server), MySQL (database), and PHP all in one package.

### 2.1 Download XAMPP

1. Open your web browser.
2. Go to **https://www.apachefriends.org/**.
3. Click the **"Download"** button for the version that includes **PHP 8.1 or higher**.
   - Look for "XAMPP for Windows" with PHP 8.1, 8.2, or 8.3.
4. Save the installer file (e.g., `xampp-windows-x64-8.2.12-0-VS16-installer.exe`) to your Downloads folder.

> **IMPORTANT:** Do NOT download an older version with PHP 7.x. The system requires PHP 8.1 or higher.

### 2.2 Install XAMPP

1. Double-click the downloaded installer file.
2. If Windows asks "Do you want to allow this app to make changes to your device?", click **Yes**.
3. Click **Next** on the welcome screen.
4. On the "Select Components" screen, leave all components checked (default). Click **Next**.
5. On the "Installation folder" screen:
   - The default path is `C:\xampp`
   - **Keep this default. Do NOT change it.**
   - Click **Next**.
6. Click **Next** through the remaining screens.
7. Click **Finish** when installation completes.

### 2.3 Verify PHP Installation

1. Press the **Windows key + R** on your keyboard.
2. Type `cmd` and press **Enter**. A black window (Command Prompt) will open.
3. Type the following command and press **Enter**:
   ```
   C:\xampp\php\php.exe -v
   ```
4. You should see output similar to:
   ```
   PHP 8.2.12 (cli) (built: Oct 31 2023 ...)
   ```
5. If you see a version number starting with 8.1 or higher, XAMPP is installed correctly.

### 2.4 Enable Required PHP Extensions

1. Open File Explorer and navigate to `C:\xampp\php`.
2. Find the file named `php.ini`. Right-click it and choose **Open with > Notepad**.
   - If you cannot see file extensions, look for a file simply named `php` with type "Configuration settings".
3. In Notepad, press **Ctrl + H** to open Find and Replace.
4. For EACH extension below, use Find to search for it. If the line starts with a semicolon (`;`), remove the semicolon. If the line is not found, add it at the bottom of the file.

   Find this (with semicolon):
   ```
   ;extension=pdo_mysql
   ```
   Replace with (without semicolon):
   ```
   extension=pdo_mysql
   ```

5. **Repeat for ALL of these extensions** (remove the `;` from the beginning of each line):

   ```
   extension=pdo_mysql
   extension=mbstring
   extension=openssl
   extension=tokenizer
   extension=xml
   extension=ctype
   extension=json
   extension=bcmath
   extension=gd
   extension=zip
   extension=fileinfo
   extension=curl
   extension=dom
   ```

   > **How to check:** Press **Ctrl + F** in Notepad, type `extension=pdo_mysql`, and click **Find Next**.
   > - If it finds `;extension=pdo_mysql` — delete the `;` at the beginning of that line.
   > - If it finds `extension=pdo_mysql` (no `;`) — it is already enabled, do nothing.
   > - If it cannot find the line at all — scroll to the bottom of the file and add `extension=pdo_mysql` on a new line.

6. Save the file (**Ctrl + S**) and close Notepad.

### 2.5 Start Apache and MySQL

1. Open the **XAMPP Control Panel**:
   - Click the **Start Menu**, type `XAMPP`, and click **XAMPP Control Panel**.
   - OR navigate to `C:\xampp\xampp-control.exe` and double-click it.
2. In the XAMPP Control Panel, you will see modules listed: Apache, MySQL, etc.
3. Click the **Start** button next to **Apache**.
   - The "Apache" label should turn **green**.
   - If it turns red, see [Troubleshooting: Port 80 already in use](#port-80-already-in-use-skype-another-apache).
4. Click the **Start** button next to **MySQL**.
   - The "MySQL" label should turn **green**.
   - If it turns red, see [Troubleshooting: MySQL won't start](#xampp-mysql-wont-start-port-3306-in-use).

> **IMPORTANT:** Both Apache and MySQL must show green status before continuing.

### 2.6 Verify Apache Works

1. Open your web browser (Chrome, Firefox, Edge, etc.).
2. In the address bar, type: `http://localhost`
3. Press **Enter**.
4. You should see the XAMPP welcome/dashboard page.
5. If you see a page, Apache is working correctly.

---

## 3. Step 2: Install Composer

Composer is the PHP dependency manager. It installs all the libraries your project needs.

### 3.1 Download Composer

1. Open your web browser.
2. Go to **https://getcomposer.org/**.
3. Click **"Download"**.
4. Click **"Windows Installer"** — download `Composer-Setup.exe`.
5. Save the file to your Downloads folder.

### 3.2 Install Composer

1. Double-click `Composer-Setup.exe`.
2. If Windows asks for permission, click **Yes**.
3. On the first screen, select **"Install for all users (recommended)"**. Click **Next**.
4. On the "Select PHP Interpreter" screen:
   - Browse to: `C:\xampp\php\php.exe`
   - OR type that path in the text box.
   - Click **Next**.
5. On the Proxy Settings screen, leave blank. Click **Next**.
6. Click **Install**.
7. Click **Finish** when done.

### 3.3 Verify Composer Installation

1. **Close** any Command Prompt windows that are already open.
2. Open a **new** Command Prompt:
   - Press **Windows key + R**, type `cmd`, press **Enter**.
3. Type the following and press **Enter**:
   ```
   composer --version
   ```
4. You should see output like:
   ```
   Composer version 2.7.x 2024-...
   ```
5. If you see a version number, Composer is installed correctly.

> **If you see "composer is not recognized as an internal or external command":** See [Troubleshooting: Composer is not recognized](#composer-is-not-recognized).

---

## 4. Step 3: Install Node.js

Node.js and NPM (Node Package Manager) are needed to build the frontend assets (CSS, JavaScript).

### 4.1 Download Node.js

1. Open your web browser.
2. Go to **https://nodejs.org/**.
3. You will see two download buttons. Click the one labeled **"LTS"** (Long Term Support).
   - It should say something like "18.x.x LTS" or "20.x.x LTS".
4. Save the `.msi` installer file to your Downloads folder.

### 4.2 Install Node.js

1. Double-click the downloaded `.msi` file.
2. Click **Next** on the welcome screen.
3. Accept the license agreement and click **Next**.
4. On the destination folder screen, keep the default. Click **Next**.
5. On the "Custom Setup" screen, leave all options selected. Click **Next**.
6. On the "Tools for Native Modules" screen, you may optionally check the box to install necessary tools (not required). Click **Next**.
7. Click **Install**.
8. If Windows asks for permission, click **Yes**.
9. Click **Finish** when done.

### 4.3 Verify Node.js Installation

1. **Close** any Command Prompt windows that are already open.
2. Open a **new** Command Prompt.
3. Type the following commands one at a time:
   ```
   node --version
   ```
   ```
   npm --version
   ```
4. You should see version numbers for both, for example:
   ```
   v18.19.0
   ```
   ```
   10.2.3
   ```
5. If both commands show version numbers, Node.js and NPM are installed correctly.

---

## 5. Step 4: Create Project Folder

### 5.1 Create the Project Directory

1. Open File Explorer.
2. Navigate to `C:\xampp\htdocs`.
3. Right-click in an empty area of the folder.
4. Click **New > Folder**.
5. Name the folder `vikoba`.
6. You now have: `C:\xampp\htdocs\vikoba`.

### 5.2 Copy Project Files

**Option A: If you received the project as a zip file:**

1. Right-click the project zip file.
2. Click **Extract All...**.
3. Browse to `C:\xampp\htdocs\`.
4. Extract the contents.
5. If the zip contains a folder named something like `vikoba-main` inside, rename it to `vikoba`.
6. Ensure the final structure is:
   ```
   C:\xampp\htdocs\vikoba\
       app\
       bootstrap\
       config\
       database\
       public\
       resources\
       routes\
       storage\
       vendor\     (if present, otherwise Composer will create it)
       .env.example
       artisan
       composer.json
       package.json
       ...
   ```

**Option B: If you are copying files directly:**

1. Copy ALL project files (including hidden files like `.env.example`, `.gitignore`).
2. Paste them into `C:\xampp\htdocs\vikoba`.

> **IMPORTANT:** The `artisan` file and `composer.json` file MUST be directly inside `C:\xampp\htdocs\vikoba\`, NOT in a subfolder.

### 5.3 Verify Project Structure

Open Command Prompt and run:
```
dir C:\xampp\htdocs\vikoba
```

You should see files and folders like:
```
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
.env.example
artisan
composer.json
package.json
...
```

---

## 6. Step 5: Create Database

### 6.1 Open phpMyAdmin

1. Make sure Apache and MySQL are running (green) in the XAMPP Control Panel.
2. Open your web browser.
3. Go to: **http://localhost/phpmyadmin**
4. You should see the phpMyAdmin interface.

### 6.2 Create the Database

1. In phpMyAdmin, look at the left sidebar. Click **"New"** at the top.
   - OR click the **"Databases"** tab at the top.
2. In the "Create database" field, type exactly:
   ```
   vicoba_db
   ```
3. For "Collation", leave it as default (or select `utf8mb4_general_ci`).
4. Click the **"Create"** button.
5. You should see `vicoba_db` appear in the left sidebar under "Database".

### 6.3 Create a MySQL User (Recommended)

> **Note:** You can also skip this step and use the default `root` user with no password. However, creating a dedicated user is more secure and matches the project configuration.

1. In phpMyAdmin, click the **"User accounts"** tab at the top.
2. Click **"Add user account"** link.
3. Fill in the following:
   - **User name:** `vicoba`
     - Select **"Local"** from the dropdown (this sets Host to `localhost`)
   - **Password:** Select **"Use text password"** and type:
     ```
     vicoba_pass_2026
     ```
   - **Re-type:** Type the same password again:
     ```
     vicoba_pass_2026
     ```
4. Scroll down to the "Global privileges" section.
   - **DO NOT** check anything in Global privileges.
5. Scroll down to the "Database-specific privileges" section.
   - In the dropdown that says "Add privileges on the following database", select **`vicoba_db`**.
   - A new section will appear with privilege checkboxes.
   - Click **"Check all"** to grant all privileges for this database.
6. Click **"Go"** at the bottom right of the page.
7. You should see a success message confirming the user was created.

---

## 7. Step 6: Configure Environment (.env file)

The `.env` file contains all the configuration settings for your application.

### 7.1 Create the .env File

1. Open File Explorer and navigate to `C:\xampp\htdocs\vikoba`.
2. Look for the file `.env.example`.
3. **Right-click** on `.env.example` and choose **Copy**.
4. **Right-click** in the same folder and choose **Paste**.
5. You should now have both `.env.example` and a copy named `.env.example`.
6. **Rename** the copy to `.env` (just `.env`, no extension).
   - If Windows warns about changing file extension, click **Yes**.
7. If you cannot see `.env` files (Windows hides dotfiles by default):
   - In File Explorer, click the **View** tab at the top.
   - Check the box for **"Hidden items"**.

### 7.2 Edit the .env File

1. **Right-click** on the `.env` file.
2. Choose **Open with > Notepad** (or use any text editor like VS Code, Notepad++, etc.).
3. **Delete all contents** of the file.
4. **Copy and paste** the following exactly:

```
APP_NAME="VICOBA Digital Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vicoba_db
DB_USERNAME=vicoba
DB_PASSWORD=vicoba_pass_2026

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=file
SESSION_LIFETIME=480

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="${APP_NAME}"
VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

5. Save the file (**Ctrl + S**) and close Notepad.

### 7.3 Save as UTF-8 (If Using Notepad)

If you are using Notepad (Windows Notepad):

1. Open the `.env` file in Notepad.
2. Click **File > Save As**.
3. At the bottom of the Save dialog, change **"Encoding"** to **UTF-8**.
4. Click **Save** and confirm overwrite.

> **If you are using Notepad++ or VS Code:** UTF-8 is the default encoding. No extra step needed.

> **IMPORTANT:** Do NOT save as "UTF-8 with BOM". Use plain "UTF-8".

---

## 8. Step 7: Install PHP Dependencies

This installs all the PHP libraries and packages the project needs.

### 8.1 Open Command Prompt and Navigate to Project

1. Press **Windows key + R**, type `cmd`, press **Enter**.
2. In the Command Prompt, type:
   ```
   cd C:\xampp\htdocs\vikoba
   ```
3. Press **Enter**. You should now see:
   ```
   C:\xampp\htdocs\vikoba>
   ```

### 8.2 Run Composer Install

1. Type the following command and press **Enter**:
   ```
   composer install
   ```
2. You will see a lot of text scrolling as packages are downloaded and installed.
3. Wait for it to complete. This may take 2-5 minutes depending on your internet speed.
4. When finished, you should see:
   ```
   C:\xampp\htdocs\vikoba>
   ```
   (No error messages)

> **If you see errors:** See [Troubleshooting: Composer Errors](#troubleshooting).

### 8.3 Verify Vendor Folder

1. Open File Explorer and navigate to `C:\xampp\htdocs\vikoba`.
2. You should now see a `vendor` folder.
3. Inside `vendor`, there should be many folders (these are the installed packages).

---

## 9. Step 8: Generate Application Key

The application key is a security key used for encryption. Laravel needs it to function.

### 9.1 Generate the Key

1. In the same Command Prompt (still in `C:\xampp\htdocs\vikoba`), type:
   ```
   php artisan key:generate
   ```
2. Press **Enter**.
3. You should see:
   ```
   Application key set successfully.
   ```

### 9.2 Verify Key Was Set

1. Open the `.env` file again in Notepad.
2. Look for the line that starts with `APP_KEY=`.
3. It should now have a long string of characters after the `=`, something like:
   ```
   APP_KEY=base64:5uq3Mr/1fJv2sNyIyKcZw2qUjJFWNX12iOg+OaJiRXA=
   ```
4. This is normal. Save and close the file.

> **IMPORTANT:** Never share this key. Never change it after the system is running.

---

## 10. Step 9: Run Database Migrations

Migrations create all the database tables the application needs.

### 10.1 Run Migrations

1. In the Command Prompt (still in `C:\xampp\htdocs\vikoba`), type:
   ```
   php artisan migrate
   ```
2. Press **Enter**.
3. You may see a warning about running migrations in production. Type:
   ```
   yes
   ```
4. Press **Enter**.
5. You will see messages like:
   ```
   Migration table created successfully.
   Migrating: 2024_01_01_000001_create_roles_table
   Migrated:  2024_01_01_000001_create_roles_table
   Migrating: 2024_01_01_000002_create_users_table
   Migrated:  2024_01_01_000002_create_users_table
   ...
   ```
6. Wait for all migrations to complete. You should see all migrations listed as "Migrated".

### 10.2 Verify Tables Were Created

1. Go to **http://localhost/phpmyadmin** in your browser.
2. Click on `vicoba_db` in the left sidebar.
3. You should see a list of tables like:
   - `users`
   - `roles`
   - `user_role`
   - `members`
   - `contributions`
   - `loans`
   - `meetings`
   - etc.
4. If you see tables, the migration was successful.

---

## 11. Step 10: Seed Demo Data

Seeding populates the database with demo users and sample data so you can test the system immediately.

### 11.1 Run the Seeder

1. In the Command Prompt (still in `C:\xampp\htdocs\vikoba`), type:
   ```
   php artisan db:seed
   ```
2. Press **Enter**.
3. You should see output like:
   ```
   Seeding: RoleSeeder
   Seeding: GroupSeeder
   Seeding: UserSeeder
   Seeding: ContributionSeeder
   Seeding: LoanSeeder
   Seeding: MeetingSeeder
   ...
   ```
4. Wait for it to complete without errors.

> **If you want to start fresh later**, you can re-run everything with:
> ```
> php artisan migrate:fresh --seed
> ```
> **WARNING:** This will DELETE all data and start over.

---

## 12. Step 11: Create Storage Link

The storage link creates a shortcut so uploaded files are accessible from the web.

### 12.1 Create the Symbolic Link

1. In the Command Prompt (still in `C:\xampp\htdocs\vikoba`), type:
   ```
   php artisan storage:link
   ```
2. Press **Enter**.
3. You should see:
   ```
   The [public/storage] link has been connected to [storage/app/public].
   ```

---

## 13. Step 12: Install Frontend Dependencies

This installs the JavaScript/CSS packages needed for the user interface.

### 13.1 Install NPM Packages

1. In the Command Prompt (still in `C:\xampp\htdocs\vikoba`), type:
   ```
   npm install
   ```
2. Press **Enter**.
3. Wait for the installation to complete. You may see some warnings — these are normal and can be ignored.

### 13.2 Build Frontend Assets

1. After `npm install` completes successfully, type:
   ```
   npm run build
   ```
2. Press **Enter**.
3. You should see output like:
   ```
   VITE v5.x.x  ready in xxx ms

   ➜  Local:   http://localhost:5173/
   ➜  Network: use --host to expose
   ```
4. Wait for the build to complete. When done, you should see a success message.

> **If you see npm errors:** Run `npm install --legacy-peer-deps` instead of `npm install`, then try `npm run build` again.

---

## 14. Step 13: Set Folder Permissions

Laravel needs write access to certain folders for caching, sessions, and file uploads.

### 14.1 Set Permissions on Storage Folder

1. Open File Explorer and navigate to `C:\xampp\htdocs\vikoba`.
2. **Right-click** on the `storage` folder.
3. Click **Properties**.
4. Click the **Security** tab at the top.
5. Click the **Edit...** button.
6. In the new window, click the **Add...** button.
7. Type `Everyone` in the box at the bottom.
8. Click **Check Names** — the text should become underlined.
9. Click **OK**.
10. With "Everyone" selected in the list, check **Full Control** under the "Allow" column.
11. Click **Apply**.
12. If asked to confirm, click **Yes**.
13. Click **OK**.

### 14.2 Set Permissions on Bootstrap Cache Folder

1. Navigate to `C:\xampp\htdocs\vikoba\bootstrap`.
2. **Right-click** on the `cache` folder (inside bootstrap).
3. Repeat the same steps as above:
   - Properties > Security > Edit > Add > type `Everyone` > Check Names > OK
   - Check **Full Control** under "Allow"
   - Apply > Yes > OK

---

## 15. Step 14: Start the Application

You have two options to run the application.

### Option A: Using Laravel's Built-in Server (Recommended for Beginners)

1. Open Command Prompt.
2. Navigate to the project:
   ```
   cd C:\xampp\htdocs\vikoba
   ```
3. Type:
   ```
   php artisan serve
   ```
4. Press **Enter**.
5. You should see:
   ```
   INFO  Server running on [http://127.0.0.1:8000].
   ```
6. **Keep this Command Prompt window open.** Closing it stops the server.
7. Open your browser and go to: **http://localhost:8000**

### Option B: Using Apache Virtual Host

This method lets you access the site via `http://localhost` (port 80) instead of port 8000.

1. Open the XAMPP Control Panel.
2. Click **Config** next to Apache, then click **httpd-vhosts.conf**.
   - OR open File Explorer, navigate to `C:\xampp\apache\conf\extra\`, and open `httpd-vhosts.conf` in Notepad.
3. Add the following at the end of the file:
   ```
   <VirtualHost *:80>
       DocumentRoot "C:/xampp/htdocs/vikoba/public"
       ServerName localhost
       <Directory "C:/xampp/htdocs/vikoba/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
4. Save the file.
5. In the XAMPP Control Panel, click **Stop** next to Apache, then click **Start** to restart it.
6. Open your browser and go to: **http://localhost**

---

## 16. Step 15: Set Up Scheduled Tasks

The VICOBA system uses scheduled commands (e.g., for notifications, reminders). On Windows, you use **Task Scheduler** instead of cron jobs.

### 16.1 Create the Scheduled Task

1. Press the **Windows key** and type `Task Scheduler`.
2. Click **Task Scheduler** to open it.
3. In the right sidebar, click **"Create Basic Task..."**.
4. **Name:** Type `VICOBA Scheduled Tasks`
5. **Description:** Type `Runs VICOBA scheduled commands every hour`
6. Click **Next**.
7. **Trigger:** Select **"Daily"**. Click **Next**.
8. **Start date:** Set today's date. Set a time (e.g., 8:00 AM). Click **Next**.
9. **Action:** Select **"Start a program"**. Click **Next**.
10. **Program/script:** Type:
    ```
    C:\xampp\php\php.exe
    ```
11. **Add arguments (optional):** Type:
    ```
    C:\xampp\htdocs\vikoba\artisan schedule:run
    ```
12. **Start in (optional):** Type:
    ```
    C:\xampp\htdocs\vikoba
    ```
13. Click **Next**, then click **Finish**.

### 16.2 Modify the Task to Run Hourly

1. In Task Scheduler, find the task named "VICOBA Scheduled Tasks" in the center list.
2. **Right-click** on it and select **Properties**.
3. Click the **Triggers** tab.
4. Select the existing trigger and click **Edit...**.
5. Change **"Repeat task every:"** to `1 hour`.
6. Set **"for a duration of:"** to `1 day`.
7. Click **OK**, then **OK** again.

The scheduler will now run the Laravel schedule command every hour.

---

## 17. Step 16: Verify Installation

### 17.1 Access the Application

1. Open your web browser.
2. Go to: **http://localhost:8000** (if using `php artisan serve`)
   OR: **http://localhost** (if using Apache virtual host)
3. You should see the **VICOBA Digital Management System** login page.

### 17.2 Login with Demo Credentials

1. On the login page, enter:
   - **Email:** `rehema@gmail.com`
   - **Password:** `password`
2. Click **Login** or **Sign In**.
3. You should be redirected to the Dashboard.
4. Try navigating through the different sections to verify everything works.

### 17.3 Test All Roles

Log out and try logging in with different user accounts to verify each role works (see [Default Login Credentials](#19-default-login-credentials)).

---

## 18. Troubleshooting

### "Composer is not recognized as an internal or external command"

**Cause:** Composer was not added to the system PATH, or the Command Prompt was open during installation.

**Solution:**
1. Close ALL Command Prompt windows.
2. Open a new Command Prompt.
3. Try `composer --version` again.
4. If it still does not work:
   - Press **Windows key**, type `Environment Variables`, click **"Edit the system environment variables"**.
   - Click **Environment Variables**.
   - Under "System variables", find `Path`, select it, click **Edit**.
   - Click **New** and add: `C:\Users\YourUsername\AppData\Roaming\Composer\vendor\bin`
     (Replace `YourUsername` with your actual Windows username)
   - Click **OK** on all dialogs.
   - Open a new Command Prompt and try again.

---

### "php is not recognized as an internal or external command"

**Cause:** PHP (from XAMPP) is not in the system PATH.

**Solution:**
1. **Quick fix:** Use the full path for every command:
   ```
   C:\xampp\php\php.exe artisan key:generate
   ```
2. **Permanent fix:**
   - Press **Windows key**, type `Environment Variables`, click **"Edit the system environment variables"**.
   - Click **Environment Variables**.
   - Under "System variables", find `Path`, select it, click **Edit**.
   - Click **New** and add: `C:\xampp\php`
   - Click **OK** on all dialogs.
   - Open a new Command Prompt and try `php --version`.

---

### "Could not find driver" (PDOException / PDO MySQL error)

**Cause:** The `pdo_mysql` PHP extension is not enabled.

**Solution:**
1. Open `C:\xampp\php\php.ini` in Notepad.
2. Find `;extension=pdo_mysql` and remove the `;` to make it `extension=pdo_mysql`.
3. Save the file.
4. Restart Apache in the XAMPP Control Panel (Stop, then Start).

---

### "Class 'DOMDocument' not found"

**Cause:** The `dom` PHP extension is not enabled.

**Solution:**
1. Open `C:\xampp\php\php.ini` in Notepad.
2. Find `;extension=dom` and remove the `;` to make it `extension=dom`.
3. Save the file.
4. Restart Apache in the XAMPP Control Panel.

---

### "Permission denied" on storage folder

**Cause:** Windows does not allow the web server to write to the storage folder.

**Solution:**
1. Right-click `C:\xampp\htdocs\vikoba\storage` folder.
2. Properties > Security > Edit.
3. Add `Everyone`, check **Full Control**.
4. Apply.
5. Repeat for `C:\xampp\htdocs\vikoba\bootstrap\cache`.

---

### "No application encryption key has been specified"

**Cause:** The APP_KEY is missing from the `.env` file.

**Solution:**
1. In Command Prompt, navigate to the project folder:
   ```
   cd C:\xampp\htdocs\vikoba
   ```
2. Run:
   ```
   php artisan key:generate
   ```
3. You should see "Application key set successfully."
4. Verify `APP_KEY=` in `.env` now has a value.

---

### "SQLSTATE[HY000] Connection refused"

**Cause:** MySQL is not running, or the `.env` database credentials are wrong.

**Solution:**
1. Open the XAMPP Control Panel.
2. Make sure MySQL shows **green** (running).
   - If it is red or stopped, click **Start** next to MySQL.
3. If MySQL is running, check your `.env` file:
   - `DB_HOST=127.0.0.1` (not `localhost` if having issues)
   - `DB_PORT=3306`
   - `DB_DATABASE=vicoba_db`
   - `DB_USERNAME=vicoba`
   - `DB_PASSWORD=vicoba_pass_2026`
4. Make sure all values match exactly what you set up in Step 5.

---

### "SQLSTATE[42S02] Table doesn't exist"

**Cause:** Database migrations have not been run.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   php artisan migrate --force
   ```
2. This will create all missing tables.

---

### "npm ERR! ERESOLVE unable to resolve dependency tree"

**Cause:** NPM cannot resolve conflicting package versions.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   ```
2. Delete the `node_modules` folder and `package-lock.json` file:
   ```
   rmdir /s /q node_modules
   del package-lock.json
   ```
3. Re-install with legacy peer deps:
   ```
   npm install --legacy-peer-deps
   ```
4. Then build:
   ```
   npm run build
   ```

---

### "Disk does not exist" or storage link issues

**Cause:** The `public/storage` symlink was not created.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   php artisan storage:link
   php artisan cache:clear
   ```

---

### "Your PHP installation is missing the required extension bcmath"

**Cause:** The `bcmath` PHP extension is not enabled.

**Solution:**
1. Open `C:\xampp\php\php.ini` in Notepad.
2. Find `;extension=bcmath` and remove the `;` to make it `extension=bcmath`.
3. Save the file.
4. Restart Apache.

---

### "View not found" errors

**Cause:** Cached views are stale or corrupted.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   php artisan view:clear
   php artisan cache:clear
   ```

---

### "Specified key was too long" MySQL error

**Cause:** Using an older version of MySQL or MariaDB that does not support long indexes.

**Solution:**
1. Make sure you are using **MySQL 8.0+** (comes with modern XAMPP).
2. Do NOT use MariaDB — uninstall it if it is installed separately.
3. Verify MySQL version in phpMyAdmin: look at the top of the main page for the MySQL version number.

---

### Port 80 already in use (Skype, another Apache)

**Cause:** Another application is using port 80 (the default HTTP port).

**Solution (Option A — stop the conflicting app):**
1. If Skype is open, close it completely.
2. If another web server (like IIS) is running, stop it:
   - Press **Windows key + R**, type `services.msc`, press Enter.
   - Find "World Wide Web Publishing Service", right-click > Stop.
3. Restart Apache in XAMPP Control Panel.

**Solution (Option B — change Apache port):**
1. Open `C:\xampp\apache\conf\httpd.conf` in Notepad.
2. Find the line: `Listen 80`
3. Change it to: `Listen 8080`
4. Find the line: `ServerName localhost:80`
5. Change it to: `ServerName localhost:8080`
6. Save the file.
7. Update your `.env` file:
   - Change `APP_URL=http://localhost:8000` to `APP_URL=http://localhost:8080`
8. Restart Apache in XAMPP Control Panel.
9. Access the site at: **http://localhost:8080**

---

### phpMyAdmin shows blank page

**Cause:** Browser cache or phpMyAdmin configuration issue.

**Solution:**
1. Try accessing: **http://127.0.0.1/phpmyadmin** instead.
2. Clear your browser cache:
   - Press **Ctrl + Shift + Delete** in your browser.
   - Select "Cached images and files".
   - Click "Clear data".
3. Try a different browser.

---

### "mbstring extension not found"

**Cause:** The `mbstring` PHP extension is not enabled.

**Solution:**
1. Open `C:\xampp\php\php.ini` in Notepad.
2. Find `;extension=mbstring` and remove the `;`.
3. Save the file.
4. Restart Apache.

---

### XAMPP MySQL won't start (port 3306 in use)

**Cause:** Another MySQL instance or application is using port 3306.

**Solution:**
1. Check if another MySQL is running:
   - Press **Ctrl + Shift + Esc** to open Task Manager.
   - Look for any `mysql.exe` processes. If found, end them.
2. If another application uses port 3306:
   - Open `C:\xampp\mysql\bin\my.ini` in Notepad.
   - Find `port=3306` and change it to `port=3307`.
   - Save the file.
   - Update your `.env` file: change `DB_PORT=3306` to `DB_PORT=3307`.
   - Restart MySQL in XAMPP Control Panel.

---

### "The encryption key is missing"

**Cause:** APP_KEY was not set or the `.env` file was overwritten.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   php artisan key:generate
   ```
2. Open `.env` and verify `APP_KEY=` now has a value like `APP_KEY=base64:xxxx...`.

---

### Composer install fails with "out of memory"

**Cause:** PHP memory limit is too low.

**Solution:**
1. Open `C:\xampp\php\php.ini` in Notepad.
2. Find `memory_limit = 128M`.
3. Change it to: `memory_limit = 512M`.
4. Save the file and try `composer install` again.

---

### "Class 'Illuminate\Support\Facades\Config' not found"

**Cause:** Corrupted vendor folder or incomplete Composer install.

**Solution:**
1. In Command Prompt:
   ```
   cd C:\xampp\htdocs\vikoba
   rmdir /s /q vendor
   del composer.lock
   composer install
   ```

---

### Vite build fails

**Cause:** Node.js version incompatibility or missing dependencies.

**Solution:**
1. Verify Node.js version:
   ```
   node --version
   ```
   - Must be version 18 or higher.
2. Delete `node_modules` and `package-lock.json`:
   ```
   rmdir /s /q node_modules
   del package-lock.json
   ```
3. Re-install and build:
   ```
   npm install --legacy-peer-deps
   npm run build
   ```

---

### "HTTP 500 Internal Server Error"

**Cause:** Could be multiple issues — check the Laravel log file.

**Solution:**
1. Open the log file: `C:\xampp\htdocs\vikoba\storage\logs\laravel.log`
2. Read the last few lines to find the actual error message.
3. Common causes:
   - Missing APP_KEY — run `php artisan key:generate`
   - Wrong database credentials — check `.env`
   - Permission issues — set folder permissions (Step 13)
4. Also check: `C:\xampp\apache\logs\error.log`

---

### "HTTP 419 Page Expired" (CSRF Token Mismatch)

**Cause:** Session issue or form submission error.

**Solution:**
1. Make sure `SESSION_DRIVER=file` is set in `.env`.
2. Clear cache:
   ```
   cd C:\xampp\htdocs\vikoba
   php artisan cache:clear
   php artisan config:clear
   php artisan session:clear
   ```
3. Restart the application.

---

## 19. Default Login Credentials

After running the database seeder (Step 10), the following demo accounts are available. All accounts use the password: **`password`**

| Role | Name | Email | Password | Dashboard Access |
|------|------|-------|----------|------------------|
| **Chairperson** | Rehema Said | `rehema@gmail.com` | `password` | Full admin access — manage users, settings, view all reports, approve loans, manage groups |
| **Treasurer** | Asha Juma | `asha@gmail.com` | `password` | Financial management — contributions, withdrawals, loan disbursements, financial reports |
| **Secretary** | Juma Hassan | `juma@gmail.com` | `password` | Meeting management — create meetings, record minutes, manage agendas, attendance |
| **Member** | Neema Hassan | `neema@gmail.com` | `password` | Personal member area — view contributions, apply for loans, view personal records |
| **Member** | Baraka John | `baraka@gmail.com` | `password` | Personal member area |
| **Member** | Amina Rashid | `amina@gmail.com` | `password` | Personal member area |
| **Member** | David Mwangi | `david@gmail.com` | `password` | Personal member area |
| **Member** | Grace Peter | `grace@gmail.com` | `password` | Personal member area |
| **Member** | Hussein Ali | `hussein@gmail.com` | `password` | Personal member area |
| **Member** | Irene James | `irene@gmail.com` | `password` | Personal member area |
| **Member** | Joseph Kimaro | `joseph@gmail.com` | `password` | Personal member area |
| **Member** | Khadija Suleiman | `khadija@gmail.com` | `password` | Personal member area |
| **Member** | Leah Thomas | `leah@gmail.com` | `password` | Personal member area |
| **Member** | Musa Ibrahim | `musa@gmail.com` | `password` | Personal member area |
| **Member** | Naomi Charles | `naomi@gmail.com` | `password` | Personal member area |
| **Member** | Oscar Lema | `oscar@gmail.com` | `password` | Personal member area |
| **Member** | Pendo John | `pendo@gmail.com` | `password` | Personal member area |
| **Member** | Salma Khamis | `salma@gmail.com` | `password` | Personal member area |
| **Member** | Tumu Daniel | `tumu@gmail.com` | `password` | Personal member area |
| **Member** | Upendo Samwel | `upendo@gmail.com` | `password` | Personal member area |
| **Member** | Yusuph Ramadhan | `yusuph@gmail.com` | `password` | Personal member area |
| **Member** | Zainabu Omar | `zainabu@gmail.com` | `password` | Personal member area |
| **Member** | Salum Abdallah | `salum@gmail.com` | `password` | Personal member area |

> **For a clean start** with fresh demo data, run: `php artisan migrate:fresh --seed`

---

## 20. Project Features Quick Reference

The VICOBA Digital Management System includes the following features:

- **Group Management** — Create and manage VICOBA groups with member registration
- **User & Role Management** — Chairperson, Treasurer, Secretary, and Member roles with role-based access control
- **Member Registration** — Register members with personal details, profile photos, and join dates
- **Savings & Contributions** — Track member contributions, savings goals, and payment history
- **Loan Management** — Apply for loans, track approvals, disbursements, repayments, and guarantors
- **Meeting Management** — Schedule meetings, record minutes, manage agendas, and track attendance
- **Financial Reports** — Generate PDF and Excel reports for contributions, loans, and overall finances
- **QR Code Generation** — Generate QR codes for members, transactions, and reports
- **Notifications** — In-app notifications for important events and reminders
- **Social Fund** — Track social fund contributions and disbursements
- **Fines Management** — Issue and track fines for late payments or rule violations
- **Withdrawal Requests** — Members can request withdrawals with approval workflow
- **Audit Trail** — Track all system activities for accountability
- **Dashboard** — Overview charts and statistics for quick insights
- **Responsive Design** — Works on desktop, tablet, and mobile devices

---

## 21. Important Notes

1. **Do NOT delete the `.env` file.** The application will not work without it. If you accidentally delete it, copy `.env.example` to `.env` and reconfigure it.

2. **Do NOT change `APP_KEY` after initial setup.** Changing the encryption key will make all existing encrypted data (sessions, tokens, cookies) unreadable, effectively logging out all users and breaking stored data.

3. **Always backup the database before major changes.** In phpMyAdmin:
   - Click on `vicoba_db` in the left sidebar.
   - Click the **Export** tab.
   - Click **Go** to download a backup SQL file.

4. **The system is designed for a single VICOBA group.** Each installation serves one group. To manage multiple groups, you would need separate database configurations.

5. **Demo data can be re-seeded at any time** with:
   ```
   php artisan migrate:fresh --seed
   ```
   **WARNING:** This will completely destroy all existing data and replace it with fresh demo data.

6. **Never commit your `.env` file to version control.** The `.gitignore` file already excludes it.

7. **Keep your XAMPP updated** to the latest version to ensure PHP and MySQL security patches are applied.

8. **For production use**, set `APP_DEBUG=false` in `.env` and configure proper mail settings for email notifications.

9. **The application listens on port 8000** by default (when using `php artisan serve`). If you need a different port, run:
   ```
   php artisan serve --port=8080
   ```
   Then access at `http://localhost:8080`.

10. **To stop the application** when using `php artisan serve`, press **Ctrl + C** in the Command Prompt window.

---

> **Need help?** Review the [Troubleshooting](#18-troubleshooting) section above, or contact the system administrator.

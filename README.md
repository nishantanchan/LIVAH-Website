# LIVAH Hospitality Solutions LLP — Website

Product showcase and enquiry website for LIVAH Hospitality Solutions LLP (FF&E, OS&E and bespoke hospitality products), with an admin panel for managing products, categories, enquiries and site content.

Visitors browse collections → sub-categories → products, add products with quantities to an **enquiry list**, and send it. There is no online payment: every enquiry is emailed to the LIVAH team (Reply-To is the customer, so you answer straight from Outlook) and saved in the admin panel. Every product page has a **Customise this product** button, and the **Bespoke** page takes general custom requests.

**Stack:** PHP 8.1+ and MySQL/MariaDB, with no framework, no Composer and no build step. It runs on Hostinger shared hosting as-is.

## Structure

```
app/
  Core/         Router, Database (PDO), Session, Auth, CSRF, Validator, Uploader, Mailer, RateLimiter, View
  Controllers/  Public pages + Admin/ controllers
  Models/       Category, Product, Enquiry, Setting, Admin
  Services/     EnquiryBasket (session list), EnquiryService (spam checks, validation, save, email)
  Support/      Shared marketing copy (services, process steps, sectors)
  Views/
    layouts/    main (site), admin, auth (sign-in) + shared head
    components/ header, footer, product-card, category-card, field, enquiry-fields, ... (reused everywhere)
    pages/      public pages
    admin/      admin pages
    emails/     enquiry notification email
  routes.php    every URL in one place
config/         config.example.php → copy to config.php (git-ignored)
database/       schema.sql (tables + the 11 starting collections)
public/         web root: index.php, assets/ (css, js, img), uploads/
storage/logs/   PHP error log (production)
```

Styles: `base.css` (colour tokens, buttons, forms, shared by site and admin), `site.css`, `admin.css`. The palette (ivory, navy, gold) is defined once as CSS variables at the top of `base.css`.

### Security

- Prepared statements for every query.
- All output escaped with `e()`.
- CSRF token on every form.
- Hardened sessions with a 2-hour admin idle timeout.
- bcrypt passwords.
- Rate-limited login and forms, plus a honeypot field against spam.
- Uploads are checked by their real content type, renamed randomly, and can't run as scripts.
- Strict Content-Security-Policy and other security headers.
- `app/`, `config/`, `database/` and `storage/` cannot be reached from the web.

## Run the website on your computer (beginner guide)

Follow these steps once to set up. After that, only **"Every day"** at the end is needed.
Commands go in the **Terminal** (Mac: press `Cmd + Space`, type "Terminal") or **Command Prompt** (Windows: Start menu → "cmd").

### Step 1: Install the tools (one time)

You need **Git** (downloads the code), **PHP** (runs the website) and **MySQL/MariaDB** (stores products and enquiries).

**Mac**

1. Install Homebrew (a free app installer). Paste this into Terminal, press Enter and follow the prompts:
   ```bash
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   ```
2. Install the tools and start the database:
   ```bash
   brew install git php mariadb
   brew services start mariadb
   ```

**Windows**

1. Install **Git** from https://git-scm.com/download/win. Click "Next" through the installer.
2. Install **XAMPP** from https://www.apachefriends.org. It includes PHP and MySQL.
3. Open the **XAMPP Control Panel** and click **Start** next to **MySQL**. You do not need to start Apache.

### Step 2: Download the code (one time)

If you already have the project folder, skip to Step 3.

```bash
cd Desktop
git clone https://github.com/nishantanchan/LIVAH-Website.git
cd LIVAH-Website
```

### Step 3: Get the latest code

Run this **every time Samuel says new code is ready**:

```bash
cd Desktop/LIVAH-Website
git checkout nishan
git pull origin main
```

`git pull origin main` copies the newest approved code into your branch.

### Step 4: Create the database (one time)

**Mac**: paste this into Terminal (replace `choose-a-password` with any password you like):

```bash
mysql -u $(whoami) -e "CREATE DATABASE livah CHARACTER SET utf8mb4; CREATE USER 'livah'@'localhost' IDENTIFIED BY 'choose-a-password'; GRANT ALL ON livah.* TO 'livah'@'localhost';"
mysql -u $(whoami) livah < database/schema.sql
```

**Windows**:

1. With MySQL running in XAMPP, open http://localhost/phpmyadmin in your browser. If that page does not open, also click **Start** next to **Apache** in XAMPP.
2. Click **New**, type `livah` as the name and click **Create**.
3. Click the `livah` database, then **Import** → **Choose file**. Pick `database/schema.sql` from the project folder and click **Import**.

### Step 5: Create your settings file (one time)

1. In the `config` folder, make a copy of `config.example.php` and name it `config.php`.
2. Open `config.php` in any text editor (VS Code, Notepad) and change these lines:

   | Setting | Mac | Windows (XAMPP) |
   |---|---|---|
   | `'url'` | `'http://localhost:8000'` | `'http://localhost:8000'` |
   | `'env'` | `'development'` | `'development'` |
   | `'host'` | `'127.0.0.1'` | `'127.0.0.1'` |
   | `'name'` | `'livah'` | `'livah'` |
   | `'user'` | `'livah'` | `'root'` |
   | `'pass'` | the password from Step 4 | `''` (empty) |

`config.php` holds passwords, so it is never uploaded to GitHub. Each person keeps their own.

### Step 6: Start the website

From inside the project folder:

**Mac**
```bash
php -S localhost:8000 -t public public/index.php
```

**Windows**
```bash
C:\xampp\php\php.exe -S localhost:8000 -t public public/index.php
```

Now open **http://localhost:8000** in your browser. 🎉

- Leave this window open while you use the site. To stop the website, press `Ctrl + C`.
- If you close the window, run the same command again to restart it.

### Step 7: Admin account and sample content (one time)

1. Open **http://localhost:8000/admin/setup** and create your admin login. The admin panel is at **http://localhost:8000/admin**.
2. Optional: fill the site with sample photos and products. Open a **second** Terminal window in the project folder and run:
   ```bash
   php database/demo/seed.php
   ```
   (Windows: `C:\xampp\php\php.exe database/demo/seed.php`)

   The photos are free-licence images from [Unsplash](https://unsplash.com/license). Before launch, replace or delete the sample products in the admin panel.

### Every day

1. **Mac only:** make sure the database is running with `brew services start mariadb`. **Windows:** start MySQL in XAMPP.
2. Get the latest code (Step 3).
3. Start the website (Step 6) and open http://localhost:8000.

### If something goes wrong

| Problem | Fix |
|---|---|
| "Configuration missing" | You skipped Step 5: create `config/config.php`. |
| "Access denied" or a database error | The database details in `config.php` don't match Step 4, or MySQL isn't running. |
| `php` or `git` "command not found" | Close and reopen Terminal after installing. On Windows, use the full path `C:\xampp\php\php.exe`. |
| "Address already in use" | The website is already running in another window, or use port `8001` instead of `8000` in the command and in `config.php`. |
| The page looks old after pulling new code | Refresh with `Cmd + Shift + R` (Mac) or `Ctrl + F5` (Windows). |
| Enquiry emails don't arrive locally | Normal: computers can't send email without a mail server. Enquiries still appear in Admin → Enquiries. |

## Deploying to Hostinger

1. **Database:** hPanel → Databases → MySQL Databases → create a database and user. Open phpMyAdmin and import `database/schema.sql`.
2. **Email:** hPanel → Emails → create a mailbox on your domain (e.g. `no-reply@yourdomain.com`), which is used as the sender.
3. **Upload files:** upload the whole project (everything in this repo) into `public_html/`, via the File Manager, FTP or Hostinger's Git deploy. The root `.htaccess` serves the site from `public/` and forces HTTPS.
4. **Config:** copy `config/config.example.php` to `config/config.php` and fill in the site URL, the database details and the sender email. Keep `'env' => 'production'`.
5. **PHP version:** hPanel → Advanced → PHP Configuration → choose PHP 8.1 or newer.
6. **Admin account:** visit `https://yourdomain.com/admin/setup` and create the first admin. This page disables itself once an account exists.
7. In **Admin → Settings**, set the email that receives enquiries, the contact details and the homepage image. Then add sub-categories and products.

## Team workflow

Two people work on this site, each on their own branch:

| Person | Branch |
|---|---|
| Nishan | `nishan` |
| Samuel | `samuel` |

`main` is the shared, final version. Nobody commits to `main` directly. Changes reach it through pull requests from the personal branches.

### 1. Start work: switch to your branch and get the latest from `main`

```bash
git checkout samuel          # or: git checkout nishan
git pull origin main         # bring in anything the other person merged
```

### 2. Make and push your changes

```bash
# edit files
git add .
git commit -m "Describe your change"
git push origin samuel       # or: git push origin nishan
```

### 3. Merge into `main`

On GitHub, open a pull request from your branch into `main`. Have the other person review it, then merge.

### Avoiding conflicts

- Pull from `main` before starting work each time (step 1).
- Tell each other which pages you are editing, especially shared files: `public/assets/css/base.css`, `site.css` and the components in `app/Views/components/`.
- If GitHub reports a merge conflict, run `git pull origin main` on your branch, fix the marked sections in the affected files, then commit and push again.

### First-time setup

- Both people need collaborator access to the repository (owner: Settings → Collaborators).
- Authenticate with `gh auth login` or a GitHub Personal Access Token.
- If your branch does not exist yet, create it from `main`:

  ```bash
  git checkout main && git pull
  git checkout -b nishan
  git push -u origin nishan
  ```

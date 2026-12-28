# HomeEase AI — Smart Household Manager

A beginner-friendly PHP + MySQL full-stack starter project for XAMPP. Includes registration/login, household expenses, grocery checklist, tasks, bills, an AI assistant endpoint, Gmail SMTP helper and a floating WhatsApp contact button.

## Requirements
- Windows with XAMPP (Apache + MySQL)
- VS Code
- Internet connection for Bootstrap CDN and AI/Gmail integrations
- Optional: Composer for Gmail (PHPMailer) and a Gemini API key for AI answers

## 1. Install into XAMPP
1. Extract the `HomeEase-AI` folder into `C:\xampp\htdocs\`.
2. Open XAMPP Control Panel.
3. Start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `database.sql`, and click **Import**.
6. Copy config.example.php and rename the copy to config.php. Then Open `config.php`. The default XAMPP database values are `localhost`, database `homeease_ai`, user `root`, blank password.
7. Open `http://localhost/HomeEase-AI/` in Chrome.
8. Create an account and log in.

## 2. WhatsApp button
1. Open `config.php`.
2. Change `91XXXXXXXXXX` to your WhatsApp number with country code, digits only. Example format: `919876543210`.
3. Save and refresh the website.
4. The floating green button opens WhatsApp with a prefilled message. On mobile, it normally opens the WhatsApp app if installed; otherwise it opens WhatsApp Web/browser.
5. This is a click-to-chat link. It does not send messages automatically and does not require WhatsApp Business API.

## 3. Gmail integration (send email)
Gmail SMTP uses an App Password. Do not use your normal Gmail password.
1. Enable 2-Step Verification on the Google Account that will send messages.
2. In Google Account security settings, create an **App Password** if the account is eligible.
3. Install Composer for Windows if not already installed.
4. Open Command Prompt in `C:\xampp\htdocs\HomeEase-AI`.
5. Run: `composer require phpmailer/phpmailer`
6. Set environment variables in Windows (or configure them privately in Apache):
   - `HOME_EASE_GMAIL` = your Gmail address
   - `HOME_EASE_GMAIL_APP_PASSWORD` = the 16-character App Password (remove spaces)
7. Restart Apache after setting environment variables.
8. Visit `http://localhost/HomeEase-AI/send_test_email.php` and send a test message to your registered email.
9. Never upload Gmail credentials or App Passwords to GitHub or share them.

If Windows environment variables are not visible to Apache, configure them in Apache's environment or use a private local secrets file outside the public web folder. Do not commit secrets.

## 4. AI assistant setup
1. Create an API key in Google AI Studio.
2. Paste it into `GEMINI_API_KEY` in `config.php`.
3. Keep the key private; do not put it in `assets/app.js`, HTML, or a public repository.
4. Confirm `GEMINI_MODEL` is a model available to your API key. The starter default is `gemini-2.5-flash`.
5. Open AI Assistant and ask a household-planning question.

If the API returns an error, check the key, model availability, server internet access and PHP cURL extension.

## 5. Pages included
- `index.php` — registration and login
- `dashboard.php` — household overview
- `expenses.php` — expense tracking
- `groceries.php` — grocery checklist
- `tasks.php` — task list
- `bills.php` — bill due-date tracking
- `assistant.php` + `ai_api.php` — AI chat
- `settings.php` — integration instructions
- `send_test_email.php` + `mailer.php` — Gmail SMTP test
- `database.sql` — MySQL schema

## 6. Troubleshooting
- **Object not found:** Check that folder is exactly `C:\xampp\htdocs\HomeEase-AI` and URL is `http://localhost/HomeEase-AI/`.
- **Database connection error:** Ensure MySQL is running and import `database.sql`.
- **Blank page / PHP error:** Check `C:\xampp\php\logs\php_error_log` or Apache error log in XAMPP.
- **Gmail fails:** Confirm PHPMailer is installed, 2-Step Verification is enabled, App Password is correct, and Apache can read the environment variables.
- **AI does not answer:** Add a valid API key, check cURL is enabled in `php.ini`, and verify the model name is available.
- **WhatsApp button goes to settings:** Replace the placeholder number in `config.php`.

## Important before public hosting
This is an educational starter, not a production-ready service. Before real users: add email verification, password reset, rate limiting, stronger authorization and audit logs, HTTPS, secure secret storage, backups, privacy notice and consent. Add household sharing with explicit invitations and per-user permissions. Validate and test all inputs. Do not store payment card details.

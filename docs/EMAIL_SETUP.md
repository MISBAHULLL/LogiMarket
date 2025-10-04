# EMAIL CONFIGURATION SETUP

## Quick Setup Options

### Option 1: Gmail SMTP (Recommended for Development)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_gmail@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@authportal.com"
MAIL_FROM_NAME="Auth Portal"
```

**Setup Steps for Gmail:**
1. Enable 2-Factor Authentication on your Gmail account
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Use the 16-character app password in MAIL_PASSWORD
4. Replace `your_gmail@gmail.com` with your actual Gmail address

### Option 2: Mailtrap (For Testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@authportal.com"
MAIL_FROM_NAME="Auth Portal"
```

**Setup Steps for Mailtrap:**
1. Sign up at https://mailtrap.io/
2. Create a new inbox
3. Copy credentials from the SMTP settings
4. All emails will be caught by Mailtrap (safe for testing)

### Option 3: Local SMTP Server (For Production)
```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_server.com
MAIL_PORT=587
MAIL_USERNAME=your_smtp_username
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourcompany.com"
MAIL_FROM_NAME="Your Company"
```

### Option 4: Log Only (Current - For Debug)
```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@authportal.com"
MAIL_FROM_NAME="Auth Portal"
```

## Testing Email Setup

After configuration, test with:

```bash
php artisan tinker
```

Then run:
```php
Mail::raw('Test email from Auth Portal', function ($message) {
    $message->to('your-test-email@example.com')
            ->subject('Test Email');
});
```

## Common Issues & Solutions

1. **Gmail "Less Secure Apps"** - Use App Password instead
2. **Outlook/Hotmail** - Use outlook.live.com as MAIL_HOST
3. **SSL Certificate Issues** - Set MAIL_ENCRYPTION=null for local testing
4. **Port Issues** - Try 465 (SSL) or 2587 if 587 doesn't work

## Environment Variables Reference

- `MAIL_MAILER`: Driver (smtp, log, array, sendmail)
- `MAIL_HOST`: SMTP server hostname
- `MAIL_PORT`: SMTP port (587 for TLS, 465 for SSL, 25 for no encryption)
- `MAIL_USERNAME`: SMTP username (usually your email)
- `MAIL_PASSWORD`: SMTP password (use App Password for Gmail)
- `MAIL_ENCRYPTION`: tls, ssl, or null
- `MAIL_FROM_ADDRESS`: From email address
- `MAIL_FROM_NAME`: From name

## Quick Gmail Setup Script

Run this to quickly setup Gmail:

```bash
# Replace with your actual Gmail and App Password
export GMAIL_EMAIL="your-email@gmail.com"
export GMAIL_APP_PASSWORD="your-16-char-app-password"

sed -i "s/MAIL_USERNAME=.*/MAIL_USERNAME=${GMAIL_EMAIL}/" .env
sed -i "s/MAIL_PASSWORD=.*/MAIL_PASSWORD=${GMAIL_APP_PASSWORD}/" .env
```
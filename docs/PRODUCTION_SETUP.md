# 🚀 Production Setup Guide

## 📧 Email Configuration (Required for Forgot Password)

### Option 1: Gmail SMTP
1. Enable 2-Factor Authentication on your Gmail account
2. Generate App Password: https://myaccount.google.com/apppasswords
3. Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_16_digit_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your_email@gmail.com"
MAIL_FROM_NAME="Your App Name"
```

### Option 2: SendGrid (Recommended for Production)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your_sendgrid_api_key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="Your App Name"
```

## 🔐 OAuth Setup (Required for Social Login)

### Google OAuth
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create new project or select existing
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add authorized redirect URI: `https://yourdomain.com/api/auth/callback/google`
6. Update `.env`:
```env
GOOGLE_CLIENT_ID=your_actual_client_id
GOOGLE_CLIENT_SECRET=your_actual_client_secret
```

### Facebook OAuth
1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create new app
3. Setup Facebook Login product
4. Add valid OAuth redirect URI: `https://yourdomain.com/api/auth/callback/facebook`
5. Update `.env`:
```env
FACEBOOK_CLIENT_ID=your_actual_app_id
FACEBOOK_CLIENT_SECRET=your_actual_app_secret
```

### LinkedIn OAuth
1. Go to [LinkedIn Developers](https://www.linkedin.com/developers/)
2. Create new app
3. Add authorized redirect URL: `https://yourdomain.com/api/auth/callback/linkedin`
4. Update `.env`:
```env
LINKEDIN_CLIENT_ID=your_actual_client_id
LINKEDIN_CLIENT_SECRET=your_actual_client_secret
```

## 🌐 Production Deployment

### 1. Update Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database (Use MySQL/PostgreSQL for production)
DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

# CORS
SANCTUM_STATEFUL_DOMAINS=yourdomain.com
FRONTEND_URL=https://yourdomain.com
```

### 2. Update CORS Configuration
In `config/cors.php`:
```php
'allowed_origins' => [
    'https://yourdomain.com',
],
```

### 3. Build and Deploy
```bash
# Backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Frontend
npm run build
# Copy dist/* to your web server
```

## ✅ Testing Checklist

### Email Functionality
- [ ] Forgot password sends email
- [ ] Reset password link works
- [ ] Email templates display correctly

### Social Login
- [ ] Google login redirects correctly
- [ ] Facebook login works
- [ ] LinkedIn login functions
- [ ] User data is saved properly

### Authentication
- [ ] Registration creates user
- [ ] Login returns valid token
- [ ] Protected routes work
- [ ] Logout invalidates token

### Production Readiness
- [ ] HTTPS enabled
- [ ] Database optimized
- [ ] Error logging configured
- [ ] Backup system in place
- [ ] Monitoring setup

## 🔧 Troubleshooting

### Social Login Issues
1. Check OAuth app settings
2. Verify redirect URIs match exactly
3. Ensure credentials are correct
4. Check Laravel logs: `storage/logs/laravel.log`

### Email Issues
1. Test SMTP connection
2. Check spam folder
3. Verify email credentials
4. Test with different email provider

### CORS Issues
1. Update allowed origins
2. Clear config cache: `php artisan config:clear`
3. Check browser network tab for errors

## 📞 Support
For production issues, check:
1. Laravel logs: `storage/logs/`
2. Web server error logs
3. Database connection
4. Third-party service status
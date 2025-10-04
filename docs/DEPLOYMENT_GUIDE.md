# Laravel Auth System - Production Deployment Guide

## Prerequisites
- PostgreSQL 12+
- PHP 8.2+
- Composer
- Web server (Nginx/Apache)

## 1. Environment Setup

### Update .env for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database
DB_CONNECTION=pgsql
DB_HOST=your_db_host
DB_PORT=5432
DB_DATABASE=laravel_auth
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com

# OAuth Credentials (Production)
GOOGLE_CLIENT_ID=your_production_google_client_id
GOOGLE_CLIENT_SECRET=your_production_google_client_secret
GOOGLE_REDIRECT_URI=https://yourdomain.com/api/auth/callback/google

FACEBOOK_CLIENT_ID=your_production_facebook_client_id
FACEBOOK_CLIENT_SECRET=your_production_facebook_client_secret
FACEBOOK_REDIRECT_URI=https://yourdomain.com/api/auth/callback/facebook

LINKEDIN_CLIENT_ID=your_production_linkedin_client_id
LINKEDIN_CLIENT_SECRET=your_production_linkedin_client_secret
LINKEDIN_REDIRECT_URI=https://yourdomain.com/api/auth/callback/linkedin

# Frontend URL
FRONTEND_URL=https://yourfrontend.com

# Session & Cache
SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

## 2. Database Setup

### Run PostgreSQL Setup
```sql
-- Connect to PostgreSQL as superuser
psql -U postgres

-- Run the setup script
\i database/sql/setup_database.sql
```

### Run Migrations
```bash
php artisan migrate --force
```

## 3. OAuth Provider Setup

### Google OAuth
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create new project or select existing
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add authorized redirect URIs:
   - `https://yourdomain.com/api/auth/callback/google`

### Facebook OAuth
1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create new app
3. Add Facebook Login product
4. Configure Valid OAuth Redirect URIs:
   - `https://yourdomain.com/api/auth/callback/facebook`

### LinkedIn OAuth
1. Go to [LinkedIn Developers](https://www.linkedin.com/developers/)
2. Create new app
3. Add Sign In with LinkedIn product
4. Configure Authorized redirect URLs:
   - `https://yourdomain.com/api/auth/callback/linkedin`

## 4. Deployment Commands

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate application key
php artisan key:generate

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Create storage link
php artisan storage:link

# Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 5. Web Server Configuration

### Nginx Configuration
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/laravel-auth/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 6. Security Checklist

- [ ] Set `APP_DEBUG=false` in production
- [ ] Use HTTPS for all OAuth redirects
- [ ] Set strong database passwords
- [ ] Configure firewall rules
- [ ] Enable rate limiting
- [ ] Set up SSL certificates
- [ ] Configure CORS properly
- [ ] Use environment variables for secrets
- [ ] Set up monitoring and logging

## 7. Testing

### Test OAuth Flows
1. Test Google login: `GET /api/auth/google`
2. Test Facebook login: `GET /api/auth/facebook`
3. Test LinkedIn login: `GET /api/auth/linkedin`

### Test Email
```bash
php artisan tinker
Mail::raw('Test email', function($msg) { $msg->to('test@example.com')->subject('Test'); });
```

## 8. Monitoring

### Log Files
- Laravel logs: `storage/logs/laravel.log`
- Web server logs: `/var/log/nginx/` or `/var/log/apache2/`

### Health Check Endpoint
Add to routes/api.php:
```php
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});
```
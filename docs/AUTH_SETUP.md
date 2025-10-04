# Laravel Authentication System

Sistem autentikasi lengkap dengan login/register biasa, social login (Google, Facebook, LinkedIn), dan forgot password.

## Quick Setup

### 1. Install Dependencies
```bash
composer install
```

### 2. Database Setup
```bash
# Setup PostgreSQL database
psql -U postgres -f database/sql/setup_database.sql

# Run migrations
php artisan migrate
```

### 3. Configure OAuth (Optional)
Update `.env` dengan credentials OAuth yang valid:
```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret

FACEBOOK_CLIENT_ID=your_facebook_client_id
FACEBOOK_CLIENT_SECRET=your_facebook_client_secret

LINKEDIN_CLIENT_ID=your_linkedin_client_id
LINKEDIN_CLIENT_SECRET=your_linkedin_client_secret
```

### 4. Start Server
```bash
php artisan serve
```

## API Endpoints

### Authentication
- `POST /api/register` - Register user baru
- `POST /api/login` - Login dengan email/password
- `POST /api/logout` - Logout (requires auth)
- `GET /api/user` - Get user data (requires auth)

### Password Reset
- `POST /api/forgot-password` - Kirim reset link
- `POST /api/reset-password` - Reset password dengan token

### Social Login
- `GET /api/auth/google` - Redirect ke Google
- `GET /api/auth/callback/google` - Callback dari Google
- `GET /api/auth/facebook` - Redirect ke Facebook
- `GET /api/auth/callback/facebook` - Callback dari Facebook
- `GET /api/auth/linkedin` - Redirect ke LinkedIn
- `GET /api/auth/callback/linkedin` - Callback dari LinkedIn

## Web Routes (Blade Views)

- `GET /login` - Form login
- `GET /register` - Form register
- `GET /forgot-password` - Form forgot password
- `GET /reset-password/{token}` - Form reset password

## Features

✅ **Login/Register** dengan email & password  
✅ **Social Login** dengan Google, Facebook, LinkedIn  
✅ **Forgot Password** dengan email reset link  
✅ **PostgreSQL** database support  
✅ **Laravel Sanctum** untuk API authentication  
✅ **Blade Views** untuk form UI  
✅ **Production Ready** dengan deployment guide  

## Database Schema

### Users Table
```sql
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- email_verified_at (timestamp, nullable)
- password (varchar, nullable) -- nullable untuk social login
- provider (varchar, nullable) -- google, facebook, linkedin
- provider_id (varchar, nullable) -- ID dari provider
- remember_token (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

## Testing

### Test dengan cURL
```bash
# Register
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password","password_confirmation":"password"}'

# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

### Test Social Login
1. Buka browser: `http://localhost:8000/api/auth/google`
2. Login dengan Google
3. Akan redirect ke frontend dengan token

## Production Deployment

Lihat file `DEPLOYMENT_GUIDE.md` untuk panduan lengkap deployment ke production.
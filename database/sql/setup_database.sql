-- PostgreSQL Database Setup untuk Laravel Auth
-- Jalankan query ini di PostgreSQL untuk membuat database dan user

-- Buat database
CREATE DATABASE laravel_auth;

-- Buat user dan berikan privileges
CREATE USER laravel_user WITH PASSWORD 'password';
GRANT ALL PRIVILEGES ON DATABASE laravel_auth TO laravel_user;

-- Connect ke database laravel_auth dan berikan privileges pada schema
\c laravel_auth;
GRANT ALL ON SCHEMA public TO laravel_user;
GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO laravel_user;
GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO laravel_user;

-- Alternatif: Jika ingin menggunakan user postgres yang sudah ada
-- UPDATE .env file dengan:
-- DB_USERNAME=postgres
-- DB_PASSWORD=your_postgres_password
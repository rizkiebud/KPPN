# Attendance HR App - Deployment Guide

Panduan lengkap untuk deployment aplikasi Attendance HR dari development hingga production.

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Backend Setup (Laravel)](#backend-setup-laravel)
3. [Mobile App Setup (React Native)](#mobile-app-setup-react-native)
4. [Development Workflow](#development-workflow)
5. [Production Deployment](#production-deployment)
6. [Troubleshooting](#troubleshooting)

---

## Prerequisites

### Software Requirements

1. **Backend (Laravel)**
   - PHP 8.1 or higher
   - Composer 2.x
   - MySQL 8.0 or PostgreSQL
   - Redis (optional, for caching)

2. **Mobile App (React Native)**
   - Node.js 14.x or higher
   - npm 6.x or yarn 1.22.x
   - Expo CLI
   - Android Studio (for Android)
   - Xcode (for iOS - macOS only)

3. **Development Tools**
   - Git
   - VS Code or Android Studio
   - Postman (for API testing)

---

## Backend Setup (Laravel)

### 1. Install Dependencies

```bash
cd /path/to/your/project
composer install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file:

```env
APP_NAME="Attendance HR API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=attendance_hr
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
```

### 3. Database Setup

Create the database:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE attendance_hr;
EXIT;
```

Run migrations:

```bash
php artisan migrate
```

### 4. Create Sample Data (Optional)

Create seeders for testing:

```bash
php artisan make:seeder UserSeeder
php artisan make:seeder AttendanceSeeder
php artisan db:seed
```

### 5. Storage Setup

```bash
php artisan storage:link
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 6. Start Development Server

```bash
php artisan serve
```

API will be available at `http://localhost:8000`

---

## Mobile App Setup (React Native)

### 1. Navigate to Mobile App Directory

```bash
cd mobile-app
```

### 2. Install Dependencies

```bash
npm install
```

### 3. Configure API Endpoint

Edit `src/constants/config.js`:

```javascript
// For local development
export const API_BASE_URL = 'http://localhost:8000/api';

// For testing on physical device (replace with your IP)
export const API_BASE_URL = 'http://192.168.1.100:8000/api';

// For production
export const API_BASE_URL = 'https://api.yourcompany.com/api';
```

### 4. Configure Office Location

Edit `src/constants/config.js`:

```javascript
export const ATTENDANCE_SETTINGS = {
  MAX_DISTANCE: 100, // meters
  OFFICE_LOCATION: {
    latitude: -6.2088,  // Replace with your office coordinates
    longitude: 106.8456,
  },
  // ... other settings
};
```

### 5. Run the App

#### Development Mode

```bash
# Start Metro bundler
npm start

# Run on Android
npm run android

# Run on iOS (macOS only)
npm run ios

# Run on web
npm run web
```

#### Using Expo Go (Recommended for quick testing)

1. Install Expo Go app on your phone
2. Run `npm start`
3. Scan QR code with Expo Go

---

## Development Workflow

### Backend Development

1. **Creating New API Endpoints**

```bash
php artisan make:controller Api/NewController
php artisan make:model NewModel -m
```

2. **Adding Routes**

Edit `routes/api.php`:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('new-endpoint', NewController::class);
});
```

3. **Testing API**

Use Postman or curl:

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password"}'

# Use token in subsequent requests
curl -X GET http://localhost:8000/api/attendance/today \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Mobile App Development

1. **Creating New Screens**

```bash
# Create new screen file
touch src/screens/NewFeature/NewScreen.js
```

2. **Adding to Navigation**

Edit `src/navigation/AppNavigator.js`:

```javascript
import NewScreen from '../screens/NewFeature/NewScreen';

// Add to stack navigator
<Stack.Screen name="NewScreen" component={NewScreen} />
```

3. **Hot Reload**

Changes will automatically reload. If not:
- Press `r` in terminal to reload
- Press `Shift + R` to reload and clear cache

---

## Production Deployment

### Backend Deployment

#### 1. Server Requirements

- Ubuntu 20.04 or higher
- Nginx or Apache
- PHP 8.1+ with required extensions
- MySQL/PostgreSQL
- SSL Certificate (Let's Encrypt recommended)

#### 2. Server Setup

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP and extensions
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml \
  php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install MySQL
sudo apt install mysql-server
```

#### 3. Deploy Application

```bash
# Clone repository
git clone https://github.com/yourcompany/attendance-hr.git
cd attendance-hr

# Install dependencies
composer install --optimize-autoloader --no-dev

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate --force

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 4. Nginx Configuration

```nginx
server {
    listen 80;
    server_name api.yourcompany.com;
    root /var/www/attendance-hr/public;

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
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### 5. SSL Setup with Let's Encrypt

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d api.yourcompany.com
```

### Mobile App Deployment

#### Option 1: Build APK (Android)

1. **Install EAS CLI**

```bash
npm install -g eas-cli
```

2. **Configure EAS**

```bash
eas login
eas build:configure
```

3. **Build APK**

```bash
# Build for internal distribution
eas build --platform android --profile preview

# Build for Play Store
eas build --platform android --profile production
```

4. **Download and Distribute**

- APK will be available in Expo dashboard
- Download and distribute via email, website, or MDM solution
- Or submit to Google Play Store

#### Option 2: Google Play Store

1. **Prepare App**

Edit `app.json`:

```json
{
  "expo": {
    "name": "Attendance HR",
    "slug": "attendance-hr",
    "version": "1.0.0",
    "android": {
      "package": "com.yourcompany.attendancehr",
      "versionCode": 1,
      "permissions": [
        "ACCESS_FINE_LOCATION",
        "CAMERA",
        "READ_EXTERNAL_STORAGE",
        "WRITE_EXTERNAL_STORAGE"
      ]
    }
  }
}
```

2. **Build Production APK/AAB**

```bash
eas build --platform android --profile production
```

3. **Submit to Play Store**

```bash
eas submit --platform android
```

#### iOS Deployment

1. **Build for iOS**

```bash
eas build --platform ios --profile production
```

2. **Submit to App Store**

```bash
eas submit --platform ios
```

### Over-The-Air (OTA) Updates

For quick updates without app store review:

```bash
# Publish update
eas update --branch production --message "Bug fixes"
```

Users will automatically receive the update on next app launch.

---

## Environment-Specific Configuration

### Development

```javascript
// src/constants/config.js
export const API_BASE_URL = 'http://localhost:8000/api';
export const APP_ENV = 'development';
```

### Staging

```javascript
export const API_BASE_URL = 'https://staging-api.yourcompany.com/api';
export const APP_ENV = 'staging';
```

### Production

```javascript
export const API_BASE_URL = 'https://api.yourcompany.com/api';
export const APP_ENV = 'production';
```

---

## Monitoring & Maintenance

### Backend Monitoring

1. **Laravel Telescope** (Development)

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

2. **Logs**

```bash
tail -f storage/logs/laravel.log
```

3. **Performance Monitoring**

- Use services like New Relic, DataDog, or Laravel Forge
- Monitor database queries
- Set up error tracking with Sentry

### Mobile App Monitoring

1. **Expo Analytics**

Built-in analytics available in Expo dashboard

2. **Crashlytics**

```bash
npm install @react-native-firebase/crashlytics
```

3. **Performance Monitoring**

```bash
npm install @react-native-firebase/perf
```

---

## Backup Strategy

### Database Backup

```bash
# Daily backup script
mysqldump -u root -p attendance_hr > backup_$(date +%Y%m%d).sql

# Automated backup with cron
0 2 * * * /path/to/backup-script.sh
```

### File Backup

```bash
# Backup uploads and storage
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/app/public
```

---

## Security Checklist

- [ ] SSL/HTTPS enabled
- [ ] Environment variables secured
- [ ] Database credentials secured
- [ ] API rate limiting configured
- [ ] CORS properly configured
- [ ] File upload validation
- [ ] SQL injection protection
- [ ] XSS protection
- [ ] CSRF protection
- [ ] Regular security updates
- [ ] Backup strategy in place
- [ ] Error logging (without sensitive data)

---

## Scaling Considerations

### Backend

1. **Database Optimization**
   - Indexes on frequently queried columns
   - Query optimization
   - Database replication

2. **Caching**
   - Redis for session and cache
   - API response caching
   - CDN for static assets

3. **Load Balancing**
   - Multiple application servers
   - Database read replicas
   - Queue workers for background jobs

### Mobile App

1. **Optimize Images**
   - Compress images before upload
   - Use appropriate image sizes
   - Lazy loading

2. **API Optimization**
   - Pagination for large datasets
   - Batch requests where possible
   - Implement caching

---

## Troubleshooting

### Common Backend Issues

1. **500 Internal Server Error**
   - Check `storage/logs/laravel.log`
   - Verify file permissions
   - Clear cache: `php artisan cache:clear`

2. **CORS Errors**
   - Configure `config/cors.php`
   - Add allowed origins

3. **Database Connection Issues**
   - Verify credentials in `.env`
   - Check MySQL service: `sudo systemctl status mysql`

### Common Mobile App Issues

1. **Metro Bundler Issues**
   ```bash
   npm start -- --reset-cache
   ```

2. **Build Failures**
   ```bash
   rm -rf node_modules
   npm install
   ```

3. **Location Not Working**
   - Check permissions in `app.json`
   - Request permissions at runtime
   - Test on physical device

---

## Support

For deployment support:
- Email: devops@yourcompany.com
- Slack: #attendance-hr-dev
- Documentation: https://docs.yourcompany.com

---

## License

Copyright © 2024 Your Company. All rights reserved.

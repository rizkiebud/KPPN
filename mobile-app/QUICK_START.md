# Quick Start Guide - Attendance HR App

Panduan cepat untuk menjalankan aplikasi dalam 5 menit!

## 🚀 Quick Setup

### 1. Backend Setup (2 menit)

```bash
# Navigate to Laravel project
cd /path/to/KPPN

# Install dependencies (if needed)
composer install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Setup database
php artisan migrate

# Start server
php artisan serve
```

Backend will run at: `http://localhost:8000`

### 2. Mobile App Setup (3 menit)

```bash
# Navigate to mobile app
cd /path/to/KPPN/mobile-app

# Install dependencies
npm install

# Start the app
npm start
```

Scan QR code with Expo Go app, or press:
- `a` - Open on Android
- `i` - Open on iOS
- `w` - Open on Web

## 📱 Test Login Credentials

```
Email: admin@example.com
Password: password

Email: employee@example.com
Password: password
```

## 🔧 Configuration

### Set Your Office Location

Edit `mobile-app/src/constants/config.js`:

```javascript
OFFICE_LOCATION: {
  latitude: -6.2088,   // Your office latitude
  longitude: 106.8456, // Your office longitude
},
```

### Connect to Backend

If testing on physical device, update API URL in `mobile-app/src/constants/config.js`:

```javascript
// Find your computer's IP address
// Windows: ipconfig
// Mac/Linux: ifconfig

export const API_BASE_URL = 'http://YOUR_IP:8000/api';
// Example: 'http://192.168.1.100:8000/api'
```

## ✅ Features Checklist

### Employee Features
- ✅ Login/Register/Logout
- ✅ Check In with GPS + Photo
- ✅ Check Out
- ✅ View Attendance History
- ✅ Request Leave
- ✅ View Leave Status
- ✅ Edit Profile
- ✅ Change Password

### Admin/HR Features
- ✅ Dashboard with Statistics
- ✅ View All Employees
- ✅ Approve/Reject Leave Requests
- ✅ View Attendance Reports

## 📖 Documentation

- **Full README**: See [README.md](./README.md)
- **API Documentation**: See [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)
- **Deployment Guide**: See [DEPLOYMENT_GUIDE.md](./DEPLOYMENT_GUIDE.md)

## 🆘 Common Issues

### Metro Bundler Error
```bash
npm start -- --reset-cache
```

### Can't Connect to Backend
- Make sure Laravel is running (`php artisan serve`)
- Check your IP address in `config.js`
- Make sure phone and computer are on same network

### Location Permission Denied
- Go to phone settings
- Find Expo Go app
- Enable Location permission

### Camera Not Working
- Go to phone settings
- Find Expo Go app
- Enable Camera permission

## 📞 Need Help?

Check the full documentation or contact:
- Email: support@yourcompany.com
- GitHub Issues: [Create an issue](https://github.com/yourcompany/attendance-hr/issues)

## 🎉 You're Ready!

Start exploring the app. Happy coding! 🚀

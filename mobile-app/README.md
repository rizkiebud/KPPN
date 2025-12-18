# Attendance HR App - React Native

Aplikasi Absensi dan Manajemen HR berbasis Android yang dibangun dengan React Native dan Expo.

## Features

### 👤 Employee Features
- **Authentication**
  - Login dengan email dan password
  - Register akun baru
  - Forgot password
  - Profile management

- **Attendance**
  - Check-in dengan GPS location verification
  - Check-out tracking
  - Foto selfie saat absensi
  - Riwayat absensi dengan filter
  - Statistik kehadiran bulanan

- **Leave Management**
  - Pengajuan cuti (tahunan, sakit, pribadi, dll)
  - Tracking status pengajuan
  - Riwayat cuti
  - Sisa kuota cuti

- **Dashboard**
  - Ringkasan absensi hari ini
  - Statistik kehadiran bulan ini
  - Quick actions menu

### 👨‍💼 HR/Admin Features
- **Employee Management**
  - Daftar semua karyawan
  - Detail informasi karyawan
  - Search dan filter karyawan

- **Leave Approval**
  - Approve/reject pengajuan cuti
  - Tracking pengajuan pending
  - Alasan penolakan

- **Dashboard Admin**
  - Monitoring kehadiran real-time
  - Statistik karyawan
  - Laporan dan analitik

- **Reports**
  - Laporan absensi
  - Laporan cuti
  - Export data (PDF/Excel)

## Tech Stack

- **Framework**: React Native (Expo)
- **Navigation**: React Navigation v6
- **State Management**: Context API
- **HTTP Client**: Axios
- **Location**: Expo Location
- **Camera**: Expo Camera
- **UI Components**: Custom components
- **Notifications**: Expo Notifications

## Installation

### Prerequisites
- Node.js (v14 or higher)
- npm or yarn
- Expo CLI
- Android Studio (for Android development)
- Xcode (for iOS development - macOS only)

### Setup

1. Clone the repository:
```bash
cd mobile-app
```

2. Install dependencies:
```bash
npm install
```

3. Configure API endpoint:
Edit `src/constants/config.js`:
```javascript
export const API_BASE_URL = 'http://your-api-url/api';
```

4. Configure office location:
Edit `ATTENDANCE_SETTINGS` in `src/constants/config.js`:
```javascript
OFFICE_LOCATION: {
  latitude: -6.2088,  // Your office latitude
  longitude: 106.8456, // Your office longitude
},
```

5. Run the app:
```bash
# For Android
npm run android

# For iOS
npm run ios

# For web
npm run web

# For development
npm start
```

## Project Structure

```
mobile-app/
├── App.js                      # Main app component
├── app.json                    # Expo configuration
├── package.json                # Dependencies
└── src/
    ├── assets/                 # Images, icons, fonts
    ├── components/             # Reusable components
    │   ├── common/            # Common components (Button, Input, Card, etc)
    │   ├── attendance/        # Attendance-specific components
    │   └── leave/             # Leave-specific components
    ├── constants/              # Constants and configuration
    │   ├── colors.js          # Color palette
    │   └── config.js          # App configuration
    ├── context/                # React Context
    │   └── AuthContext.js     # Authentication context
    ├── navigation/             # Navigation setup
    │   └── AppNavigator.js    # Main navigator
    ├── screens/                # Screen components
    │   ├── Auth/              # Authentication screens
    │   ├── Dashboard/         # Dashboard screens
    │   ├── Attendance/        # Attendance screens
    │   ├── Leave/             # Leave screens
    │   ├── Profile/           # Profile screens
    │   └── Admin/             # Admin screens
    ├── services/               # API services
    │   └── api.js             # API client and endpoints
    └── utils/                  # Utility functions
        └── helpers.js         # Helper functions
```

## API Integration

### Base URL
Configure your Laravel backend API URL in `src/constants/config.js`.

### Required Endpoints

#### Authentication
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Register
- `POST /api/auth/logout` - Logout
- `POST /api/auth/forgot-password` - Forgot password
- `GET /api/auth/profile` - Get user profile
- `PUT /api/auth/profile` - Update profile
- `POST /api/auth/change-password` - Change password

#### Attendance
- `POST /api/attendance/check-in` - Check in
- `POST /api/attendance/check-out` - Check out
- `GET /api/attendance/today` - Get today's attendance
- `GET /api/attendance/history` - Get attendance history
- `GET /api/attendance/statistics` - Get statistics
- `GET /api/attendance/monthly/{year}/{month}` - Get monthly attendance

#### Leave
- `GET /api/leaves` - Get all leaves
- `GET /api/leaves/{id}` - Get leave detail
- `POST /api/leaves` - Create leave request
- `PUT /api/leaves/{id}` - Update leave
- `DELETE /api/leaves/{id}` - Delete leave
- `POST /api/leaves/{id}/approve` - Approve leave
- `POST /api/leaves/{id}/reject` - Reject leave
- `POST /api/leaves/{id}/cancel` - Cancel leave
- `GET /api/leaves/balance` - Get leave balance
- `GET /api/leaves/pending` - Get pending leaves

#### Employees (Admin)
- `GET /api/employees` - Get all employees
- `GET /api/employees/{id}` - Get employee detail
- `POST /api/employees` - Create employee
- `PUT /api/employees/{id}` - Update employee
- `DELETE /api/employees/{id}` - Delete employee

#### Reports (Admin)
- `GET /api/reports/dashboard` - Get dashboard data
- `GET /api/reports/attendance` - Get attendance report
- `GET /api/reports/leave` - Get leave report

## Configuration

### Attendance Settings

Edit `src/constants/config.js` to customize attendance settings:

```javascript
export const ATTENDANCE_SETTINGS = {
  // Maximum distance from office in meters
  MAX_DISTANCE: 100,

  // Office Location
  OFFICE_LOCATION: {
    latitude: -6.2088,
    longitude: 106.8456,
  },

  // Check-in/out time limits
  CHECK_IN_START: '07:00',
  CHECK_IN_END: '09:00',
  CHECK_OUT_START: '16:00',
  CHECK_OUT_END: '20:00',

  // Late tolerance in minutes
  LATE_TOLERANCE: 15,
};
```

### Leave Types

Customize leave types in `src/constants/config.js`:

```javascript
export const LEAVE_TYPES = [
  { id: 'annual', label: 'Cuti Tahunan', color: '#3B82F6' },
  { id: 'sick', label: 'Sakit', color: '#EF4444' },
  { id: 'personal', label: 'Cuti Pribadi', color: '#8B5CF6' },
  // Add more types as needed
];
```

## Permissions

The app requires the following permissions:

### Android
- `ACCESS_FINE_LOCATION` - For GPS-based attendance
- `CAMERA` - For selfie during check-in
- `READ_EXTERNAL_STORAGE` - For photo upload
- `WRITE_EXTERNAL_STORAGE` - For saving photos

### iOS
- `NSLocationWhenInUseUsageDescription` - Location access
- `NSCameraUsageDescription` - Camera access
- `NSPhotoLibraryUsageDescription` - Photo library access

## Building for Production

### Android APK

1. Configure `app.json`:
```json
{
  "expo": {
    "android": {
      "package": "com.yourcompany.attendancehr",
      "versionCode": 1
    }
  }
}
```

2. Build:
```bash
eas build --platform android
```

### iOS

1. Configure `app.json`:
```json
{
  "expo": {
    "ios": {
      "bundleIdentifier": "com.yourcompany.attendancehr",
      "buildNumber": "1.0.0"
    }
  }
}
```

2. Build:
```bash
eas build --platform ios
```

## Development

### Run on Device

1. Install Expo Go app on your device
2. Run `npm start`
3. Scan QR code with Expo Go

### Debug

```bash
# Enable React Native Debugger
npm run android -- --variant=debug

# View logs
npx react-native log-android  # For Android
npx react-native log-ios      # For iOS
```

## Troubleshooting

### Common Issues

1. **Metro bundler cache issues**
```bash
npm start -- --reset-cache
```

2. **Dependency issues**
```bash
rm -rf node_modules
npm install
```

3. **Android build issues**
```bash
cd android
./gradlew clean
cd ..
npm run android
```

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License.

## Support

For support, email support@yourcompany.com or create an issue in the repository.

## Acknowledgments

- React Native team
- Expo team
- All contributors

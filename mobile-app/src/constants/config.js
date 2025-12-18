// API Configuration
export const API_BASE_URL = 'http://localhost:8000/api';

// App Configuration
export const APP_NAME = 'Attendance HR';
export const APP_VERSION = '1.0.0';

// Storage Keys
export const STORAGE_KEYS = {
  AUTH_TOKEN: '@auth_token',
  USER_DATA: '@user_data',
  REMEMBER_ME: '@remember_me',
};

// Attendance Settings
export const ATTENDANCE_SETTINGS = {
  // Maximum distance from office in meters
  MAX_DISTANCE: 100,

  // Office Location (example coordinates)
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

// Leave Types
export const LEAVE_TYPES = [
  { id: 'annual', label: 'Cuti Tahunan', color: '#3B82F6' },
  { id: 'sick', label: 'Sakit', color: '#EF4444' },
  { id: 'personal', label: 'Cuti Pribadi', color: '#8B5CF6' },
  { id: 'maternity', label: 'Cuti Melahirkan', color: '#EC4899' },
  { id: 'paternity', label: 'Cuti Ayah', color: '#06B6D4' },
  { id: 'unpaid', label: 'Cuti Tanpa Gaji', color: '#6B7280' },
];

// Leave Status
export const LEAVE_STATUS = {
  PENDING: 'pending',
  APPROVED: 'approved',
  REJECTED: 'rejected',
  CANCELLED: 'cancelled',
};

// User Roles
export const USER_ROLES = {
  ADMIN: 'admin',
  HR: 'hr',
  EMPLOYEE: 'employee',
  MANAGER: 'manager',
};

export default {
  API_BASE_URL,
  APP_NAME,
  APP_VERSION,
  STORAGE_KEYS,
  ATTENDANCE_SETTINGS,
  LEAVE_TYPES,
  LEAVE_STATUS,
  USER_ROLES,
};

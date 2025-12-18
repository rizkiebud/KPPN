import moment from 'moment';
import { ATTENDANCE_SETTINGS } from '../constants/config';

/**
 * Format date to readable string
 */
export const formatDate = (date, format = 'DD MMM YYYY') => {
  return moment(date).format(format);
};

/**
 * Format time to readable string
 */
export const formatTime = (date, format = 'HH:mm') => {
  return moment(date).format(format);
};

/**
 * Format date time to readable string
 */
export const formatDateTime = (date, format = 'DD MMM YYYY HH:mm') => {
  return moment(date).format(format);
};

/**
 * Get relative time (e.g., "2 hours ago")
 */
export const getRelativeTime = (date) => {
  return moment(date).fromNow();
};

/**
 * Check if time is late
 */
export const isLate = (checkInTime) => {
  const checkIn = moment(checkInTime, 'HH:mm');
  const deadline = moment(ATTENDANCE_SETTINGS.CHECK_IN_END, 'HH:mm');
  return checkIn.isAfter(deadline);
};

/**
 * Calculate distance between two coordinates (Haversine formula)
 */
export const calculateDistance = (lat1, lon1, lat2, lon2) => {
  const R = 6371e3; // Earth radius in meters
  const φ1 = (lat1 * Math.PI) / 180;
  const φ2 = (lat2 * Math.PI) / 180;
  const Δφ = ((lat2 - lat1) * Math.PI) / 180;
  const Δλ = ((lon2 - lon1) * Math.PI) / 180;

  const a =
    Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
    Math.cos(φ1) * Math.cos(φ2) * Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

  return R * c; // Distance in meters
};

/**
 * Check if location is within office range
 */
export const isWithinOfficeRange = (userLat, userLon) => {
  const distance = calculateDistance(
    userLat,
    userLon,
    ATTENDANCE_SETTINGS.OFFICE_LOCATION.latitude,
    ATTENDANCE_SETTINGS.OFFICE_LOCATION.longitude
  );
  return distance <= ATTENDANCE_SETTINGS.MAX_DISTANCE;
};

/**
 * Calculate working hours
 */
export const calculateWorkingHours = (checkIn, checkOut) => {
  if (!checkIn || !checkOut) return 0;
  const start = moment(checkIn);
  const end = moment(checkOut);
  return end.diff(start, 'hours', true);
};

/**
 * Validate email format
 */
export const isValidEmail = (email) => {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
};

/**
 * Validate phone number
 */
export const isValidPhone = (phone) => {
  const phoneRegex = /^(\+62|62|0)[0-9]{9,12}$/;
  return phoneRegex.test(phone);
};

/**
 * Format currency (Indonesian Rupiah)
 */
export const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
  }).format(amount);
};

/**
 * Get initials from name
 */
export const getInitials = (name) => {
  if (!name) return '';
  const names = name.trim().split(' ');
  if (names.length === 1) return names[0].charAt(0).toUpperCase();
  return (names[0].charAt(0) + names[names.length - 1].charAt(0)).toUpperCase();
};

/**
 * Capitalize first letter
 */
export const capitalize = (str) => {
  if (!str) return '';
  return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
};

/**
 * Get greeting based on time
 */
export const getGreeting = () => {
  const hour = moment().hour();
  if (hour < 12) return 'Selamat Pagi';
  if (hour < 15) return 'Selamat Siang';
  if (hour < 18) return 'Selamat Sore';
  return 'Selamat Malam';
};

/**
 * Get status color based on attendance status
 */
export const getStatusColor = (status) => {
  const statusColors = {
    present: '#10B981',
    absent: '#EF4444',
    late: '#F59E0B',
    leave: '#8B5CF6',
    pending: '#F59E0B',
    approved: '#10B981',
    rejected: '#EF4444',
  };
  return statusColors[status?.toLowerCase()] || '#6B7280';
};

export default {
  formatDate,
  formatTime,
  formatDateTime,
  getRelativeTime,
  isLate,
  calculateDistance,
  isWithinOfficeRange,
  calculateWorkingHours,
  isValidEmail,
  isValidPhone,
  formatCurrency,
  getInitials,
  capitalize,
  getGreeting,
  getStatusColor,
};

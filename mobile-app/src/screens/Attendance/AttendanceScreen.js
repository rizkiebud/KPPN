import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  Alert,
  Image,
  TouchableOpacity,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import * as Location from 'expo-location';
import { Camera } from 'expo-camera';
import { attendanceAPI } from '../../services/api';
import Button from '../../components/common/Button';
import Card from '../../components/common/Card';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import {
  formatDate,
  formatTime,
  calculateDistance,
  isWithinOfficeRange,
} from '../../utils/helpers';
import { ATTENDANCE_SETTINGS } from '../../constants/config';

const AttendanceScreen = ({ navigation }) => {
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [todayAttendance, setTodayAttendance] = useState(null);
  const [location, setLocation] = useState(null);
  const [locationPermission, setLocationPermission] = useState(false);
  const [cameraPermission, setCameraPermission] = useState(false);
  const [showCamera, setShowCamera] = useState(false);
  const [photo, setPhoto] = useState(null);
  const [cameraRef, setCameraRef] = useState(null);

  useEffect(() => {
    requestPermissions();
    loadTodayAttendance();
  }, []);

  const requestPermissions = async () => {
    // Request location permission
    const { status: locationStatus } = await Location.requestForegroundPermissionsAsync();
    setLocationPermission(locationStatus === 'granted');

    // Request camera permission
    const { status: cameraStatus } = await Camera.requestCameraPermissionsAsync();
    setCameraPermission(cameraStatus === 'granted');

    if (locationStatus === 'granted') {
      getCurrentLocation();
    }
  };

  const getCurrentLocation = async () => {
    try {
      const location = await Location.getCurrentPositionAsync({
        accuracy: Location.Accuracy.High,
      });
      setLocation(location);
    } catch (error) {
      console.error('Error getting location:', error);
      Alert.alert('Error', 'Tidak dapat mendapatkan lokasi Anda');
    }
  };

  const loadTodayAttendance = async () => {
    try {
      const response = await attendanceAPI.getToday();
      if (response.success) {
        setTodayAttendance(response.data);
      }
    } catch (error) {
      console.error('Error loading attendance:', error);
    } finally {
      setLoading(false);
    }
  };

  const takePicture = async () => {
    if (cameraRef) {
      try {
        const photo = await cameraRef.takePictureAsync({
          quality: 0.7,
          base64: true,
        });
        setPhoto(photo);
        setShowCamera(false);
      } catch (error) {
        console.error('Error taking picture:', error);
        Alert.alert('Error', 'Gagal mengambil foto');
      }
    }
  };

  const validateCheckIn = () => {
    if (!locationPermission || !location) {
      Alert.alert('Error', 'Izin lokasi diperlukan untuk melakukan absensi');
      return false;
    }

    if (!cameraPermission || !photo) {
      Alert.alert('Error', 'Foto selfie diperlukan untuk melakukan absensi');
      return false;
    }

    const distance = calculateDistance(
      location.coords.latitude,
      location.coords.longitude,
      ATTENDANCE_SETTINGS.OFFICE_LOCATION.latitude,
      ATTENDANCE_SETTINGS.OFFICE_LOCATION.longitude
    );

    if (distance > ATTENDANCE_SETTINGS.MAX_DISTANCE) {
      Alert.alert(
        'Lokasi Tidak Valid',
        `Anda berada ${Math.round(distance)} meter dari kantor. Maksimal jarak ${ATTENDANCE_SETTINGS.MAX_DISTANCE} meter.`,
        [
          { text: 'OK' },
          {
            text: 'Coba Lagi',
            onPress: getCurrentLocation,
          },
        ]
      );
      return false;
    }

    return true;
  };

  const handleCheckIn = async () => {
    if (!validateCheckIn()) return;

    Alert.alert(
      'Konfirmasi Check In',
      'Apakah Anda yakin ingin melakukan check in?',
      [
        { text: 'Batal', style: 'cancel' },
        {
          text: 'Ya',
          onPress: async () => {
            setSubmitting(true);
            try {
              const formData = new FormData();
              formData.append('latitude', location.coords.latitude);
              formData.append('longitude', location.coords.longitude);
              formData.append('photo', {
                uri: photo.uri,
                type: 'image/jpeg',
                name: 'attendance.jpg',
              });

              const response = await attendanceAPI.checkIn(formData);

              if (response.success) {
                Alert.alert('Berhasil', 'Check in berhasil');
                setPhoto(null);
                loadTodayAttendance();
              } else {
                Alert.alert('Gagal', response.message);
              }
            } catch (error) {
              console.error('Error check in:', error);
              Alert.alert('Error', 'Terjadi kesalahan saat check in');
            } finally {
              setSubmitting(false);
            }
          },
        },
      ]
    );
  };

  const handleCheckOut = async () => {
    if (!locationPermission || !location) {
      Alert.alert('Error', 'Izin lokasi diperlukan untuk melakukan absensi');
      return;
    }

    Alert.alert(
      'Konfirmasi Check Out',
      'Apakah Anda yakin ingin melakukan check out?',
      [
        { text: 'Batal', style: 'cancel' },
        {
          text: 'Ya',
          onPress: async () => {
            setSubmitting(true);
            try {
              const data = {
                latitude: location.coords.latitude,
                longitude: location.coords.longitude,
              };

              const response = await attendanceAPI.checkOut(data);

              if (response.success) {
                Alert.alert('Berhasil', 'Check out berhasil');
                loadTodayAttendance();
              } else {
                Alert.alert('Gagal', response.message);
              }
            } catch (error) {
              console.error('Error check out:', error);
              Alert.alert('Error', 'Terjadi kesalahan saat check out');
            } finally {
              setSubmitting(false);
            }
          },
        },
      ]
    );
  };

  if (loading) {
    return <Loading message="Memuat data absensi..." />;
  }

  if (showCamera) {
    return (
      <View style={styles.cameraContainer}>
        <Camera
          style={styles.camera}
          type={Camera.Constants.Type.front}
          ref={(ref) => setCameraRef(ref)}
        >
          <View style={styles.cameraOverlay}>
            <TouchableOpacity
              style={styles.cameraCloseButton}
              onPress={() => setShowCamera(false)}
            >
              <Ionicons name="close" size={32} color={COLORS.white} />
            </TouchableOpacity>

            <View style={styles.cameraButtonContainer}>
              <TouchableOpacity style={styles.captureButton} onPress={takePicture}>
                <View style={styles.captureButtonInner} />
              </TouchableOpacity>
            </View>
          </View>
        </Camera>
      </View>
    );
  }

  const canCheckIn = !todayAttendance;
  const canCheckOut = todayAttendance && !todayAttendance.check_out;

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Current Time */}
      <Card variant="elevated" padding={20}>
        <Text style={styles.currentTime}>{formatTime(new Date())}</Text>
        <Text style={styles.currentDate}>{formatDate(new Date(), 'dddd, DD MMMM YYYY')}</Text>
      </Card>

      {/* Location Status */}
      <Card variant="default" padding={16}>
        <View style={styles.statusRow}>
          <Ionicons
            name={location ? 'location' : 'location-outline'}
            size={24}
            color={location ? COLORS.success : COLORS.error}
          />
          <View style={styles.statusText}>
            <Text style={styles.statusLabel}>Lokasi</Text>
            <Text style={styles.statusValue}>
              {location
                ? `${location.coords.latitude.toFixed(6)}, ${location.coords.longitude.toFixed(6)}`
                : 'Tidak tersedia'}
            </Text>
            {location && (
              <Text style={styles.distanceText}>
                Jarak dari kantor:{' '}
                {Math.round(
                  calculateDistance(
                    location.coords.latitude,
                    location.coords.longitude,
                    ATTENDANCE_SETTINGS.OFFICE_LOCATION.latitude,
                    ATTENDANCE_SETTINGS.OFFICE_LOCATION.longitude
                  )
                )}{' '}
                meter
              </Text>
            )}
          </View>
        </View>
      </Card>

      {/* Photo */}
      {canCheckIn && (
        <Card variant="default" padding={16}>
          <Text style={styles.cardTitle}>Foto Selfie</Text>
          {photo ? (
            <View style={styles.photoContainer}>
              <Image source={{ uri: photo.uri }} style={styles.photo} />
              <Button
                title="Ambil Ulang"
                onPress={() => setShowCamera(true)}
                variant="outline"
                size="small"
                style={styles.retakeButton}
              />
            </View>
          ) : (
            <Button
              title="Ambil Foto"
              onPress={() => setShowCamera(true)}
              variant="outline"
              icon={<Ionicons name="camera" size={20} color={COLORS.primary} />}
            />
          )}
        </Card>
      )}

      {/* Today's Attendance */}
      {todayAttendance && (
        <Card variant="elevated" padding={20}>
          <Text style={styles.cardTitle}>Absensi Hari Ini</Text>

          <View style={styles.attendanceInfo}>
            <View style={styles.attendanceRow}>
              <Ionicons name="enter-outline" size={24} color={COLORS.success} />
              <View style={styles.attendanceDetails}>
                <Text style={styles.attendanceLabel}>Check In</Text>
                <Text style={styles.attendanceTime}>
                  {formatTime(todayAttendance.check_in)}
                </Text>
                {todayAttendance.is_late && (
                  <Text style={styles.lateLabel}>Terlambat</Text>
                )}
              </View>
            </View>

            {todayAttendance.check_out ? (
              <View style={styles.attendanceRow}>
                <Ionicons name="exit-outline" size={24} color={COLORS.error} />
                <View style={styles.attendanceDetails}>
                  <Text style={styles.attendanceLabel}>Check Out</Text>
                  <Text style={styles.attendanceTime}>
                    {formatTime(todayAttendance.check_out)}
                  </Text>
                </View>
              </View>
            ) : null}
          </View>
        </Card>
      )}

      {/* Action Buttons */}
      <View style={styles.actions}>
        {canCheckIn && (
          <Button
            title="Check In"
            onPress={handleCheckIn}
            loading={submitting}
            disabled={!location || !photo}
            icon={<Ionicons name="enter" size={20} color={COLORS.white} />}
            style={styles.actionButton}
          />
        )}

        {canCheckOut && (
          <Button
            title="Check Out"
            onPress={handleCheckOut}
            loading={submitting}
            disabled={!location}
            variant="secondary"
            icon={<Ionicons name="exit" size={20} color={COLORS.white} />}
            style={styles.actionButton}
          />
        )}

        <Button
          title="Lihat Riwayat"
          onPress={() => navigation.navigate('AttendanceHistory')}
          variant="outline"
          icon={<Ionicons name="list" size={20} color={COLORS.primary} />}
          style={styles.actionButton}
        />
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: COLORS.background,
  },
  content: {
    padding: 16,
  },
  currentTime: {
    fontSize: 48,
    fontWeight: 'bold',
    color: COLORS.primary,
    textAlign: 'center',
  },
  currentDate: {
    fontSize: 16,
    color: COLORS.textSecondary,
    textAlign: 'center',
    marginTop: 8,
  },
  statusRow: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    gap: 12,
  },
  statusText: {
    flex: 1,
  },
  statusLabel: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
    marginBottom: 4,
  },
  statusValue: {
    fontSize: 12,
    color: COLORS.textSecondary,
  },
  distanceText: {
    fontSize: 12,
    color: COLORS.primary,
    marginTop: 4,
    fontWeight: '600',
  },
  cardTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 12,
  },
  photoContainer: {
    alignItems: 'center',
    gap: 12,
  },
  photo: {
    width: '100%',
    height: 300,
    borderRadius: 8,
  },
  retakeButton: {
    width: '100%',
  },
  attendanceInfo: {
    gap: 16,
  },
  attendanceRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  attendanceDetails: {
    flex: 1,
  },
  attendanceLabel: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  attendanceTime: {
    fontSize: 24,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  lateLabel: {
    fontSize: 12,
    color: COLORS.warning,
    fontWeight: '600',
  },
  actions: {
    gap: 12,
    marginTop: 8,
  },
  actionButton: {
    width: '100%',
  },
  cameraContainer: {
    flex: 1,
  },
  camera: {
    flex: 1,
  },
  cameraOverlay: {
    flex: 1,
    backgroundColor: 'transparent',
  },
  cameraCloseButton: {
    position: 'absolute',
    top: 48,
    right: 24,
    zIndex: 1,
  },
  cameraButtonContainer: {
    position: 'absolute',
    bottom: 48,
    left: 0,
    right: 0,
    alignItems: 'center',
  },
  captureButton: {
    width: 70,
    height: 70,
    borderRadius: 35,
    backgroundColor: COLORS.white,
    justifyContent: 'center',
    alignItems: 'center',
  },
  captureButtonInner: {
    width: 60,
    height: 60,
    borderRadius: 30,
    backgroundColor: COLORS.primary,
  },
});

export default AttendanceScreen;

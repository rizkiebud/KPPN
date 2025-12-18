import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  RefreshControl,
  TouchableOpacity,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../../context/AuthContext';
import { attendanceAPI, reportAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import { formatDate, formatTime, getGreeting } from '../../utils/helpers';

const DashboardScreen = ({ navigation }) => {
  const { user } = useAuth();
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [todayAttendance, setTodayAttendance] = useState(null);
  const [statistics, setStatistics] = useState(null);

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    try {
      const [attendanceRes, statsRes] = await Promise.all([
        attendanceAPI.getToday(),
        attendanceAPI.getStatistics({ month: new Date().getMonth() + 1 }),
      ]);

      if (attendanceRes.success) {
        setTodayAttendance(attendanceRes.data);
      }

      if (statsRes.success) {
        setStatistics(statsRes.data);
      }
    } catch (error) {
      console.error('Error loading dashboard data:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  const onRefresh = () => {
    setRefreshing(true);
    loadData();
  };

  if (loading) {
    return <Loading message="Memuat dashboard..." />;
  }

  const StatCard = ({ icon, label, value, color, onPress }) => (
    <Card variant="elevated" padding={16} style={styles.statCard} onPress={onPress}>
      <View style={[styles.statIcon, { backgroundColor: color + '20' }]}>
        <Ionicons name={icon} size={24} color={color} />
      </View>
      <Text style={styles.statValue}>{value}</Text>
      <Text style={styles.statLabel}>{label}</Text>
    </Card>
  );

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={
        <RefreshControl refreshing={refreshing} onRefresh={onRefresh} />
      }
    >
      {/* Header */}
      <View style={styles.header}>
        <View>
          <Text style={styles.greeting}>{getGreeting()},</Text>
          <Text style={styles.userName}>{user?.name}</Text>
        </View>
        <TouchableOpacity style={styles.profileButton}>
          <Ionicons name="person-circle" size={40} color={COLORS.primary} />
        </TouchableOpacity>
      </View>

      {/* Today's Attendance */}
      <Card variant="elevated" padding={20} style={styles.attendanceCard}>
        <Text style={styles.cardTitle}>Absensi Hari Ini</Text>
        <Text style={styles.date}>{formatDate(new Date(), 'dddd, DD MMMM YYYY')}</Text>

        <View style={styles.attendanceInfo}>
          {todayAttendance ? (
            <>
              <View style={styles.attendanceItem}>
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
                <View style={styles.attendanceItem}>
                  <Ionicons name="exit-outline" size={24} color={COLORS.error} />
                  <View style={styles.attendanceDetails}>
                    <Text style={styles.attendanceLabel}>Check Out</Text>
                    <Text style={styles.attendanceTime}>
                      {formatTime(todayAttendance.check_out)}
                    </Text>
                  </View>
                </View>
              ) : (
                <View style={styles.notCheckedOut}>
                  <Text style={styles.notCheckedOutText}>Belum Check Out</Text>
                </View>
              )}
            </>
          ) : (
            <View style={styles.noAttendance}>
              <Ionicons name="alert-circle-outline" size={48} color={COLORS.gray400} />
              <Text style={styles.noAttendanceText}>Belum melakukan absensi hari ini</Text>
            </View>
          )}
        </View>
      </Card>

      {/* Statistics */}
      <Text style={styles.sectionTitle}>Statistik Bulan Ini</Text>
      <View style={styles.statsGrid}>
        <StatCard
          icon="checkmark-circle"
          label="Hadir"
          value={statistics?.present || 0}
          color={COLORS.success}
        />
        <StatCard
          icon="time"
          label="Terlambat"
          value={statistics?.late || 0}
          color={COLORS.warning}
        />
        <StatCard
          icon="close-circle"
          label="Tidak Hadir"
          value={statistics?.absent || 0}
          color={COLORS.error}
        />
        <StatCard
          icon="calendar"
          label="Cuti"
          value={statistics?.leave || 0}
          color={COLORS.info}
        />
      </View>

      {/* Quick Actions */}
      <Text style={styles.sectionTitle}>Menu Cepat</Text>
      <View style={styles.quickActions}>
        <TouchableOpacity
          style={styles.actionButton}
          onPress={() => navigation.navigate('AttendanceTab')}
        >
          <View style={[styles.actionIcon, { backgroundColor: COLORS.primary + '20' }]}>
            <Ionicons name="finger-print" size={28} color={COLORS.primary} />
          </View>
          <Text style={styles.actionLabel}>Absensi</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.actionButton}
          onPress={() => navigation.navigate('AttendanceTab', { screen: 'AttendanceHistory' })}
        >
          <View style={[styles.actionIcon, { backgroundColor: COLORS.secondary + '20' }]}>
            <Ionicons name="list" size={28} color={COLORS.secondary} />
          </View>
          <Text style={styles.actionLabel}>Riwayat</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.actionButton}
          onPress={() => navigation.navigate('LeaveTab')}
        >
          <View style={[styles.actionIcon, { backgroundColor: COLORS.info + '20' }]}>
            <Ionicons name="calendar" size={28} color={COLORS.info} />
          </View>
          <Text style={styles.actionLabel}>Cuti</Text>
        </TouchableOpacity>

        <TouchableOpacity
          style={styles.actionButton}
          onPress={() => navigation.navigate('ProfileTab')}
        >
          <View style={[styles.actionIcon, { backgroundColor: COLORS.warning + '20' }]}>
            <Ionicons name="person" size={28} color={COLORS.warning} />
          </View>
          <Text style={styles.actionLabel}>Profil</Text>
        </TouchableOpacity>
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
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 24,
  },
  greeting: {
    fontSize: 16,
    color: COLORS.textSecondary,
  },
  userName: {
    fontSize: 24,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  profileButton: {
    padding: 4,
  },
  attendanceCard: {
    marginBottom: 24,
  },
  cardTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 4,
  },
  date: {
    fontSize: 14,
    color: COLORS.textSecondary,
    marginBottom: 16,
  },
  attendanceInfo: {
    gap: 16,
  },
  attendanceItem: {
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
    fontSize: 18,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  lateLabel: {
    fontSize: 12,
    color: COLORS.warning,
    fontWeight: '600',
  },
  notCheckedOut: {
    alignItems: 'center',
    paddingVertical: 12,
  },
  notCheckedOutText: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  noAttendance: {
    alignItems: 'center',
    paddingVertical: 24,
  },
  noAttendanceText: {
    fontSize: 14,
    color: COLORS.textSecondary,
    marginTop: 8,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 16,
  },
  statsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 24,
  },
  statCard: {
    flex: 1,
    minWidth: '47%',
    alignItems: 'center',
  },
  statIcon: {
    width: 48,
    height: 48,
    borderRadius: 24,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 8,
  },
  statValue: {
    fontSize: 24,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  statLabel: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  quickActions: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 24,
  },
  actionButton: {
    flex: 1,
    minWidth: '47%',
    backgroundColor: COLORS.white,
    borderRadius: 12,
    padding: 16,
    alignItems: 'center',
    borderWidth: 1,
    borderColor: COLORS.border,
  },
  actionIcon: {
    width: 56,
    height: 56,
    borderRadius: 28,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 8,
  },
  actionLabel: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
  },
});

export default DashboardScreen;

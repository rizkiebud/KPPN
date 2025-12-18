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
import { reportAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';

const AdminDashboardScreen = ({ navigation }) => {
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [dashboardData, setDashboardData] = useState(null);

  useEffect(() => {
    loadDashboard();
  }, []);

  const loadDashboard = async () => {
    try {
      const response = await reportAPI.getDashboard();
      if (response.success) {
        setDashboardData(response.data);
      }
    } catch (error) {
      console.error('Error loading dashboard:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  const onRefresh = () => {
    setRefreshing(true);
    loadDashboard();
  };

  if (loading) {
    return <Loading message="Memuat dashboard..." />;
  }

  const StatCard = ({ icon, label, value, color, onPress }) => (
    <Card variant="elevated" padding={16} style={styles.statCard} onPress={onPress}>
      <View style={[styles.statIcon, { backgroundColor: color + '20' }]}>
        <Ionicons name={icon} size={28} color={color} />
      </View>
      <Text style={styles.statValue}>{value || 0}</Text>
      <Text style={styles.statLabel}>{label}</Text>
    </Card>
  );

  const QuickAction = ({ icon, label, color, onPress }) => (
    <TouchableOpacity style={styles.quickAction} onPress={onPress}>
      <View style={[styles.actionIcon, { backgroundColor: color + '20' }]}>
        <Ionicons name={icon} size={24} color={color} />
      </View>
      <Text style={styles.actionLabel}>{label}</Text>
    </TouchableOpacity>
  );

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
    >
      {/* Header */}
      <Card variant="elevated" padding={20}>
        <Text style={styles.welcomeText}>Dashboard Admin</Text>
        <Text style={styles.subtitle}>Monitoring Karyawan & HR</Text>
      </Card>

      {/* Today's Stats */}
      <Text style={styles.sectionTitle}>Absensi Hari Ini</Text>
      <View style={styles.statsGrid}>
        <StatCard
          icon="people"
          label="Total Karyawan"
          value={dashboardData?.total_employees}
          color={COLORS.primary}
        />
        <StatCard
          icon="checkmark-circle"
          label="Hadir"
          value={dashboardData?.today_present}
          color={COLORS.success}
        />
        <StatCard
          icon="time"
          label="Terlambat"
          value={dashboardData?.today_late}
          color={COLORS.warning}
        />
        <StatCard
          icon="close-circle"
          label="Tidak Hadir"
          value={dashboardData?.today_absent}
          color={COLORS.error}
        />
      </View>

      {/* Leave Requests */}
      <Text style={styles.sectionTitle}>Pengajuan Cuti</Text>
      <View style={styles.statsGrid}>
        <StatCard
          icon="time-outline"
          label="Pending"
          value={dashboardData?.pending_leaves}
          color={COLORS.warning}
          onPress={() => navigation.navigate('LeaveApproval')}
        />
        <StatCard
          icon="calendar"
          label="Cuti Bulan Ini"
          value={dashboardData?.month_leaves}
          color={COLORS.info}
        />
      </View>

      {/* Quick Actions */}
      <Text style={styles.sectionTitle}>Menu Cepat</Text>
      <View style={styles.quickActions}>
        <QuickAction
          icon="people"
          label="Karyawan"
          color={COLORS.primary}
          onPress={() => navigation.navigate('EmployeeList')}
        />
        <QuickAction
          icon="checkmark-done"
          label="Persetujuan"
          color={COLORS.success}
          onPress={() => navigation.navigate('LeaveApproval')}
        />
        <QuickAction
          icon="bar-chart"
          label="Laporan"
          color={COLORS.secondary}
          onPress={() => navigation.navigate('Reports')}
        />
        <QuickAction
          icon="settings"
          label="Pengaturan"
          color={COLORS.gray600}
          onPress={() => {}}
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
  welcomeText: {
    fontSize: 24,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 4,
  },
  subtitle: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginTop: 24,
    marginBottom: 12,
  },
  statsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
  },
  statCard: {
    flex: 1,
    minWidth: '47%',
    alignItems: 'center',
  },
  statIcon: {
    width: 56,
    height: 56,
    borderRadius: 28,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 8,
  },
  statValue: {
    fontSize: 28,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  statLabel: {
    fontSize: 12,
    color: COLORS.textSecondary,
    textAlign: 'center',
  },
  quickActions: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 24,
  },
  quickAction: {
    flex: 1,
    minWidth: '47%',
    backgroundColor: COLORS.white,
    borderRadius: 12,
    padding: 20,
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
    marginBottom: 12,
  },
  actionLabel: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
  },
});

export default AdminDashboardScreen;

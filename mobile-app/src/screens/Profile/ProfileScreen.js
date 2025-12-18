import React from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  Alert,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../../context/AuthContext';
import Card from '../../components/common/Card';
import Button from '../../components/common/Button';
import COLORS from '../../constants/colors';
import { getInitials } from '../../utils/helpers';

const ProfileScreen = ({ navigation }) => {
  const { user, logout } = useAuth();

  const handleLogout = () => {
    Alert.alert('Logout', 'Apakah Anda yakin ingin keluar?', [
      { text: 'Batal', style: 'cancel' },
      {
        text: 'Keluar',
        style: 'destructive',
        onPress: () => logout(),
      },
    ]);
  };

  const MenuItem = ({ icon, title, subtitle, onPress, showChevron = true }) => (
    <TouchableOpacity style={styles.menuItem} onPress={onPress}>
      <View style={styles.menuIcon}>
        <Ionicons name={icon} size={24} color={COLORS.primary} />
      </View>
      <View style={styles.menuContent}>
        <Text style={styles.menuTitle}>{title}</Text>
        {subtitle && <Text style={styles.menuSubtitle}>{subtitle}</Text>}
      </View>
      {showChevron && (
        <Ionicons name="chevron-forward" size={20} color={COLORS.gray400} />
      )}
    </TouchableOpacity>
  );

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Profile Header */}
      <Card variant="elevated" padding={24} style={styles.headerCard}>
        <View style={styles.avatar}>
          <Text style={styles.avatarText}>{getInitials(user?.name)}</Text>
        </View>
        <Text style={styles.name}>{user?.name}</Text>
        <Text style={styles.email}>{user?.email}</Text>
        {user?.employee_id && (
          <Text style={styles.employeeId}>ID: {user.employee_id}</Text>
        )}
      </Card>

      {/* Profile Info */}
      <Card variant="default" padding={0}>
        <MenuItem
          icon="person-outline"
          title="Edit Profil"
          subtitle="Ubah informasi profil Anda"
          onPress={() => navigation.navigate('EditProfile')}
        />
        <View style={styles.divider} />
        <MenuItem
          icon="lock-closed-outline"
          title="Ubah Password"
          subtitle="Ganti password akun Anda"
          onPress={() => navigation.navigate('ChangePassword')}
        />
      </Card>

      {/* Settings */}
      <Text style={styles.sectionTitle}>Pengaturan</Text>
      <Card variant="default" padding={0}>
        <MenuItem
          icon="notifications-outline"
          title="Notifikasi"
          subtitle="Atur preferensi notifikasi"
          onPress={() => {}}
        />
        <View style={styles.divider} />
        <MenuItem
          icon="language-outline"
          title="Bahasa"
          subtitle="Indonesia"
          onPress={() => {}}
        />
        <View style={styles.divider} />
        <MenuItem
          icon="help-circle-outline"
          title="Bantuan"
          subtitle="FAQ dan dukungan"
          onPress={() => {}}
        />
        <View style={styles.divider} />
        <MenuItem
          icon="information-circle-outline"
          title="Tentang Aplikasi"
          subtitle="Versi 1.0.0"
          onPress={() => {}}
        />
      </Card>

      {/* Logout */}
      <Button
        title="Keluar"
        onPress={handleLogout}
        variant="danger"
        icon={<Ionicons name="log-out-outline" size={20} color={COLORS.white} />}
        style={styles.logoutButton}
      />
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
  headerCard: {
    alignItems: 'center',
    marginBottom: 24,
  },
  avatar: {
    width: 80,
    height: 80,
    borderRadius: 40,
    backgroundColor: COLORS.primary,
    justifyContent: 'center',
    alignItems: 'center',
    marginBottom: 16,
  },
  avatarText: {
    fontSize: 32,
    fontWeight: 'bold',
    color: COLORS.white,
  },
  name: {
    fontSize: 24,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 4,
  },
  email: {
    fontSize: 14,
    color: COLORS.textSecondary,
    marginBottom: 4,
  },
  employeeId: {
    fontSize: 12,
    color: COLORS.textSecondary,
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 12,
    marginTop: 8,
  },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    padding: 16,
  },
  menuIcon: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: COLORS.primaryLight + '20',
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  menuContent: {
    flex: 1,
  },
  menuTitle: {
    fontSize: 16,
    fontWeight: '600',
    color: COLORS.textPrimary,
  },
  menuSubtitle: {
    fontSize: 12,
    color: COLORS.textSecondary,
    marginTop: 2,
  },
  divider: {
    height: 1,
    backgroundColor: COLORS.border,
    marginLeft: 68,
  },
  logoutButton: {
    marginTop: 24,
    marginBottom: 24,
  },
});

export default ProfileScreen;

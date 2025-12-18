import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  FlatList,
  RefreshControl,
  TouchableOpacity,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { leaveAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Button from '../../components/common/Button';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import { formatDate, getStatusColor } from '../../utils/helpers';
import { LEAVE_TYPES } from '../../constants/config';

const LeaveScreen = ({ navigation }) => {
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [leaves, setLeaves] = useState([]);
  const [balance, setBalance] = useState(null);

  useEffect(() => {
    loadData();
  }, []);

  const loadData = async () => {
    try {
      const [leavesRes, balanceRes] = await Promise.all([
        leaveAPI.getAll({ limit: 20 }),
        leaveAPI.getBalance(),
      ]);

      if (leavesRes.success) {
        setLeaves(leavesRes.data.data);
      }

      if (balanceRes.success) {
        setBalance(balanceRes.data);
      }
    } catch (error) {
      console.error('Error loading leaves:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  const onRefresh = () => {
    setRefreshing(true);
    loadData();
  };

  const getLeaveTypeColor = (typeId) => {
    const type = LEAVE_TYPES.find((t) => t.id === typeId);
    return type?.color || COLORS.gray500;
  };

  const getLeaveTypeLabel = (typeId) => {
    const type = LEAVE_TYPES.find((t) => t.id === typeId);
    return type?.label || typeId;
  };

  const getStatusIcon = (status) => {
    switch (status) {
      case 'pending':
        return { name: 'time', color: COLORS.warning };
      case 'approved':
        return { name: 'checkmark-circle', color: COLORS.success };
      case 'rejected':
        return { name: 'close-circle', color: COLORS.error };
      default:
        return { name: 'help-circle', color: COLORS.gray400 };
    }
  };

  const renderBalanceCard = () => (
    <Card variant="elevated" padding={20} style={styles.balanceCard}>
      <Text style={styles.balanceTitle}>Sisa Cuti Tahunan</Text>
      <Text style={styles.balanceValue}>{balance?.remaining || 0} Hari</Text>
      <View style={styles.balanceDetails}>
        <View style={styles.balanceItem}>
          <Text style={styles.balanceLabel}>Total</Text>
          <Text style={styles.balanceNumber}>{balance?.total || 12}</Text>
        </View>
        <View style={styles.balanceDivider} />
        <View style={styles.balanceItem}>
          <Text style={styles.balanceLabel}>Terpakai</Text>
          <Text style={styles.balanceNumber}>{balance?.used || 0}</Text>
        </View>
      </View>
    </Card>
  );

  const renderItem = ({ item }) => {
    const statusIcon = getStatusIcon(item.status);
    const typeColor = getLeaveTypeColor(item.type);

    return (
      <Card
        variant="default"
        padding={16}
        onPress={() => navigation.navigate('LeaveDetail', { leaveId: item.id })}
      >
        <View style={styles.itemHeader}>
          <View style={[styles.typeBadge, { backgroundColor: typeColor + '20' }]}>
            <Text style={[styles.typeText, { color: typeColor }]}>
              {getLeaveTypeLabel(item.type)}
            </Text>
          </View>
          <View style={[styles.statusBadge, { backgroundColor: statusIcon.color + '20' }]}>
            <Ionicons name={statusIcon.name} size={16} color={statusIcon.color} />
            <Text style={[styles.statusText, { color: statusIcon.color }]}>
              {item.status.toUpperCase()}
            </Text>
          </View>
        </View>

        <Text style={styles.itemReason} numberOfLines={2}>
          {item.reason}
        </Text>

        <View style={styles.itemDates}>
          <View style={styles.dateRow}>
            <Ionicons name="calendar-outline" size={16} color={COLORS.textSecondary} />
            <Text style={styles.dateText}>
              {formatDate(item.start_date)} - {formatDate(item.end_date)}
            </Text>
          </View>
          <Text style={styles.daysText}>{item.days} hari</Text>
        </View>
      </Card>
    );
  };

  if (loading) {
    return <Loading message="Memuat data cuti..." />;
  }

  return (
    <View style={styles.container}>
      <FlatList
        data={leaves}
        renderItem={renderItem}
        keyExtractor={(item) => item.id.toString()}
        contentContainerStyle={styles.list}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
        ListHeaderComponent={renderBalanceCard}
        ListEmptyComponent={
          <View style={styles.emptyContainer}>
            <Ionicons name="calendar-outline" size={64} color={COLORS.gray400} />
            <Text style={styles.emptyText}>Belum ada pengajuan cuti</Text>
          </View>
        }
      />

      {/* Floating Action Button */}
      <TouchableOpacity
        style={styles.fab}
        onPress={() => navigation.navigate('LeaveRequest')}
      >
        <Ionicons name="add" size={28} color={COLORS.white} />
      </TouchableOpacity>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: COLORS.background,
  },
  list: {
    padding: 16,
  },
  balanceCard: {
    marginBottom: 24,
  },
  balanceTitle: {
    fontSize: 14,
    color: COLORS.textSecondary,
    marginBottom: 8,
  },
  balanceValue: {
    fontSize: 36,
    fontWeight: 'bold',
    color: COLORS.primary,
    marginBottom: 16,
  },
  balanceDetails: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  balanceItem: {
    flex: 1,
    alignItems: 'center',
  },
  balanceDivider: {
    width: 1,
    height: 40,
    backgroundColor: COLORS.border,
  },
  balanceLabel: {
    fontSize: 12,
    color: COLORS.textSecondary,
    marginBottom: 4,
  },
  balanceNumber: {
    fontSize: 20,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  itemHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  typeBadge: {
    paddingVertical: 4,
    paddingHorizontal: 12,
    borderRadius: 12,
  },
  typeText: {
    fontSize: 12,
    fontWeight: '600',
  },
  statusBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    paddingVertical: 4,
    paddingHorizontal: 8,
    borderRadius: 12,
  },
  statusText: {
    fontSize: 10,
    fontWeight: '700',
  },
  itemReason: {
    fontSize: 14,
    color: COLORS.textPrimary,
    marginBottom: 12,
  },
  itemDates: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  dateRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  dateText: {
    fontSize: 12,
    color: COLORS.textSecondary,
  },
  daysText: {
    fontSize: 12,
    fontWeight: '600',
    color: COLORS.primary,
  },
  emptyContainer: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 64,
  },
  emptyText: {
    fontSize: 16,
    color: COLORS.textSecondary,
    marginTop: 16,
  },
  fab: {
    position: 'absolute',
    right: 24,
    bottom: 24,
    width: 56,
    height: 56,
    borderRadius: 28,
    backgroundColor: COLORS.primary,
    justifyContent: 'center',
    alignItems: 'center',
    elevation: 8,
    shadowColor: COLORS.black,
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.3,
    shadowRadius: 8,
  },
});

export default LeaveScreen;

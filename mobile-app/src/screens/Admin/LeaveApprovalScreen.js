import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  StyleSheet,
  FlatList,
  RefreshControl,
  Alert,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { leaveAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Button from '../../components/common/Button';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import { formatDate } from '../../utils/helpers';
import { LEAVE_TYPES } from '../../constants/config';

const LeaveApprovalScreen = () => {
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [pendingLeaves, setPendingLeaves] = useState([]);
  const [processing, setProcessing] = useState(null);

  useEffect(() => {
    loadPendingLeaves();
  }, []);

  const loadPendingLeaves = async () => {
    try {
      const response = await leaveAPI.getPending();
      if (response.success) {
        setPendingLeaves(response.data);
      }
    } catch (error) {
      console.error('Error loading pending leaves:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  const onRefresh = () => {
    setRefreshing(true);
    loadPendingLeaves();
  };

  const handleApprove = (leaveId) => {
    Alert.alert('Setujui Cuti', 'Apakah Anda yakin ingin menyetujui pengajuan cuti ini?', [
      { text: 'Batal', style: 'cancel' },
      {
        text: 'Setujui',
        onPress: async () => {
          setProcessing(leaveId);
          try {
            const response = await leaveAPI.approve(leaveId);
            if (response.success) {
              Alert.alert('Berhasil', 'Pengajuan cuti berhasil disetujui');
              loadPendingLeaves();
            }
          } catch (error) {
            Alert.alert('Error', 'Gagal menyetujui pengajuan');
          } finally {
            setProcessing(null);
          }
        },
      },
    ]);
  };

  const handleReject = (leaveId) => {
    Alert.prompt(
      'Tolak Cuti',
      'Masukkan alasan penolakan:',
      [
        { text: 'Batal', style: 'cancel' },
        {
          text: 'Tolak',
          style: 'destructive',
          onPress: async (reason) => {
            if (!reason || !reason.trim()) {
              Alert.alert('Error', 'Alasan penolakan harus diisi');
              return;
            }

            setProcessing(leaveId);
            try {
              const response = await leaveAPI.reject(leaveId, reason);
              if (response.success) {
                Alert.alert('Berhasil', 'Pengajuan cuti berhasil ditolak');
                loadPendingLeaves();
              }
            } catch (error) {
              Alert.alert('Error', 'Gagal menolak pengajuan');
            } finally {
              setProcessing(null);
            }
          },
        },
      ],
      'plain-text'
    );
  };

  const getLeaveType = (typeId) => {
    return LEAVE_TYPES.find((t) => t.id === typeId);
  };

  const renderItem = ({ item }) => {
    const leaveType = getLeaveType(item.type);
    const isProcessing = processing === item.id;

    return (
      <Card variant="default" padding={16}>
        <View style={styles.header}>
          <View style={styles.employeeInfo}>
            <Text style={styles.employeeName}>{item.employee?.name}</Text>
            <Text style={styles.employeeId}>ID: {item.employee?.employee_id}</Text>
          </View>
          <View style={[styles.typeBadge, { backgroundColor: leaveType?.color + '20' }]}>
            <Text style={[styles.typeText, { color: leaveType?.color }]}>
              {leaveType?.label}
            </Text>
          </View>
        </View>

        <View style={styles.divider} />

        <View style={styles.details}>
          <View style={styles.detailRow}>
            <Ionicons name="calendar-outline" size={16} color={COLORS.textSecondary} />
            <Text style={styles.detailText}>
              {formatDate(item.start_date)} - {formatDate(item.end_date)}
            </Text>
          </View>

          <View style={styles.detailRow}>
            <Ionicons name="time-outline" size={16} color={COLORS.textSecondary} />
            <Text style={styles.detailText}>{item.days} hari</Text>
          </View>

          <View style={styles.reasonContainer}>
            <Text style={styles.reasonLabel}>Alasan:</Text>
            <Text style={styles.reasonText}>{item.reason}</Text>
          </View>
        </View>

        <View style={styles.actions}>
          <Button
            title="Setujui"
            onPress={() => handleApprove(item.id)}
            variant="secondary"
            size="small"
            loading={isProcessing}
            disabled={isProcessing}
            style={styles.actionButton}
          />
          <Button
            title="Tolak"
            onPress={() => handleReject(item.id)}
            variant="danger"
            size="small"
            disabled={isProcessing}
            style={styles.actionButton}
          />
        </View>
      </Card>
    );
  };

  if (loading) {
    return <Loading message="Memuat pengajuan cuti..." />;
  }

  return (
    <View style={styles.container}>
      <FlatList
        data={pendingLeaves}
        renderItem={renderItem}
        keyExtractor={(item) => item.id.toString()}
        contentContainerStyle={styles.list}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
        ListEmptyComponent={
          <View style={styles.emptyContainer}>
            <Ionicons name="checkmark-done-circle-outline" size={64} color={COLORS.gray400} />
            <Text style={styles.emptyText}>Tidak ada pengajuan cuti yang perlu disetujui</Text>
          </View>
        }
      />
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
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 12,
  },
  employeeInfo: {
    flex: 1,
  },
  employeeName: {
    fontSize: 16,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 2,
  },
  employeeId: {
    fontSize: 12,
    color: COLORS.textSecondary,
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
  divider: {
    height: 1,
    backgroundColor: COLORS.border,
    marginBottom: 12,
  },
  details: {
    gap: 8,
    marginBottom: 16,
  },
  detailRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  detailText: {
    fontSize: 14,
    color: COLORS.textPrimary,
  },
  reasonContainer: {
    marginTop: 4,
  },
  reasonLabel: {
    fontSize: 12,
    fontWeight: '600',
    color: COLORS.textSecondary,
    marginBottom: 4,
  },
  reasonText: {
    fontSize: 14,
    color: COLORS.textPrimary,
    lineHeight: 20,
  },
  actions: {
    flexDirection: 'row',
    gap: 8,
  },
  actionButton: {
    flex: 1,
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
    textAlign: 'center',
  },
});

export default LeaveApprovalScreen;

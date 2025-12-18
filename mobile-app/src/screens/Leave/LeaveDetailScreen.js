import React, { useState, useEffect } from 'react';
import { View, Text, StyleSheet, ScrollView, Alert } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { leaveAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Button from '../../components/common/Button';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import { formatDate } from '../../utils/helpers';
import { LEAVE_TYPES } from '../../constants/config';

const LeaveDetailScreen = ({ route, navigation }) => {
  const { leaveId } = route.params;
  const [loading, setLoading] = useState(true);
  const [leave, setLeave] = useState(null);
  const [cancelling, setCancelling] = useState(false);

  useEffect(() => {
    loadLeaveDetail();
  }, []);

  const loadLeaveDetail = async () => {
    try {
      const response = await leaveAPI.getById(leaveId);
      if (response.success) {
        setLeave(response.data);
      }
    } catch (error) {
      console.error('Error loading leave detail:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleCancel = () => {
    Alert.alert(
      'Batalkan Pengajuan',
      'Apakah Anda yakin ingin membatalkan pengajuan cuti ini?',
      [
        { text: 'Tidak', style: 'cancel' },
        {
          text: 'Ya',
          style: 'destructive',
          onPress: async () => {
            setCancelling(true);
            try {
              const response = await leaveAPI.cancel(leaveId);
              if (response.success) {
                Alert.alert('Berhasil', 'Pengajuan cuti berhasil dibatalkan', [
                  { text: 'OK', onPress: () => navigation.goBack() },
                ]);
              }
            } catch (error) {
              Alert.alert('Error', 'Gagal membatalkan pengajuan');
            } finally {
              setCancelling(false);
            }
          },
        },
      ]
    );
  };

  if (loading) {
    return <Loading message="Memuat detail cuti..." />;
  }

  if (!leave) {
    return (
      <View style={styles.errorContainer}>
        <Text>Data tidak ditemukan</Text>
      </View>
    );
  }

  const getLeaveType = () => {
    return LEAVE_TYPES.find((t) => t.id === leave.type);
  };

  const getStatusIcon = () => {
    switch (leave.status) {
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

  const leaveType = getLeaveType();
  const statusIcon = getStatusIcon();

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      {/* Status Card */}
      <Card variant="elevated" padding={20}>
        <View style={styles.statusHeader}>
          <Ionicons name={statusIcon.name} size={48} color={statusIcon.color} />
          <Text style={[styles.statusText, { color: statusIcon.color }]}>
            {leave.status.toUpperCase()}
          </Text>
        </View>
      </Card>

      {/* Details */}
      <Card variant="default" padding={20}>
        <Text style={styles.sectionTitle}>Detail Pengajuan</Text>

        <View style={styles.detailRow}>
          <Text style={styles.detailLabel}>Jenis Cuti</Text>
          <View style={[styles.typeBadge, { backgroundColor: leaveType?.color + '20' }]}>
            <Text style={[styles.typeText, { color: leaveType?.color }]}>
              {leaveType?.label}
            </Text>
          </View>
        </View>

        <View style={styles.detailRow}>
          <Text style={styles.detailLabel}>Tanggal Mulai</Text>
          <Text style={styles.detailValue}>{formatDate(leave.start_date, 'DD MMMM YYYY')}</Text>
        </View>

        <View style={styles.detailRow}>
          <Text style={styles.detailLabel}>Tanggal Selesai</Text>
          <Text style={styles.detailValue}>{formatDate(leave.end_date, 'DD MMMM YYYY')}</Text>
        </View>

        <View style={styles.detailRow}>
          <Text style={styles.detailLabel}>Jumlah Hari</Text>
          <Text style={styles.detailValue}>{leave.days} hari</Text>
        </View>

        <View style={styles.divider} />

        <Text style={styles.detailLabel}>Alasan</Text>
        <Text style={styles.reasonText}>{leave.reason}</Text>
      </Card>

      {/* Approval Info */}
      {leave.status !== 'pending' && (
        <Card variant="default" padding={20}>
          <Text style={styles.sectionTitle}>Informasi Persetujuan</Text>

          {leave.approved_by && (
            <View style={styles.detailRow}>
              <Text style={styles.detailLabel}>Disetujui oleh</Text>
              <Text style={styles.detailValue}>{leave.approved_by.name}</Text>
            </View>
          )}

          {leave.approved_at && (
            <View style={styles.detailRow}>
              <Text style={styles.detailLabel}>Tanggal Persetujuan</Text>
              <Text style={styles.detailValue}>
                {formatDate(leave.approved_at, 'DD MMMM YYYY HH:mm')}
              </Text>
            </View>
          )}

          {leave.rejection_reason && (
            <>
              <View style={styles.divider} />
              <Text style={styles.detailLabel}>Alasan Penolakan</Text>
              <Text style={styles.reasonText}>{leave.rejection_reason}</Text>
            </>
          )}
        </Card>
      )}

      {/* Actions */}
      {leave.status === 'pending' && (
        <View style={styles.actions}>
          <Button
            title="Batalkan Pengajuan"
            onPress={handleCancel}
            variant="danger"
            loading={cancelling}
          />
        </View>
      )}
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
  statusHeader: {
    alignItems: 'center',
    gap: 12,
  },
  statusText: {
    fontSize: 20,
    fontWeight: 'bold',
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 16,
  },
  detailRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  detailLabel: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  detailValue: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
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
    marginVertical: 16,
  },
  reasonText: {
    fontSize: 14,
    color: COLORS.textPrimary,
    lineHeight: 20,
  },
  actions: {
    marginTop: 8,
  },
  errorContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
});

export default LeaveDetailScreen;

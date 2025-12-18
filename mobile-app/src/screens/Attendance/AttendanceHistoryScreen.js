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
import { attendanceAPI } from '../../services/api';
import Card from '../../components/common/Card';
import Loading from '../../components/common/Loading';
import COLORS from '../../constants/colors';
import { formatDate, formatTime } from '../../utils/helpers';

const AttendanceHistoryScreen = () => {
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [attendances, setAttendances] = useState([]);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);
  const [filter, setFilter] = useState('all'); // all, present, late, absent

  useEffect(() => {
    loadAttendances();
  }, [filter]);

  const loadAttendances = async () => {
    try {
      const response = await attendanceAPI.getHistory({
        page: 1,
        status: filter !== 'all' ? filter : undefined,
      });

      if (response.success) {
        setAttendances(response.data.data);
        setHasMore(response.data.current_page < response.data.last_page);
        setPage(1);
      }
    } catch (error) {
      console.error('Error loading attendances:', error);
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  const loadMore = async () => {
    if (!hasMore) return;

    try {
      const response = await attendanceAPI.getHistory({
        page: page + 1,
        status: filter !== 'all' ? filter : undefined,
      });

      if (response.success) {
        setAttendances([...attendances, ...response.data.data]);
        setHasMore(response.data.current_page < response.data.last_page);
        setPage(page + 1);
      }
    } catch (error) {
      console.error('Error loading more:', error);
    }
  };

  const onRefresh = () => {
    setRefreshing(true);
    loadAttendances();
  };

  const FilterButton = ({ value, label }) => (
    <TouchableOpacity
      style={[styles.filterButton, filter === value && styles.filterButtonActive]}
      onPress={() => setFilter(value)}
    >
      <Text
        style={[styles.filterButtonText, filter === value && styles.filterButtonTextActive]}
      >
        {label}
      </Text>
    </TouchableOpacity>
  );

  const renderItem = ({ item }) => {
    const getStatusIcon = () => {
      if (!item.check_in) return { name: 'close-circle', color: COLORS.error };
      if (item.is_late) return { name: 'time', color: COLORS.warning };
      return { name: 'checkmark-circle', color: COLORS.success };
    };

    const getStatusLabel = () => {
      if (!item.check_in) return 'Tidak Hadir';
      if (item.is_late) return 'Terlambat';
      return 'Hadir';
    };

    const statusIcon = getStatusIcon();

    return (
      <Card variant="default" padding={16}>
        <View style={styles.itemHeader}>
          <View>
            <Text style={styles.itemDate}>{formatDate(item.date, 'DD MMMM YYYY')}</Text>
            <Text style={styles.itemDay}>{formatDate(item.date, 'dddd')}</Text>
          </View>
          <View style={[styles.statusBadge, { backgroundColor: statusIcon.color + '20' }]}>
            <Ionicons name={statusIcon.name} size={20} color={statusIcon.color} />
            <Text style={[styles.statusText, { color: statusIcon.color }]}>
              {getStatusLabel()}
            </Text>
          </View>
        </View>

        {item.check_in && (
          <View style={styles.itemDetails}>
            <View style={styles.timeRow}>
              <Ionicons name="enter-outline" size={20} color={COLORS.textSecondary} />
              <Text style={styles.timeLabel}>Check In:</Text>
              <Text style={styles.timeValue}>{formatTime(item.check_in)}</Text>
            </View>

            {item.check_out && (
              <View style={styles.timeRow}>
                <Ionicons name="exit-outline" size={20} color={COLORS.textSecondary} />
                <Text style={styles.timeLabel}>Check Out:</Text>
                <Text style={styles.timeValue}>{formatTime(item.check_out)}</Text>
              </View>
            )}

            {item.working_hours && (
              <View style={styles.timeRow}>
                <Ionicons name="time-outline" size={20} color={COLORS.textSecondary} />
                <Text style={styles.timeLabel}>Jam Kerja:</Text>
                <Text style={styles.timeValue}>{item.working_hours.toFixed(1)} jam</Text>
              </View>
            )}
          </View>
        )}
      </Card>
    );
  };

  if (loading) {
    return <Loading message="Memuat riwayat absensi..." />;
  }

  return (
    <View style={styles.container}>
      {/* Filters */}
      <View style={styles.filters}>
        <FilterButton value="all" label="Semua" />
        <FilterButton value="present" label="Hadir" />
        <FilterButton value="late" label="Terlambat" />
        <FilterButton value="absent" label="Tidak Hadir" />
      </View>

      {/* List */}
      <FlatList
        data={attendances}
        renderItem={renderItem}
        keyExtractor={(item) => item.id.toString()}
        contentContainerStyle={styles.list}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} />}
        onEndReached={loadMore}
        onEndReachedThreshold={0.5}
        ListEmptyComponent={
          <View style={styles.emptyContainer}>
            <Ionicons name="document-outline" size={64} color={COLORS.gray400} />
            <Text style={styles.emptyText}>Belum ada riwayat absensi</Text>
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
  filters: {
    flexDirection: 'row',
    padding: 16,
    gap: 8,
    backgroundColor: COLORS.white,
    borderBottomWidth: 1,
    borderBottomColor: COLORS.border,
  },
  filterButton: {
    flex: 1,
    paddingVertical: 8,
    paddingHorizontal: 12,
    borderRadius: 8,
    borderWidth: 1,
    borderColor: COLORS.border,
    alignItems: 'center',
  },
  filterButtonActive: {
    backgroundColor: COLORS.primary,
    borderColor: COLORS.primary,
  },
  filterButtonText: {
    fontSize: 14,
    color: COLORS.textSecondary,
    fontWeight: '600',
  },
  filterButtonTextActive: {
    color: COLORS.white,
  },
  list: {
    padding: 16,
  },
  itemHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  itemDate: {
    fontSize: 16,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
  },
  itemDay: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  statusBadge: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
    paddingVertical: 4,
    paddingHorizontal: 12,
    borderRadius: 16,
  },
  statusText: {
    fontSize: 12,
    fontWeight: '600',
  },
  itemDetails: {
    gap: 8,
  },
  timeRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  timeLabel: {
    fontSize: 14,
    color: COLORS.textSecondary,
    flex: 1,
  },
  timeValue: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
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
});

export default AttendanceHistoryScreen;

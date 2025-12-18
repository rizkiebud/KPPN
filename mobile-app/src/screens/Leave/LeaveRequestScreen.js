import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
  Alert,
  Platform,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import DateTimePicker from '@react-native-community/datetimepicker';
import { leaveAPI } from '../../services/api';
import Input from '../../components/common/Input';
import Button from '../../components/common/Button';
import Card from '../../components/common/Card';
import COLORS from '../../constants/colors';
import { formatDate } from '../../utils/helpers';
import { LEAVE_TYPES } from '../../constants/config';

const LeaveRequestScreen = ({ navigation }) => {
  const [formData, setFormData] = useState({
    type: '',
    startDate: new Date(),
    endDate: new Date(),
    reason: '',
  });
  const [showStartPicker, setShowStartPicker] = useState(false);
  const [showEndPicker, setShowEndPicker] = useState(false);
  const [errors, setErrors] = useState({});
  const [submitting, setSubmitting] = useState(false);

  const calculateDays = (start, end) => {
    const diffTime = Math.abs(end - start);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    return diffDays;
  };

  const validate = () => {
    const newErrors = {};

    if (!formData.type) {
      newErrors.type = 'Pilih jenis cuti';
    }

    if (formData.endDate < formData.startDate) {
      newErrors.endDate = 'Tanggal selesai harus setelah tanggal mulai';
    }

    if (!formData.reason.trim()) {
      newErrors.reason = 'Alasan tidak boleh kosong';
    } else if (formData.reason.trim().length < 10) {
      newErrors.reason = 'Alasan minimal 10 karakter';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async () => {
    if (!validate()) return;

    setSubmitting(true);
    try {
      const data = {
        type: formData.type,
        start_date: formatDate(formData.startDate, 'YYYY-MM-DD'),
        end_date: formatDate(formData.endDate, 'YYYY-MM-DD'),
        days: calculateDays(formData.startDate, formData.endDate),
        reason: formData.reason,
      };

      const response = await leaveAPI.create(data);

      if (response.success) {
        Alert.alert('Berhasil', 'Pengajuan cuti berhasil dibuat', [
          {
            text: 'OK',
            onPress: () => navigation.goBack(),
          },
        ]);
      } else {
        Alert.alert('Gagal', response.message);
      }
    } catch (error) {
      console.error('Error submitting leave:', error);
      Alert.alert('Error', 'Terjadi kesalahan saat mengajukan cuti');
    } finally {
      setSubmitting(false);
    }
  };

  const TypeSelector = () => (
    <View style={styles.typeSelector}>
      <Text style={styles.label}>Jenis Cuti</Text>
      <View style={styles.typeGrid}>
        {LEAVE_TYPES.map((type) => (
          <TouchableOpacity
            key={type.id}
            style={[
              styles.typeButton,
              formData.type === type.id && styles.typeButtonActive,
              { borderColor: type.color },
            ]}
            onPress={() => {
              setFormData({ ...formData, type: type.id });
              setErrors({ ...errors, type: '' });
            }}
          >
            <Text
              style={[
                styles.typeButtonText,
                formData.type === type.id && { color: type.color },
              ]}
            >
              {type.label}
            </Text>
          </TouchableOpacity>
        ))}
      </View>
      {errors.type && <Text style={styles.errorText}>{errors.type}</Text>}
    </View>
  );

  const DateSelector = ({ label, value, onChange, error, minDate }) => (
    <View style={styles.dateSelector}>
      <Text style={styles.label}>{label}</Text>
      <TouchableOpacity
        style={[styles.dateButton, error && styles.dateButtonError]}
        onPress={onChange}
      >
        <Ionicons name="calendar-outline" size={20} color={COLORS.primary} />
        <Text style={styles.dateText}>{formatDate(value, 'DD MMMM YYYY')}</Text>
      </TouchableOpacity>
      {error && <Text style={styles.errorText}>{error}</Text>}
    </View>
  );

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Card variant="default" padding={20}>
        <TypeSelector />

        <DateSelector
          label="Tanggal Mulai"
          value={formData.startDate}
          onChange={() => setShowStartPicker(true)}
          error={errors.startDate}
        />

        {showStartPicker && (
          <DateTimePicker
            value={formData.startDate}
            mode="date"
            display={Platform.OS === 'ios' ? 'spinner' : 'default'}
            minimumDate={new Date()}
            onChange={(event, date) => {
              setShowStartPicker(Platform.OS === 'ios');
              if (date) {
                setFormData({ ...formData, startDate: date });
                if (formData.endDate < date) {
                  setFormData({ ...formData, startDate: date, endDate: date });
                }
              }
            }}
          />
        )}

        <DateSelector
          label="Tanggal Selesai"
          value={formData.endDate}
          onChange={() => setShowEndPicker(true)}
          error={errors.endDate}
          minDate={formData.startDate}
        />

        {showEndPicker && (
          <DateTimePicker
            value={formData.endDate}
            mode="date"
            display={Platform.OS === 'ios' ? 'spinner' : 'default'}
            minimumDate={formData.startDate}
            onChange={(event, date) => {
              setShowEndPicker(Platform.OS === 'ios');
              if (date) {
                setFormData({ ...formData, endDate: date });
                setErrors({ ...errors, endDate: '' });
              }
            }}
          />
        )}

        {/* Days Info */}
        <Card variant="outlined" padding={16} style={styles.daysInfo}>
          <Text style={styles.daysLabel}>Jumlah Hari</Text>
          <Text style={styles.daysValue}>
            {calculateDays(formData.startDate, formData.endDate)} hari
          </Text>
        </Card>

        <Input
          label="Alasan"
          placeholder="Jelaskan alasan pengajuan cuti"
          value={formData.reason}
          onChangeText={(text) => {
            setFormData({ ...formData, reason: text });
            setErrors({ ...errors, reason: '' });
          }}
          error={errors.reason}
          multiline
          numberOfLines={4}
        />
      </Card>

      <View style={styles.actions}>
        <Button
          title="Ajukan Cuti"
          onPress={handleSubmit}
          loading={submitting}
          icon={<Ionicons name="send" size={20} color={COLORS.white} />}
        />
        <Button
          title="Batal"
          onPress={() => navigation.goBack()}
          variant="outline"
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
  label: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textPrimary,
    marginBottom: 8,
  },
  typeSelector: {
    marginBottom: 20,
  },
  typeGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  typeButton: {
    flex: 1,
    minWidth: '47%',
    paddingVertical: 12,
    paddingHorizontal: 16,
    borderRadius: 8,
    borderWidth: 2,
    borderColor: COLORS.border,
    alignItems: 'center',
  },
  typeButtonActive: {
    backgroundColor: COLORS.primaryLight + '10',
  },
  typeButtonText: {
    fontSize: 14,
    fontWeight: '600',
    color: COLORS.textSecondary,
  },
  dateSelector: {
    marginBottom: 20,
  },
  dateButton: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    padding: 12,
    borderWidth: 1,
    borderColor: COLORS.border,
    borderRadius: 8,
    backgroundColor: COLORS.white,
  },
  dateButtonError: {
    borderColor: COLORS.error,
  },
  dateText: {
    flex: 1,
    fontSize: 16,
    color: COLORS.textPrimary,
  },
  daysInfo: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 20,
  },
  daysLabel: {
    fontSize: 14,
    color: COLORS.textSecondary,
  },
  daysValue: {
    fontSize: 20,
    fontWeight: 'bold',
    color: COLORS.primary,
  },
  errorText: {
    fontSize: 12,
    color: COLORS.error,
    marginTop: 4,
  },
  actions: {
    gap: 12,
    marginTop: 8,
  },
});

export default LeaveRequestScreen;

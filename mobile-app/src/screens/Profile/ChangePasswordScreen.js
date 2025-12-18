import React, { useState } from 'react';
import {
  View,
  StyleSheet,
  ScrollView,
  Alert,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../../context/AuthContext';
import Input from '../../components/common/Input';
import Button from '../../components/common/Button';
import COLORS from '../../constants/colors';

const ChangePasswordScreen = ({ navigation }) => {
  const { changePassword } = useAuth();
  const [formData, setFormData] = useState({
    currentPassword: '',
    newPassword: '',
    confirmPassword: '',
  });
  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(false);

  const validate = () => {
    const newErrors = {};

    if (!formData.currentPassword) {
      newErrors.currentPassword = 'Password lama tidak boleh kosong';
    }

    if (!formData.newPassword) {
      newErrors.newPassword = 'Password baru tidak boleh kosong';
    } else if (formData.newPassword.length < 6) {
      newErrors.newPassword = 'Password minimal 6 karakter';
    }

    if (!formData.confirmPassword) {
      newErrors.confirmPassword = 'Konfirmasi password tidak boleh kosong';
    } else if (formData.newPassword !== formData.confirmPassword) {
      newErrors.confirmPassword = 'Password tidak sama';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async () => {
    if (!validate()) return;

    setLoading(true);
    try {
      const result = await changePassword({
        current_password: formData.currentPassword,
        new_password: formData.newPassword,
        new_password_confirmation: formData.confirmPassword,
      });

      if (result.success) {
        Alert.alert('Berhasil', 'Password berhasil diubah', [
          { text: 'OK', onPress: () => navigation.goBack() },
        ]);
      } else {
        Alert.alert('Gagal', result.message);
      }
    } catch (error) {
      Alert.alert('Error', 'Terjadi kesalahan saat mengubah password');
    } finally {
      setLoading(false);
    }
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Input
        label="Password Lama"
        placeholder="Masukkan password lama"
        value={formData.currentPassword}
        onChangeText={(text) => {
          setFormData({ ...formData, currentPassword: text });
          setErrors({ ...errors, currentPassword: '' });
        }}
        error={errors.currentPassword}
        secureTextEntry
        icon={<Ionicons name="lock-closed-outline" size={20} color={COLORS.gray400} />}
      />

      <Input
        label="Password Baru"
        placeholder="Masukkan password baru"
        value={formData.newPassword}
        onChangeText={(text) => {
          setFormData({ ...formData, newPassword: text });
          setErrors({ ...errors, newPassword: '' });
        }}
        error={errors.newPassword}
        secureTextEntry
        icon={<Ionicons name="lock-closed-outline" size={20} color={COLORS.gray400} />}
      />

      <Input
        label="Konfirmasi Password Baru"
        placeholder="Masukkan ulang password baru"
        value={formData.confirmPassword}
        onChangeText={(text) => {
          setFormData({ ...formData, confirmPassword: text });
          setErrors({ ...errors, confirmPassword: '' });
        }}
        error={errors.confirmPassword}
        secureTextEntry
        icon={<Ionicons name="lock-closed-outline" size={20} color={COLORS.gray400} />}
      />

      <Button
        title="Ubah Password"
        onPress={handleSubmit}
        loading={loading}
        style={styles.submitButton}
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
  submitButton: {
    marginTop: 8,
  },
});

export default ChangePasswordScreen;

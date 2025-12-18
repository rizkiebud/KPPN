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

const EditProfileScreen = ({ navigation }) => {
  const { user, updateProfile } = useAuth();
  const [formData, setFormData] = useState({
    name: user?.name || '',
    email: user?.email || '',
    phone: user?.phone || '',
  });
  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(false);

  const validate = () => {
    const newErrors = {};

    if (!formData.name.trim()) {
      newErrors.name = 'Nama tidak boleh kosong';
    }

    if (!formData.email.trim()) {
      newErrors.email = 'Email tidak boleh kosong';
    } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
      newErrors.email = 'Format email tidak valid';
    }

    if (formData.phone && !/^(\+62|62|0)[0-9]{9,12}$/.test(formData.phone)) {
      newErrors.phone = 'Format nomor HP tidak valid';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async () => {
    if (!validate()) return;

    setLoading(true);
    try {
      const result = await updateProfile(formData);

      if (result.success) {
        Alert.alert('Berhasil', 'Profil berhasil diperbarui', [
          { text: 'OK', onPress: () => navigation.goBack() },
        ]);
      } else {
        Alert.alert('Gagal', result.message);
      }
    } catch (error) {
      Alert.alert('Error', 'Terjadi kesalahan saat memperbarui profil');
    } finally {
      setLoading(false);
    }
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Input
        label="Nama Lengkap"
        placeholder="Masukkan nama lengkap"
        value={formData.name}
        onChangeText={(text) => {
          setFormData({ ...formData, name: text });
          setErrors({ ...errors, name: '' });
        }}
        error={errors.name}
        icon={<Ionicons name="person-outline" size={20} color={COLORS.gray400} />}
      />

      <Input
        label="Email"
        placeholder="Masukkan email"
        value={formData.email}
        onChangeText={(text) => {
          setFormData({ ...formData, email: text });
          setErrors({ ...errors, email: '' });
        }}
        error={errors.email}
        keyboardType="email-address"
        autoCapitalize="none"
        icon={<Ionicons name="mail-outline" size={20} color={COLORS.gray400} />}
      />

      <Input
        label="Nomor HP"
        placeholder="Masukkan nomor HP"
        value={formData.phone}
        onChangeText={(text) => {
          setFormData({ ...formData, phone: text });
          setErrors({ ...errors, phone: '' });
        }}
        error={errors.phone}
        keyboardType="phone-pad"
        icon={<Ionicons name="call-outline" size={20} color={COLORS.gray400} />}
      />

      <Button
        title="Simpan Perubahan"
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

export default EditProfileScreen;

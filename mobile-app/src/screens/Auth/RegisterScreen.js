import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  KeyboardAvoidingView,
  Platform,
  Alert,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../../context/AuthContext';
import Button from '../../components/common/Button';
import Input from '../../components/common/Input';
import COLORS from '../../constants/colors';

const RegisterScreen = ({ navigation }) => {
  const { register } = useAuth();
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    employeeId: '',
    password: '',
    confirmPassword: '',
  });
  const [loading, setLoading] = useState(false);
  const [errors, setErrors] = useState({});

  const handleChange = (field, value) => {
    setFormData({ ...formData, [field]: value });
    setErrors({ ...errors, [field]: '' });
  };

  const validate = () => {
    const newErrors = {};

    if (!formData.name) {
      newErrors.name = 'Nama tidak boleh kosong';
    }

    if (!formData.email) {
      newErrors.email = 'Email tidak boleh kosong';
    } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
      newErrors.email = 'Format email tidak valid';
    }

    if (!formData.phone) {
      newErrors.phone = 'Nomor HP tidak boleh kosong';
    } else if (!/^(\+62|62|0)[0-9]{9,12}$/.test(formData.phone)) {
      newErrors.phone = 'Format nomor HP tidak valid';
    }

    if (!formData.employeeId) {
      newErrors.employeeId = 'ID Karyawan tidak boleh kosong';
    }

    if (!formData.password) {
      newErrors.password = 'Password tidak boleh kosong';
    } else if (formData.password.length < 6) {
      newErrors.password = 'Password minimal 6 karakter';
    }

    if (!formData.confirmPassword) {
      newErrors.confirmPassword = 'Konfirmasi password tidak boleh kosong';
    } else if (formData.password !== formData.confirmPassword) {
      newErrors.confirmPassword = 'Password tidak sama';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleRegister = async () => {
    if (!validate()) return;

    setLoading(true);
    try {
      const result = await register(formData);

      if (!result.success) {
        Alert.alert('Registrasi Gagal', result.message);
      }
    } catch (error) {
      Alert.alert('Error', 'Terjadi kesalahan. Silakan coba lagi.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <KeyboardAvoidingView
      style={styles.container}
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
    >
      <ScrollView
        contentContainerStyle={styles.scrollContent}
        keyboardShouldPersistTaps="handled"
      >
        <View style={styles.header}>
          <Text style={styles.title}>Daftar Akun Baru</Text>
          <Text style={styles.subtitle}>Lengkapi data Anda untuk mendaftar</Text>
        </View>

        <View style={styles.form}>
          <Input
            label="Nama Lengkap"
            placeholder="Masukkan nama lengkap"
            value={formData.name}
            onChangeText={(text) => handleChange('name', text)}
            error={errors.name}
            icon={<Ionicons name="person-outline" size={20} color={COLORS.gray400} />}
          />

          <Input
            label="Email"
            placeholder="Masukkan email"
            value={formData.email}
            onChangeText={(text) => handleChange('email', text)}
            error={errors.email}
            keyboardType="email-address"
            autoCapitalize="none"
            icon={<Ionicons name="mail-outline" size={20} color={COLORS.gray400} />}
          />

          <Input
            label="Nomor HP"
            placeholder="Masukkan nomor HP"
            value={formData.phone}
            onChangeText={(text) => handleChange('phone', text)}
            error={errors.phone}
            keyboardType="phone-pad"
            icon={<Ionicons name="call-outline" size={20} color={COLORS.gray400} />}
          />

          <Input
            label="ID Karyawan"
            placeholder="Masukkan ID karyawan"
            value={formData.employeeId}
            onChangeText={(text) => handleChange('employeeId', text)}
            error={errors.employeeId}
            icon={<Ionicons name="card-outline" size={20} color={COLORS.gray400} />}
          />

          <Input
            label="Password"
            placeholder="Masukkan password"
            value={formData.password}
            onChangeText={(text) => handleChange('password', text)}
            error={errors.password}
            secureTextEntry
            icon={<Ionicons name="lock-closed-outline" size={20} color={COLORS.gray400} />}
          />

          <Input
            label="Konfirmasi Password"
            placeholder="Masukkan ulang password"
            value={formData.confirmPassword}
            onChangeText={(text) => handleChange('confirmPassword', text)}
            error={errors.confirmPassword}
            secureTextEntry
            icon={<Ionicons name="lock-closed-outline" size={20} color={COLORS.gray400} />}
          />

          <Button
            title="Daftar"
            onPress={handleRegister}
            loading={loading}
            style={styles.registerButton}
          />
        </View>

        <View style={styles.footer}>
          <Text style={styles.footerText}>Sudah punya akun?</Text>
          <Button
            title="Masuk"
            onPress={() => navigation.navigate('Login')}
            variant="ghost"
            style={styles.loginButton}
          />
        </View>
      </ScrollView>
    </KeyboardAvoidingView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: COLORS.background,
  },
  scrollContent: {
    flexGrow: 1,
    padding: 24,
  },
  header: {
    marginTop: 48,
    marginBottom: 32,
  },
  title: {
    fontSize: 28,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 8,
  },
  subtitle: {
    fontSize: 16,
    color: COLORS.textSecondary,
  },
  form: {
    marginBottom: 24,
  },
  registerButton: {
    marginTop: 8,
  },
  footer: {
    alignItems: 'center',
    marginTop: 16,
    marginBottom: 32,
  },
  footerText: {
    fontSize: 14,
    color: COLORS.textSecondary,
    marginBottom: 8,
  },
  loginButton: {
    width: '100%',
  },
});

export default RegisterScreen;

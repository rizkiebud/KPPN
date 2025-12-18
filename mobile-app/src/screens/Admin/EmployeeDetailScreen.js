import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import COLORS from '../../constants/colors';

const EmployeeDetailScreen = ({ route }) => {
  const { employeeId } = route.params;

  return (
    <View style={styles.container}>
      <Text style={styles.text}>Employee Detail Screen - ID: {employeeId}</Text>
      <Text style={styles.subtext}>This screen will show detailed employee information</Text>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: COLORS.background,
    padding: 24,
  },
  text: {
    fontSize: 18,
    fontWeight: 'bold',
    color: COLORS.textPrimary,
    marginBottom: 8,
  },
  subtext: {
    fontSize: 14,
    color: COLORS.textSecondary,
    textAlign: 'center',
  },
});

export default EmployeeDetailScreen;

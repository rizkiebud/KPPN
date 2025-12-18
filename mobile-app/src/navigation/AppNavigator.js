import React from 'react';
import { NavigationContainer } from '@react-navigation/native';
import { createStackNavigator } from '@react-navigation/stack';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { Ionicons } from '@expo/vector-icons';
import { useAuth } from '../context/AuthContext';
import COLORS from '../constants/colors';

// Auth Screens
import LoginScreen from '../screens/Auth/LoginScreen';
import RegisterScreen from '../screens/Auth/RegisterScreen';
import ForgotPasswordScreen from '../screens/Auth/ForgotPasswordScreen';

// Main Screens
import DashboardScreen from '../screens/Dashboard/DashboardScreen';
import AttendanceScreen from '../screens/Attendance/AttendanceScreen';
import AttendanceHistoryScreen from '../screens/Attendance/AttendanceHistoryScreen';
import LeaveScreen from '../screens/Leave/LeaveScreen';
import LeaveDetailScreen from '../screens/Leave/LeaveDetailScreen';
import LeaveRequestScreen from '../screens/Leave/LeaveRequestScreen';
import ProfileScreen from '../screens/Profile/ProfileScreen';
import EditProfileScreen from '../screens/Profile/EditProfileScreen';
import ChangePasswordScreen from '../screens/Profile/ChangePasswordScreen';

// Admin/HR Screens
import AdminDashboardScreen from '../screens/Admin/AdminDashboardScreen';
import EmployeeListScreen from '../screens/Admin/EmployeeListScreen';
import EmployeeDetailScreen from '../screens/Admin/EmployeeDetailScreen';
import LeaveApprovalScreen from '../screens/Admin/LeaveApprovalScreen';
import ReportsScreen from '../screens/Admin/ReportsScreen';

// Loading
import Loading from '../components/common/Loading';

const Stack = createStackNavigator();
const Tab = createBottomTabNavigator();

// Auth Stack
const AuthStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerShown: false,
    }}
  >
    <Stack.Screen name="Login" component={LoginScreen} />
    <Stack.Screen name="Register" component={RegisterScreen} />
    <Stack.Screen name="ForgotPassword" component={ForgotPasswordScreen} />
  </Stack.Navigator>
);

// Home Stack
const HomeStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerStyle: {
        backgroundColor: COLORS.primary,
      },
      headerTintColor: COLORS.white,
      headerTitleStyle: {
        fontWeight: 'bold',
      },
    }}
  >
    <Stack.Screen
      name="Dashboard"
      component={DashboardScreen}
      options={{ title: 'Dashboard' }}
    />
  </Stack.Navigator>
);

// Attendance Stack
const AttendanceStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerStyle: {
        backgroundColor: COLORS.primary,
      },
      headerTintColor: COLORS.white,
      headerTitleStyle: {
        fontWeight: 'bold',
      },
    }}
  >
    <Stack.Screen
      name="Attendance"
      component={AttendanceScreen}
      options={{ title: 'Absensi' }}
    />
    <Stack.Screen
      name="AttendanceHistory"
      component={AttendanceHistoryScreen}
      options={{ title: 'Riwayat Absensi' }}
    />
  </Stack.Navigator>
);

// Leave Stack
const LeaveStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerStyle: {
        backgroundColor: COLORS.primary,
      },
      headerTintColor: COLORS.white,
      headerTitleStyle: {
        fontWeight: 'bold',
      },
    }}
  >
    <Stack.Screen
      name="Leave"
      component={LeaveScreen}
      options={{ title: 'Cuti' }}
    />
    <Stack.Screen
      name="LeaveDetail"
      component={LeaveDetailScreen}
      options={{ title: 'Detail Cuti' }}
    />
    <Stack.Screen
      name="LeaveRequest"
      component={LeaveRequestScreen}
      options={{ title: 'Ajukan Cuti' }}
    />
  </Stack.Navigator>
);

// Profile Stack
const ProfileStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerStyle: {
        backgroundColor: COLORS.primary,
      },
      headerTintColor: COLORS.white,
      headerTitleStyle: {
        fontWeight: 'bold',
      },
    }}
  >
    <Stack.Screen
      name="Profile"
      component={ProfileScreen}
      options={{ title: 'Profil' }}
    />
    <Stack.Screen
      name="EditProfile"
      component={EditProfileScreen}
      options={{ title: 'Edit Profil' }}
    />
    <Stack.Screen
      name="ChangePassword"
      component={ChangePasswordScreen}
      options={{ title: 'Ubah Password' }}
    />
  </Stack.Navigator>
);

// Admin Stack
const AdminStack = () => (
  <Stack.Navigator
    screenOptions={{
      headerStyle: {
        backgroundColor: COLORS.primary,
      },
      headerTintColor: COLORS.white,
      headerTitleStyle: {
        fontWeight: 'bold',
      },
    }}
  >
    <Stack.Screen
      name="AdminDashboard"
      component={AdminDashboardScreen}
      options={{ title: 'Admin Dashboard' }}
    />
    <Stack.Screen
      name="EmployeeList"
      component={EmployeeListScreen}
      options={{ title: 'Daftar Karyawan' }}
    />
    <Stack.Screen
      name="EmployeeDetail"
      component={EmployeeDetailScreen}
      options={{ title: 'Detail Karyawan' }}
    />
    <Stack.Screen
      name="LeaveApproval"
      component={LeaveApprovalScreen}
      options={{ title: 'Persetujuan Cuti' }}
    />
    <Stack.Screen
      name="Reports"
      component={ReportsScreen}
      options={{ title: 'Laporan' }}
    />
  </Stack.Navigator>
);

// Main Tab Navigator for Employee
const EmployeeTabNavigator = () => (
  <Tab.Navigator
    screenOptions={({ route }) => ({
      headerShown: false,
      tabBarIcon: ({ focused, color, size }) => {
        let iconName;

        if (route.name === 'HomeTab') {
          iconName = focused ? 'home' : 'home-outline';
        } else if (route.name === 'AttendanceTab') {
          iconName = focused ? 'finger-print' : 'finger-print-outline';
        } else if (route.name === 'LeaveTab') {
          iconName = focused ? 'calendar' : 'calendar-outline';
        } else if (route.name === 'ProfileTab') {
          iconName = focused ? 'person' : 'person-outline';
        }

        return <Ionicons name={iconName} size={size} color={color} />;
      },
      tabBarActiveTintColor: COLORS.primary,
      tabBarInactiveTintColor: COLORS.gray400,
      tabBarStyle: {
        paddingBottom: 5,
        paddingTop: 5,
        height: 60,
      },
    })}
  >
    <Tab.Screen
      name="HomeTab"
      component={HomeStack}
      options={{ title: 'Home' }}
    />
    <Tab.Screen
      name="AttendanceTab"
      component={AttendanceStack}
      options={{ title: 'Absensi' }}
    />
    <Tab.Screen
      name="LeaveTab"
      component={LeaveStack}
      options={{ title: 'Cuti' }}
    />
    <Tab.Screen
      name="ProfileTab"
      component={ProfileStack}
      options={{ title: 'Profil' }}
    />
  </Tab.Navigator>
);

// Main Tab Navigator for Admin/HR
const AdminTabNavigator = () => (
  <Tab.Navigator
    screenOptions={({ route }) => ({
      headerShown: false,
      tabBarIcon: ({ focused, color, size }) => {
        let iconName;

        if (route.name === 'AdminTab') {
          iconName = focused ? 'grid' : 'grid-outline';
        } else if (route.name === 'EmployeesTab') {
          iconName = focused ? 'people' : 'people-outline';
        } else if (route.name === 'ApprovalsTab') {
          iconName = focused ? 'checkmark-circle' : 'checkmark-circle-outline';
        } else if (route.name === 'ProfileTab') {
          iconName = focused ? 'person' : 'person-outline';
        }

        return <Ionicons name={iconName} size={size} color={color} />;
      },
      tabBarActiveTintColor: COLORS.primary,
      tabBarInactiveTintColor: COLORS.gray400,
      tabBarStyle: {
        paddingBottom: 5,
        paddingTop: 5,
        height: 60,
      },
    })}
  >
    <Tab.Screen
      name="AdminTab"
      component={AdminStack}
      options={{ title: 'Dashboard' }}
    />
    <Tab.Screen
      name="EmployeesTab"
      component={EmployeeListScreen}
      options={{ title: 'Karyawan' }}
    />
    <Tab.Screen
      name="ApprovalsTab"
      component={LeaveApprovalScreen}
      options={{ title: 'Persetujuan' }}
    />
    <Tab.Screen
      name="ProfileTab"
      component={ProfileStack}
      options={{ title: 'Profil' }}
    />
  </Tab.Navigator>
);

// Main App Navigator
const AppNavigator = () => {
  const { isAuthenticated, loading, user } = useAuth();

  if (loading) {
    return <Loading message="Memuat aplikasi..." />;
  }

  const isAdmin = user?.role === 'admin' || user?.role === 'hr';

  return (
    <NavigationContainer>
      {!isAuthenticated ? (
        <AuthStack />
      ) : isAdmin ? (
        <AdminTabNavigator />
      ) : (
        <EmployeeTabNavigator />
      )}
    </NavigationContainer>
  );
};

export default AppNavigator;

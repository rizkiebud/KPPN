# Attendance HR API Documentation

Dokumentasi lengkap untuk Backend API Laravel yang mendukung Aplikasi Attendance HR.

## Base URL

```
http://your-domain.com/api
```

## Authentication

API menggunakan Laravel Sanctum untuk autentikasi. Setelah login, token akan diberikan dan harus disertakan dalam header setiap request.

### Headers
```
Authorization: Bearer {your_token}
Content-Type: application/json
Accept: application/json
```

---

## Authentication Endpoints

### 1. Login
```http
POST /api/auth/login
```

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "token": "1|abcdef123456...",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "user@example.com",
      "employee_id": "EMP001",
      "role": "employee",
      "phone": "081234567890",
      "is_active": true,
      "created_at": "2024-01-01T00:00:00.000000Z"
    }
  }
}
```

### 2. Register
```http
POST /api/auth/register
```

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "user@example.com",
  "phone": "081234567890",
  "employee_id": "EMP001",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Registration successful",
  "data": {
    "token": "1|abcdef123456...",
    "user": { /* user object */ }
  }
}
```

### 3. Logout
```http
POST /api/auth/logout
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Logout successful"
}
```

### 4. Get Profile
```http
GET /api/auth/profile
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "employee_id": "EMP001",
    "role": "employee",
    "phone": "081234567890",
    "department": "IT",
    "position": "Developer",
    "is_active": true
  }
}
```

### 5. Update Profile
```http
PUT /api/auth/profile
```
**Headers:** Authorization: Bearer {token}

**Request Body:**
```json
{
  "name": "John Doe Updated",
  "email": "newemail@example.com",
  "phone": "081234567890"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Profile updated successfully",
  "data": { /* updated user object */ }
}
```

### 6. Change Password
```http
POST /api/auth/change-password
```
**Headers:** Authorization: Bearer {token}

**Request Body:**
```json
{
  "current_password": "oldpassword123",
  "new_password": "newpassword123",
  "new_password_confirmation": "newpassword123"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Password changed successfully"
}
```

---

## Attendance Endpoints

### 1. Check In
```http
POST /api/attendance/check-in
```
**Headers:** Authorization: Bearer {token}

**Request Body (multipart/form-data):**
```
latitude: -6.2088
longitude: 106.8456
photo: [binary file]
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Check in successful",
  "data": {
    "id": 1,
    "user_id": 1,
    "date": "2024-01-15",
    "check_in": "2024-01-15T08:30:00.000000Z",
    "check_in_location": "-6.2088,106.8456",
    "check_in_photo": "attendance/photos/123456.jpg",
    "is_late": false
  }
}
```

### 2. Check Out
```http
POST /api/attendance/check-out
```
**Headers:** Authorization: Bearer {token}

**Request Body:**
```json
{
  "latitude": -6.2088,
  "longitude": 106.8456
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Check out successful",
  "data": {
    "id": 1,
    "check_out": "2024-01-15T17:30:00.000000Z",
    "check_out_location": "-6.2088,106.8456",
    "working_hours": 9.0
  }
}
```

### 3. Get Today's Attendance
```http
GET /api/attendance/today
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "date": "2024-01-15",
    "check_in": "2024-01-15T08:30:00.000000Z",
    "check_out": "2024-01-15T17:30:00.000000Z",
    "is_late": false,
    "working_hours": 9.0
  }
}
```

### 4. Get Attendance History
```http
GET /api/attendance/history?page=1&status=all&month=1&year=2024
```
**Headers:** Authorization: Bearer {token}

**Query Parameters:**
- `page` (optional): Page number
- `status` (optional): Filter by status (present, late, absent)
- `month` (optional): Filter by month
- `year` (optional): Filter by year

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "date": "2024-01-15",
        "check_in": "2024-01-15T08:30:00.000000Z",
        "check_out": "2024-01-15T17:30:00.000000Z",
        "is_late": false,
        "working_hours": 9.0
      }
    ],
    "last_page": 5,
    "per_page": 20,
    "total": 100
  }
}
```

### 5. Get Statistics
```http
GET /api/attendance/statistics?month=1&year=2024
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "present": 20,
    "late": 3,
    "absent": 2,
    "leave": 1,
    "total_working_days": 26
  }
}
```

### 6. Get Monthly Attendance
```http
GET /api/attendance/monthly/{year}/{month}
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "date": "2024-01-01",
      "check_in": "08:30:00",
      "check_out": "17:30:00",
      "status": "present"
    }
    // ... more dates
  ]
}
```

---

## Leave Endpoints

### 1. Get All Leaves
```http
GET /api/leaves?page=1&status=all&type=all
```
**Headers:** Authorization: Bearer {token}

**Query Parameters:**
- `page` (optional): Page number
- `status` (optional): Filter by status (pending, approved, rejected)
- `type` (optional): Filter by leave type

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "user_id": 1,
        "type": "annual",
        "start_date": "2024-01-20",
        "end_date": "2024-01-22",
        "days": 3,
        "reason": "Family vacation",
        "status": "pending",
        "created_at": "2024-01-15T10:00:00.000000Z"
      }
    ],
    "last_page": 2,
    "per_page": 20,
    "total": 30
  }
}
```

### 2. Get Leave Detail
```http
GET /api/leaves/{id}
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "type": "annual",
    "start_date": "2024-01-20",
    "end_date": "2024-01-22",
    "days": 3,
    "reason": "Family vacation",
    "status": "approved",
    "approved_by": {
      "id": 2,
      "name": "Manager Name"
    },
    "approved_at": "2024-01-16T14:00:00.000000Z"
  }
}
```

### 3. Create Leave Request
```http
POST /api/leaves
```
**Headers:** Authorization: Bearer {token}

**Request Body:**
```json
{
  "type": "annual",
  "start_date": "2024-01-20",
  "end_date": "2024-01-22",
  "days": 3,
  "reason": "Family vacation"
}
```

**Response (201 Created):**
```json
{
  "success": true,
  "message": "Leave request created successfully",
  "data": { /* leave object */ }
}
```

### 4. Approve Leave (Admin/HR only)
```http
POST /api/leaves/{id}/approve
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Leave approved successfully",
  "data": { /* updated leave object */ }
}
```

### 5. Reject Leave (Admin/HR only)
```http
POST /api/leaves/{id}/reject
```
**Headers:** Authorization: Bearer {token}

**Request Body:**
```json
{
  "reason": "Insufficient staff coverage"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Leave rejected successfully",
  "data": { /* updated leave object */ }
}
```

### 6. Cancel Leave
```http
POST /api/leaves/{id}/cancel
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Leave cancelled successfully"
}
```

### 7. Get Leave Balance
```http
GET /api/leaves/balance
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "total": 12,
    "used": 5,
    "remaining": 7
  }
}
```

### 8. Get Pending Leaves (Admin/HR only)
```http
GET /api/leaves/pending
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "employee": {
        "id": 3,
        "name": "Employee Name",
        "employee_id": "EMP003"
      },
      "type": "annual",
      "start_date": "2024-01-20",
      "end_date": "2024-01-22",
      "days": 3,
      "reason": "Family vacation",
      "status": "pending"
    }
  ]
}
```

---

## Employee Endpoints (Admin/HR Only)

### 1. Get All Employees
```http
GET /api/employees?page=1&search=john&department=IT
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "employee_id": "EMP001",
        "department": "IT",
        "position": "Developer",
        "is_active": true
      }
    ],
    "last_page": 3,
    "per_page": 20,
    "total": 50
  }
}
```

### 2. Get Employee Detail
```http
GET /api/employees/{id}
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "employee_id": "EMP001",
    "phone": "081234567890",
    "department": "IT",
    "position": "Developer",
    "join_date": "2023-01-01",
    "is_active": true,
    "statistics": {
      "attendance_rate": 95.5,
      "total_leaves": 3
    }
  }
}
```

---

## Report Endpoints (Admin/HR Only)

### 1. Get Dashboard Data
```http
GET /api/reports/dashboard
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "total_employees": 50,
    "today_present": 45,
    "today_late": 3,
    "today_absent": 2,
    "pending_leaves": 5,
    "month_leaves": 15
  }
}
```

### 2. Get Attendance Report
```http
GET /api/reports/attendance?start_date=2024-01-01&end_date=2024-01-31&department=IT
```
**Headers:** Authorization: Bearer {token}

**Response (200 OK):**
```json
{
  "success": true,
  "data": {
    "summary": {
      "total_present": 950,
      "total_late": 45,
      "total_absent": 25,
      "attendance_rate": 95.0
    },
    "details": [
      // ... attendance details
    ]
  }
}
```

---

## Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password field is required."]
  }
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "success": false,
  "message": "You do not have permission to perform this action"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "An error occurred while processing your request"
}
```

---

## Rate Limiting

API requests are limited to 60 requests per minute per user.

---

## Testing with Postman

1. Import the API collection
2. Set environment variables:
   - `base_url`: Your API base URL
   - `token`: Your authentication token
3. Use the pre-configured requests

---

## Notes

- All timestamps are in UTC
- All dates are in `YYYY-MM-DD` format
- File uploads use multipart/form-data
- All other requests use JSON
- Responses are always in JSON format

---

## Support

For API support, contact: api-support@yourcompany.com

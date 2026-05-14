# CodingStella Login System with Database Logging

This system logs every user login to a MySQL database for tracking and audit purposes.

## Setup Instructions

### 1. Database Setup
- Install MySQL/MariaDB if not already installed
- Run the SQL script in `index2.sql` to create the database and tables:
  ```sql
  mysql -u root -p < index2.sql
  ```

### 2. Backend Setup
- Install Node.js if not already installed
- Navigate to the project directory
- Install dependencies:
  ```bash
  npm install
  ```

### 3. Configure Database Connection
- Edit `.env` file with your database credentials:
  ```
  DB_HOST=localhost
  DB_USER=root
  DB_PASSWORD=your_password
  DB_NAME=codingstella_db
  PORT=3000
  ```

### 4. Run the Server
- Start the backend server:
  ```bash
  npm start
  ```
  Or for development with auto-reload:
  ```bash
  npm run dev
  ```

## Features

### Database Tables

**users** - Stores user account information
- id: User ID
- username: Username (unique)
- password: Password (should be hashed in production)
- email: Email address
- created_at: Account creation timestamp

**login_logs** - Tracks every login attempt
- id: Log ID
- user_id: Reference to user
- username: Username that logged in
- login_time: When the login occurred
- ip_address: IP address of login
- user_agent: Browser/device information
- status: 'success' or 'failed'

## API Endpoints

### POST /api/login
Authenticates user and logs the login attempt to the database.

**Request:**
```json
{
  "username": "john_doe",
  "password": "password123"
}
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "username": "john_doe"
  }
}
```

### GET /api/login-history/:username
Retrieves last 10 login attempts for a user.

**Response:**
```json
{
  "success": true,
  "logs": [
    {
      "login_time": "2025-11-17 14:30:00",
      "ip_address": "192.168.1.1",
      "status": "success"
    }
  ]
}
```

## Security Notes

**⚠️ Important:** This is a demonstration. For production:
1. Hash passwords using bcrypt
2. Use HTTPS
3. Implement JWT tokens for session management
4. Add rate limiting to prevent brute force attacks
5. Use environment variables for sensitive data
6. Add input validation and sanitization

## Sample Users

The database includes these sample users (change passwords in production):
- username: `john_doe` | password: `hashed_password_123`
- username: `jane_smith` | password: `hashed_password_456`
- username: `admin` | password: `hashed_admin_pass`

## Files Overview

- `index2.sql` - Database schema and setup
- `server.js` - Node.js/Express backend
- `login.htm` - Updated login form with database integration
- `package.json` - Node.js dependencies
- `.env` - Database configuration
- `README.md` - This file

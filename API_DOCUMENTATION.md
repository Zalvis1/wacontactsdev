# User API Documentation

This document provides comprehensive documentation for the User Profile, Stats, and Settings API endpoints.

## Authentication

All API endpoints require authentication using Laravel Sanctum. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {your_token}
```

## API Response Format

All API responses follow a consistent format:

```json
{
  "success": true|false,
  "message": "Response message",
  "data": {
    // Response data
  }
}
```

## Endpoints

### Profile Endpoints

#### 1. Get User Profile
**GET** `/api/profile`

Retrieves the authenticated user's profile information.

**Response:**
```json
{
  "success": true,
  "message": "Profile retrieved successfully.",
  "data": {
    "profile": {
      "id": 1,
      "username": "johndoe",
      "email": "john@example.com",
      "phone": "+2348012345678",
      "fullname": "John Doe",
      "gender": "male",
      "state": "Lagos",
      "profile_picture": "https://example.com/avatar.jpg",
      "bio": "A short bio about the user.",
      "account_type": "buyer",
      "is_verified": false,
      "is_featured": false,
      "plan_tier": "basic",
      "plan_expires_at": "2024-12-31T23:59:59Z",
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  }
}
```

#### 2. Update User Profile
**PUT** `/api/profile`

Updates the authenticated user's profile information.

**Request Body:**
```json
{
  "username": "newusername",
  "email": "newemail@example.com",
  "phone": "+2348012345678",
  "fullname": "Updated Name",
  "gender": "male",
  "state": "Lagos",
  "account_type": "seller",
  "profile_picture": "https://example.com/new-avatar.jpg"
}
```

**Validation Rules:**
- `username`: string, max 255 chars, unique (excluding current user)
- `email`: valid email, unique (excluding current user)
- `phone`: string
- `fullname`: string, max 255 chars
- `gender`: string
- `state`: string
- `account_type`: must be 'buyer' or 'seller'
- `profile_picture`: string
- `bio`: string, max 500 chars

**Response:**
```json
{
  "success": true,
  "message": "Profile updated successfully.",
  "data": {
    "profile": {
      // Updated profile data
    }
  }
}
```

#### 3. Update Password
**PUT** `/api/profile/password`

Updates the authenticated user's password.

**Request Body:**
```json
{
  "current_password": "oldpassword123",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Validation Rules:**
- `current_password`: required, must match current password
- `password`: required, confirmed, meets Laravel password requirements

**Response:**
```json
{
  "success": true,
  "message": "Password updated successfully."
}
```

**Error Response (Wrong Current Password):**
```json
{
  "message": "Current password is incorrect.",
  "errors": {
    "current_password": ["Current password is incorrect."]
  }
}
```

### Stats Endpoints

#### 1. Get User Stats
**GET** `/api/stats`

Retrieves comprehensive statistics for the authenticated user.

**Response:**
```json
{
  "success": true,
  "message": "Stats retrieved successfully.",
  "data": {
    "stats": {
      "wallet_balance": 5000.00,
      "inbound_clicks": 150,
      "outbound_clicks": 75,
      "total_promotions": 12,
      "saved_promotions": 8,
      "total_transactions": 25,
      "registered_on": "2024-01-01 00:00:00"
    }
  }
}
```

**Stats Explanation:**
- `wallet_balance`: Current balance in user's wallet
- `inbound_clicks`: Total views on user's promotions
- `outbound_clicks`: Total promotions the user has interacted with
- `total_promotions`: Number of promotions created by user
- `saved_promotions`: Number of promotions saved by user
- `total_transactions`: Total wallet transactions
- `registered_on`: User registration date

### Settings Endpoints

#### 1. Get User Settings
**GET** `/api/settings`

Retrieves the authenticated user's settings and account type.

**Response:**
```json
{
  "success": true,
  "message": "Settings retrieved successfully.",
  "data": {
    "settings": {
      "language": "en",
      "theme": "system",
      "notifications": true,
      "email_notifications": true,
      "push_notifications": true
    },
    "account_type": "buyer"
  }
}
```

#### 2. Update User Settings
**PUT** `/api/settings`

Updates the authenticated user's settings and account type.

**Request Body:**
```json
{
  "language": "en",
  "theme": "dark",
  "notifications": true,
  "email_notifications": false,
  "push_notifications": true,
  "account_type": "seller"
}
```

**Validation Rules:**
- `language`: string, max 10 chars
- `theme`: must be 'light', 'dark', or 'system'
- `notifications`: boolean
- `email_notifications`: boolean
- `push_notifications`: boolean
- `account_type`: must be 'buyer' or 'seller'

**Response:**
```json
{
  "success": true,
  "message": "Settings updated successfully.",
  "data": {
    "settings": {
      "language": "en",
      "theme": "dark",
      "notifications": true,
      "email_notifications": false,
      "push_notifications": true
    },
    "account_type": "seller"
  }
}
```

#### 3. Reset Settings to Defaults
**POST** `/api/settings/reset`

Resets all user settings to default values and sets account type to 'buyer'.

**Response:**
```json
{
  "success": true,
  "message": "Settings reset to defaults successfully.",
  "data": {
    "settings": {
      "language": "en",
      "theme": "system",
      "notifications": true,
      "email_notifications": true,
      "push_notifications": true
    },
    "account_type": "buyer"
  }
}
```

## Error Handling

### Validation Errors
When validation fails, the API returns a 422 status code with detailed error messages:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email has already been taken."
    ],
    "username": [
      "The username field is required."
    ]
  }
}
```

### Authentication Errors
When authentication fails, the API returns a 401 status code:

```json
{
  "message": "Unauthenticated."
}
```

### General Errors
For other errors, the API returns appropriate HTTP status codes with error messages:

```json
{
  "success": false,
  "message": "An error occurred while processing your request."
}
```

## Rate Limiting

All API endpoints are subject to rate limiting. If you exceed the allowed number of requests, you'll receive a 429 status code:

```json
{
  "message": "API rate limit exceeded."
}
```

## Data Types

### Account Types
- `buyer`: Standard user account for purchasing/viewing promotions
- `seller`: Premium account for creating and managing promotions

### Plan Tiers
- `basic`: Free tier with limited features
- `featured`: Paid tier with additional features
- `premium`: Highest tier with all features

### Themes
- `light`: Light color scheme
- `dark`: Dark color scheme
- `system`: Follows system preference

## Security Notes

1. All sensitive data (passwords, tokens) are never returned in API responses
2. Passwords are hashed using Laravel's secure hashing
3. All input data is validated and sanitized
4. Mass assignment protection is enabled
5. All actions are logged for security auditing

## Testing Examples

### Using cURL

**Get Profile:**
```bash
curl -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Accept: application/json" \
     http://your-app.com/api/profile
```

**Update Profile:**
```bash
curl -X PUT \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -d '{"fullname":"Updated Name"}' \
     http://your-app.com/api/profile
```

**Update Password:**
```bash
curl -X PUT \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -d '{"current_password":"oldpass","password":"newpass","password_confirmation":"newpass"}' \
     http://your-app.com/api/profile/password
```

**Get Stats:**
```bash
curl -H "Authorization: Bearer YOUR_TOKEN" \
     http://your-app.com/api/stats
```

**Update Settings:**
```bash
curl -X PUT \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Content-Type: application/json" \
     -d '{"theme":"dark","notifications":false}' \
     http://your-app.com/api/settings
```

**Reset Settings:**
```bash
curl -X POST \
     -H "Authorization: Bearer YOUR_TOKEN" \
     http://your-app.com/api/settings/reset

# Postman Testing Guide for User API Controllers

This guide provides step-by-step instructions for testing the three enhanced API controllers: UserProfileApiController, UserStatsApiController, and UserSettingsApiController.

## Prerequisites

1. **Laravel Application Running**: Ensure your Laravel app is running (typically on `http://localhost:8000`)
2. **Postman Installed**: Download and install Postman from https://www.postman.com/
3. **Test User Account**: Have a registered user account with known credentials

## Setup in Postman

### 1. Create New Collection
1. Open Postman
2. Click "New" → "Collection"
3. Name it "User API Testing"
4. Click "Create"

### 2. Set Authentication
1. Select the collection
2. Go to "Authorization" tab
3. Select "Bearer Token" from dropdown
4. In "Token" field, enter: `{{auth_token}}`

### 3. Set Environment Variables
1. Click on "Environments" (gear icon) → "Create Environment"
2. Name it "User API Testing"
3. Add these variables:
   - `base_url`: `http://localhost:8000/api`
   - `auth_token`: (leave empty, will be set by login request)

## Testing Steps

### Step 1: Authentication (Get Bearer Token)

#### 1.1 Create Login Request
1. Right-click collection → "Add Request"
2. Name: "Login - Get Token"
3. Method: POST
4. URL: `{{base_url}}/../login`
5. Headers: `Content-Type: application/json`
6. Body (raw JSON):
```json
{
  "email": "your-test-user@example.com",
  "password": "your-password"
}
```

#### 1.2 Add Test Script to Save Token
1. Go to "Tests" tab
2. Add this script:
```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    if (response.token) {
        pm.collectionVariables.set('auth_token', response.token);
        console.log('Token saved:', response.token);
    }
}
```

#### 1.3 Run Login and Verify
1. Click "Send"
2. Check response contains token
3. Verify token is saved in collection variables

---

## UserProfileApiController Testing

### 2.1 Get User Profile
**Method:** GET
**URL:** `{{base_url}}/profile`

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Profile retrieved successfully.",
  "data": {
    "profile": {
      "id": 1,
      "username": "testuser",
      "email": "test@example.com",
      "phone": "+2348012345678",
      "fullname": "Test User",
      "gender": "male",
      "state": "Lagos",
      "profile_picture": null,
      "account_type": "buyer",
      "is_verified": false,
      "is_featured": false,
      "plan_tier": "basic",
      "plan_expires_at": null,
      "created_at": "2024-01-01T00:00:00Z",
      "updated_at": "2024-01-01T00:00:00Z"
    }
  }
}
```

**Test Script:**
```javascript
pm.test("Profile retrieved successfully", function () {
    pm.response.to.have.status(200);
    const jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
    pm.expect(jsonData.data.profile).to.have.property('username');
    pm.expect(jsonData.data.profile).to.have.property('email');
});
```

### 2.2 Update User Profile
**Method:** PUT
**URL:** `{{base_url}}/profile`
**Headers:** `Content-Type: application/json`
**Body:**
```json
{
  "fullname": "Updated Test User",
  "gender": "male",
  "state": "Lagos",
  "account_type": "seller"
}
```

**Expected Response (200):**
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

**Test Script:**
```javascript
pm.test("Profile updated successfully", function () {
    pm.response.to.have.status(200);
    const jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
    pm.expect(jsonData.message).to.contain('updated successfully');
});
```

### 2.3 Update Password
**Method:** PUT
**URL:** `{{base_url}}/profile/password`
**Headers:** `Content-Type: application/json`
**Body:**
```json
{
  "current_password": "currentpassword",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Password updated successfully."
}
```

**Test Script:**
```javascript
pm.test("Password updated successfully", function () {
    pm.response.to.have.status(200);
    const jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
});
```

### 2.4 Test Profile Validation
**Method:** PUT
**URL:** `{{base_url}}/profile`
**Body:**
```json
{
  "email": "invalid-email",
  "account_type": "invalid_type"
}
```

**Expected Response (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email must be a valid email address."],
    "account_type": ["The selected account_type is invalid."]
  }
}
```

---

## UserStatsApiController Testing

### 3.1 Get User Stats
**Method:** GET
**URL:** `{{base_url}}/stats`

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Stats retrieved successfully.",
  "data": {
    "stats": {
      "wallet_balance": 0,
      "inbound_clicks": 0,
      "outbound_clicks": 0,
      "total_promotions": 0,
      "saved_promotions": 0,
      "total_transactions": 0,
      "registered_on": "2024-01-01 00:00:00"
    }
  }
}
```

**Test Script:**
```javascript
pm.test("Stats retrieved successfully", function () {
    pm.response.to.have.status(200);
    const jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
    pm.expect(jsonData.data.stats).to.have.property('wallet_balance');
    pm.expect(jsonData.data.stats).to.have.property('inbound_clicks');
    pm.expect(jsonData.data.stats).to.have.property('outbound_clicks');
    pm.expect(jsonData.data.stats).to.have.property('total_promotions');
});
```

---

## UserSettingsApiController Testing

### 4.1 Get User Settings
**Method:** GET
**URL:** `{{base_url}}/settings`

**Expected Response (200):**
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

**Test Script:**
```javascript
pm.test("Settings retrieved successfully", function () {
    pm.response.to.have.status(200);
    const jsonData = pm.response.json();
    pm.expect(jsonData.success).to.be.true;
    pm.expect(jsonData.data).to.have.property('settings');
    pm.expect(jsonData.data).to.have.property('account_type');
});
```

### 4.2 Update User Settings
**Method:** PUT
**URL:** `{{base_url}}/settings`
**Headers:** `Content-Type: application/json`
**Body:**
```json
{
  "theme": "dark",
  "notifications": false,
  "email_notifications": true,
  "account_type": "seller"
}
```

**Expected Response (200):**
```json
{
  "success": true,
  "message": "Settings updated successfully.",
  "data": {
    "settings": {
      "language": "en",
      "theme": "dark",
      "notifications": false,
      "email_notifications": true,
      "push_notifications": true
    },
    "account_type": "seller"
  }
}
```

### 4.3 Reset Settings to Defaults
**Method:** POST
**URL:** `{{base_url}}/settings/reset`

**Expected Response (200):**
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

### 4.4 Test Settings Validation
**Method:** PUT
**URL:** `{{base_url}}/settings`
**Body:**
```json
{
  "theme": "invalid_theme",
  "account_type": "invalid_type"
}
```

**Expected Response (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "theme": ["The selected theme is invalid."],
    "account_type": ["The selected account_type is invalid."]
  }
}
```

---

## Error Testing

### 5.1 Test Authentication Required
**Method:** GET
**URL:** `{{base_url}}/profile`
**Remove Authorization Header**

**Expected Response (401):**
```json
{
  "message": "Unauthenticated."
}
```

---

## Test Execution Order

1. **Login** - Get authentication token
2. **Get Profile** - Verify profile retrieval
3. **Update Profile** - Test profile updates
4. **Update Password** - Test password changes
5. **Get Stats** - Verify statistics
6. **Get Settings** - Verify settings retrieval
7. **Update Settings** - Test settings updates
8. **Reset Settings** - Test settings reset
9. **Validation Tests** - Test error handling
10. **Authentication Test** - Verify auth requirements

## Common Issues & Solutions

### Issue: 401 Unauthorized
**Solution:** Ensure Bearer token is set correctly in collection authorization

### Issue: 422 Validation Error
**Solution:** Check request body format and required fields

### Issue: 404 Not Found
**Solution:** Verify base URL and endpoint paths

### Issue: Token Not Saving
**Solution:** Check login response format and test script

## Tips for Effective Testing

1. **Run tests in order** - Authentication first, then other endpoints
2. **Check response times** - Look for performance issues
3. **Verify data consistency** - Cross-check related endpoints
4. **Test edge cases** - Empty fields, maximum lengths, special characters
5. **Monitor logs** - Check Laravel logs for server-side errors

## Expected Test Results Summary

- ✅ All endpoints return 200 for valid requests
- ✅ Authentication properly enforced (401 without token)
- ✅ Validation errors returned for invalid data (422)
- ✅ Consistent response format across all endpoints
- ✅ Profile data properly secured (no sensitive fields)
- ✅ Settings and account type properly managed
- ✅ Statistics calculations working correctly

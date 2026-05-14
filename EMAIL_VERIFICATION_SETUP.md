# Email Verification System - Setup & Usage

## What was implemented

✅ **Email verification flow** with the following features:
- User registers with a real email address
- Verification token is generated and stored in DB
- User must verify email via `/api/verify?token=...` before logging in
- After verification, user can log in normally
- Secure token generation using crypto.randomBytes(32).toString('hex')

✅ **Database schema** updated:
- `users.verified` (TINYINT, default 0) - whether email is verified
- `users.verification_token` (VARCHAR) - secure token for verification link

✅ **API endpoints**:
- `POST /api/register` - register user with email, generates token, sends verification email (if SMTP configured)
- `GET /api/verify?token=<token>` - verify email and mark user as verified
- `POST /api/login` - login now requires `verified = 1`

✅ **Server-side email support** via `nodemailer`:
- Gracefully handles missing SMTP config (logs warning, doesn't crash)
- Sends HTML-formatted verification emails
- Handles email sending errors without blocking registration

## Testing results (verified working without real SMTP)

### Test 1: User Registration
```
✓ User created with verified = 0
✓ Verification token generated (64-char hex string)
✓ Response includes message: "Please check your email to verify your account"
```

### Test 2: Email Verification
```
✓ /api/verify endpoint accepts token
✓ User marked as verified = 1
✓ Token cleared from DB (verification_token = NULL)
✓ Returns success message with user details
```

### Test 3: Login After Verification
```
✓ User can log in successfully
✓ Login logs recorded in login_logs table
```

## How to enable real email sending

### Option 1: Use Mailtrap.io (Free, Testing Service)

1. **Sign up** at https://mailtrap.io (free tier available)

2. **Get SMTP credentials**:
   - Go to Email Testing → Inbox → Settings → SMTP settings
   - Copy Host, Port, Username, Password

3. **Update `.env` file** in your project folder:
   ```
   SMTP_HOST=smtp.mailtrap.io
   SMTP_PORT=2525
   SMTP_USER=your_mailtrap_username
   SMTP_PASS=your_mailtrap_password
   SMTP_SECURE=false
   EMAIL_FROM="CodingStella <noreply@codingstella.com>"
   BASE_URL=http://localhost:3000
   ```
   > Replace the values with your actual Mailtrap credentials

4. **Restart the Node server** for changes to take effect:
   ```powershell
   taskkill /F /IM node.exe
   cd "C:\Users\ACER\OneDrive\Documents\vs.code"
   Start-Process -FilePath "node" -ArgumentList "server.js" -NoNewWindow
   ```

5. **Test registration**:
   - Register a new user with a real email address
   - Check Mailtrap inbox (not your real email) for verification link
   - Click the link or visit `/api/verify?token=...` in browser
   - Try logging in

### Option 2: Use SendGrid (Production-ready, Free tier)

1. **Sign up** at https://sendgrid.com
2. **Create API key** in Settings → API Keys
3. **Update `.env`**:
   ```
   SMTP_HOST=smtp.sendgrid.net
   SMTP_PORT=587
   SMTP_USER=apikey
   SMTP_PASS=SG.your_api_key_here
   SMTP_SECURE=false
   EMAIL_FROM="CodingStella <noreply@yourdomain.com>"
   BASE_URL=http://yourdomain.com
   ```

### Option 3: Use Gmail (Simple, for testing only)

1. **Enable 2-factor authentication** on your Google account
2. **Create app password**:
   - Go to myaccount.google.com → Security
   - Create "App password" for Mail/Windows
3. **Update `.env`**:
   ```
   SMTP_HOST=smtp.gmail.com
   SMTP_PORT=587
   SMTP_USER=your_email@gmail.com
   SMTP_PASS=your_app_password
   SMTP_SECURE=false
   EMAIL_FROM="CodingStella <your_email@gmail.com>"
   BASE_URL=http://localhost:3000
   ```

### Option 4: Use your own mail server
If you run your own mail server, configure:
```
SMTP_HOST=your.mail.server
SMTP_PORT=587 (or 465 for TLS)
SMTP_USER=your_username
SMTP_PASS=your_password
SMTP_SECURE=true (if port 465)
EMAIL_FROM="info@yourdomain.com"
BASE_URL=https://yourdomain.com
```

## Frontend Integration (Optional)

The current `login.htm` uses alerts for messages. To improve UX with email verification:

1. **Show status message** after registration:
   - Display: "Check your email for verification link"
   - Provide resend verification option

2. **Add verification page** (visit `/api/verify?token=xxx` automatically):
   - Show success/error message
   - Redirect to login after verification

Example HTML snippet to add to `login.htm`:
```html
<!-- After successful registration -->
<div id="verificationMessage" style="display:none; padding: 15px; background-color: #d4edda; color: #155724; border-radius: 5px; margin-top: 10px;">
  <strong>Verification sent!</strong><br>
  Check your email for a verification link. It will expire in 24 hours.
  <p><small>Didn't receive it? <a href="#" onclick="resendVerification()">Resend email</a></small></p>
</div>
```

## Troubleshooting

### "Warning: SMTP not configured. Email sending disabled."
- This is normal if SMTP is not configured in `.env`
- Registration still works, but no emails are sent
- Users can still manually verify by visiting the link in server logs

### Email not received
1. **Check `.env` is correct** - verify credentials match your SMTP provider
2. **Check server logs** - should say "Email transporter configured" if SMTP is set up
3. **Use Mailtrap for testing** - guaranteed delivery, easier debugging
4. **Check spam folder** - some emails end up there
5. **Check BASE_URL** - verify link in email points to correct domain

### Token expires
- Currently no expiration is enforced in code
- To add 24-hour expiry:
  - Add `token_created_at` TIMESTAMP to users table
  - Check in `/api/verify` endpoint: `if (age > 24 hours) reject`

## Database backup/recovery

To back up users with their verification status:
```sql
-- Backup users
mysqldump -u root codingstella_db users > users_backup.sql

-- View all unverified users
SELECT username, email, verification_token FROM users WHERE verified = 0;

-- Manually verify a user (for testing)
UPDATE users SET verified = 1, verification_token = NULL WHERE username = 'testuser';
```

## Security notes

✅ **Good**:
- Tokens are 64-character hex (cryptographically secure)
- Tokens are stored in DB (not sent in any other response)
- One-time use (cleared after verification)
- Only used for email verification, not authentication

⚠️ **Improvements for production**:
- Add token expiry (24 hours recommended)
- Add rate limiting on `/api/verify` to prevent token-guessing
- Log token generation/verification attempts for audit trail
- Use HTTPS in production (currently HTTP)
- Consider sending link in plain text + HTML (email client compatibility)

## File changes summary

| File | Changes |
|------|---------|
| `server.js` | Added nodemailer integration, `/api/verify` endpoint, email sending on register, verified check on login |
| `index2.sql` | Added `verified` and `verification_token` columns to users table |
| `.env` | Added SMTP_*, EMAIL_FROM, BASE_URL configuration |
| `package.json` | Added `nodemailer` dependency |

## Next steps

1. **Choose an SMTP provider** (Mailtrap for testing, SendGrid/AWS SES for production)
2. **Update `.env`** with SMTP credentials
3. **Restart server**
4. **Test registration** and check for verification email
5. **(Optional) Update frontend** to show better verification messages
6. **(Optional) Add resend verification** endpoint if users lose the email

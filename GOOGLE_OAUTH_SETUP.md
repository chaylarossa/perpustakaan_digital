# Google OAuth Setup Instructions

## How to Enable Google Login

The Google login button is now functional, but you need to configure Google OAuth credentials to make it work.

### Step 1: Create Google OAuth Credentials

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Navigate to **APIs & Services** > **Credentials**
4. Click **Create Credentials** > **OAuth client ID**
5. Select **Web application** as the application type
6. Configure the following:
   - **Authorized JavaScript origins**: `http://localhost`
   - **Authorized redirect URIs**: `http://localhost/auth/google/callback`
7. Click **Create** and copy the **Client ID** and **Client Secret**

### Step 2: Update .env File

Open your `.env` file and update these values:

```env
GOOGLE_CLIENT_ID=your_client_id_here
GOOGLE_CLIENT_SECRET=your_client_secret_here
```

The `GOOGLE_REDIRECT_URL` is already configured to `http://localhost/auth/google/callback`

### Step 3: Clear Cache

Run this command to clear the config cache:

```bash
php artisan config:clear
```

### Step 4: Test

1. Visit the login page at `http://localhost/login`
2. Click the "Continue with Google" button
3. You will be redirected to Google's login page
4. After authenticating, you'll be redirected back and logged in

## How It Works

- New users logging in with Google will automatically be created with the "member" role
- Existing users with the same email will be logged in to their existing account
- Google OAuth users get a random password assigned (they don't need it for login)

## Production Setup

For production, update:
- `APP_URL` in `.env` to your production URL
- Google OAuth redirect URI in Google Console to `https://yourdomain.com/auth/google/callback`
- Authorized JavaScript origins to `https://yourdomain.com`

## Files Modified

- `routes/web.php` - Added Google OAuth routes
- `app/Http/Controllers/Auth/GoogleController.php` - Created OAuth handler
- `config/services.php` - Added Google service configuration
- `.env` - Added Google OAuth environment variables
- `resources/views/auth/login.blade.php` - Updated button UI and functionality

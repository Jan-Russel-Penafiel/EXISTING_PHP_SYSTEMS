# Google OAuth Configuration

## Instructions
1. Create a copy of this file and name it `oauth_config.php` or add to your existing config
2. Replace the placeholder values with your actual Google OAuth credentials
3. Never commit the actual credentials to version control

## Where to get your credentials:
- Go to https://console.cloud.google.com/
- Navigate to APIs & Services > Credentials
- Create OAuth 2.0 Client ID if you haven't already
- Copy your Client ID and Client Secret

## Placeholder values:
```
Client ID: YOUR_GOOGLE_CLIENT_ID
Client Secret: YOUR_GOOGLE_CLIENT_SECRET
```

## Example PHP config (oauth_config.php):
```php
<?php
define('GOOGLE_CLIENT_ID', 'your-actual-client-id.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', 'your-actual-client-secret');
?>
```

## Important Security Notes:
- NEVER commit actual credentials to GitHub
- Add your config files to .gitignore
- Revoke and regenerate credentials if accidentally exposed
- Use environment variables in production

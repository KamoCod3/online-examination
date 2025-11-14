# Deployment Guide for Online Examination System

## 🚀 Deployment Options

Since this is a PHP/MySQL application, you need a hosting service that supports:
- PHP (version 7.4 or higher recommended)
- MySQL database
- Apache or Nginx web server

### Recommended Free/Paid Hosting Services:

#### 1. **Free Hosting Options:**
- **000webhost** (https://www.000webhost.com/)
  - Free PHP/MySQL hosting
  - Easy setup
  - Limited resources

- **InfinityFree** (https://www.infinityfree.net/)
  - Free unlimited hosting
  - PHP and MySQL support
  - No credit card required

- **Freehostia** (https://www.freehostia.com/)
  - Free hosting with PHP/MySQL
  - 250MB storage

#### 2. **Paid Hosting Options (Recommended for Production):**
- **Hostinger** (https://www.hostinger.com/)
  - Affordable ($2-3/month)
  - Good performance
  - Easy cPanel access

- **Bluehost** (https://www.bluehost.com/)
  - Popular and reliable
  - One-click WordPress (if needed)
  - Good support

- **A2 Hosting** (https://www.a2hosting.com/)
  - Fast performance
  - Good for PHP applications

- **DigitalOcean** (https://www.digitalocean.com/)
  - VPS hosting
  - More control
  - $5-6/month

## 📦 Steps to Deploy

### Step 1: Prepare Your Code for GitHub

1. **Create a GitHub Repository:**
   ```bash
   # Initialize git (if not already done)
   git init
   
   # Add all files
   git add .
   
   # Commit
   git commit -m "Initial commit: Online Examination System"
   
   # Add remote (replace YOUR_USERNAME and REPO_NAME)
   git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git
   
   # Push to GitHub
   git branch -M main
   git push -u origin main
   ```

2. **Important Notes:**
   - ✅ DO commit: HTML, CSS, JavaScript, PHP files, database.sql
   - ❌ DON'T commit: config.php with real credentials (use environment variables)
   - ✅ Create a `config.example.php` file for reference

### Step 2: Create config.example.php

Create a template file that others can copy:

```php
<?php
// Database configuration template
// Copy this file to config.php and update with your credentials

define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'online_examination_system');
```

### Step 3: Deploy to Hosting Service

#### For Shared Hosting (Hostinger, Bluehost, etc.):

1. **Upload Files via FTP/cPanel:**
   - Use FileZilla or cPanel File Manager
   - Upload all files to `public_html` or `www` folder
   - Keep the same folder structure

2. **Create Database:**
   - Go to cPanel → MySQL Databases
   - Create new database: `online_examination_system`
   - Create database user and assign privileges
   - Note down: host, username, password, database name

3. **Update config.php:**
   - Edit `config.php` with your hosting database credentials
   - Update `DB_HOST` (might be `localhost` or provided by host)
   - Update `DB_USER`, `DB_PASS`, `DB_NAME`

4. **Import Database:**
   - Go to phpMyAdmin in cPanel
   - Select your database
   - Import `database.sql` file

5. **Test:**
   - Visit your domain: `https://yourdomain.com/index.html`
   - Try logging in with admin credentials

#### For VPS (DigitalOcean, AWS, etc.):

1. **SSH into your server**
2. **Install LAMP/LEMP stack:**
   ```bash
   # For Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql
   ```
3. **Clone your repository:**
   ```bash
   git clone https://github.com/YOUR_USERNAME/REPO_NAME.git
   ```
4. **Set up database:**
   ```bash
   mysql -u root -p
   # Then import database.sql
   ```
5. **Configure Apache:**
   - Point document root to your project folder
   - Enable mod_rewrite if needed

## 🔒 Security Considerations for Production

### 1. Update config.php for Production:
```php
<?php
// Production settings
define('DB_HOST', 'your_production_host');
define('DB_USER', 'your_production_user');
define('DB_PASS', 'strong_password_here');
define('DB_NAME', 'online_examination_system');

// Disable error display in production
error_reporting(0);
ini_set('display_errors', 0);
```

### 2. Add .htaccess for Security:
Create `.htaccess` file in root:
```apache
# Prevent directory listing
Options -Indexes

# Protect config file
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>

# Enable HTTPS (if available)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

### 3. Environment Variables (Better Approach):
Instead of hardcoding credentials, use environment variables:

```php
// config.php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'online_examination_system');
```

## 📝 Pre-Deployment Checklist

- [ ] Test all functionality locally
- [ ] Update `config.php` with production credentials
- [ ] Create `config.example.php` template
- [ ] Add `.gitignore` file
- [ ] Remove any test/debug code
- [ ] Update API_BASE in `api-utils.js` if needed (for subdomain)
- [ ] Test database connection
- [ ] Import database schema
- [ ] Verify all file paths are correct
- [ ] Test user registration and login
- [ ] Check all API endpoints work
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set up regular database backups

## 🌐 Domain and SSL

1. **Point Domain to Hosting:**
   - Update DNS records at your domain registrar
   - Point to your hosting provider's nameservers

2. **Enable SSL (HTTPS):**
   - Most hosts offer free SSL via Let's Encrypt
   - Enable in cPanel or hosting control panel
   - Update API calls to use HTTPS

## 🔄 Continuous Deployment (Optional)

For automated deployments, consider:
- **GitHub Actions** - Auto-deploy on push
- **GitLab CI/CD** - Continuous integration
- **DeployHQ** - Simple deployment service

## 📊 Monitoring

After deployment:
- Monitor error logs
- Check database performance
- Set up uptime monitoring (UptimeRobot, Pingdom)
- Regular backups

## 🆘 Troubleshooting

**Common Issues:**

1. **Database Connection Error:**
   - Check `config.php` credentials
   - Verify database exists
   - Check user permissions

2. **API Not Working:**
   - Check file paths
   - Verify PHP is enabled
   - Check `.htaccess` rules

3. **CORS Issues:**
   - Update CORS headers in `config.php`
   - Check server configuration

4. **File Permission Issues:**
   - Set correct file permissions (644 for files, 755 for directories)

## 📚 Additional Resources

- [PHP Deployment Best Practices](https://www.php.net/manual/en/features.php)
- [MySQL Security](https://dev.mysql.com/doc/refman/8.0/en/security.html)
- [Apache Configuration](https://httpd.apache.org/docs/)

---

**Note:** Always test thoroughly in a staging environment before deploying to production!


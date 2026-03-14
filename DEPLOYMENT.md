# 🚀 MediaAV Auftragsportal - Hosting Deployment Guide

## 📋 Hosting Requirements

### Server Requirements
- **PHP**: 7.4+ (8.0+ recommended)
- **MySQL**: 5.7+ or MariaDB 10.2+
- **Web Server**: Apache (with mod_rewrite) or Nginx
- **PHP Extensions**: PDO, PDO_MySQL, JSON, Session

### Hosting Provider
- Compatible with most shared hosting providers
- Tested on Hostinger, cPanel, Plesk
- Works on VPS and dedicated servers

---

## 🔧 Installation Steps

### 1. Upload Files
Upload all files to your web root directory:
```
public_html/
├── index.php
├── api.php
├── config.php
├── .env
├── database.sql
└── README.md
```

### 2. Database Setup
1. **Login to your hosting control panel**
2. **Go to MySQL Database Wizard**
3. **Create database**: `u325342171_mediaav_orders`
4. **Create user**: `u325342171_mediaav` with password `8AW6cgVjH/j>`
5. **Assign user to database** with all privileges
6. **Import database.sql** using phpMyAdmin

### 3. Configure Environment
Edit `.env` file (already configured):
```env
DB_HOST=localhost
DB_NAME=u325342171_mediaav_orders
DB_USER=u325342171_mediaav
DB_PASS=8AW6cgVjH/j>
APP_URL=https://auftrag.mediaav.eu
```

### 4. Set File Permissions
```bash
chmod 644 .env
chmod 644 *.php
chmod 755 ./
```

### 5. Test Installation
Visit: `https://auftrag.mediaav.eu`

---

## 🔐 Security Configuration

### Production Security Checklist
- [ ] Change default admin password immediately
- [ ] Update SESSION_SECRET in .env file
- [ ] Enable HTTPS (SSL certificate)
- [ ] Set proper file permissions
- [ ] Disable PHP error display in production

### Recommended .htaccess (Apache)
```apache
# Hide .env file
<Files .env>
    Order allow,deny
    Deny from all
</Files>

# PHP Security
php_flag display_errors off
php_flag log_errors on

# HTTPS Redirect (optional)
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## 🌐 Domain Configuration

### Subdomain Setup
- **Subdomain**: `auftrag.mediaav.eu`
- **Document Root**: `public_html/auftrag/` (or main domain)
- **SSL Certificate**: Required for HTTPS

### DNS Settings
```
Type: A Record
Name: auftrag
Value: [Your server IP]
TTL: 3600
```

---

## 📱 Mobile Optimization

The application is fully mobile-optimized:
- ✅ Responsive design for all screen sizes
- ✅ Touch-friendly buttons and forms
- ✅ Fast loading on mobile networks
- ✅ Works on iOS, Android, tablets

---

## 🎯 Features Overview

### Admin Capabilities
- User management (create/edit/delete)
- Order management (create/edit/delete)
- View all employee responses
- Export responses to CSV
- Full statistics dashboard

### Employee Capabilities
- View all available orders
- Respond to orders (Yes/Maybe/No)
- Personal response statistics
- Confirmation dialogs for safety
- Mobile-optimized interface

### Security Features
- Secure password hashing (bcrypt)
- Session-based authentication
- SQL injection protection
- Input sanitization
- Role-based access control

---

## 🚀 Ready for Production

### Pre-Launch Checklist
- [ ] Database imported successfully
- [ ] All files uploaded with correct permissions
- [ ] SSL certificate installed
- [ ] Default admin password changed
- [ ] Test all functionality works
- [ ] Mobile responsiveness verified

### Default Login
- **Username**: `admin`
- **Password**: `admin123`
- **⚠️ IMPORTANT**: Change immediately after first login!

---

## 📞 Support & Troubleshooting

### Common Issues
1. **Database Connection Failed**
   - Check .env credentials
   - Verify database exists
   - Confirm user permissions

2. **404 Errors**
   - Check file permissions
   - Verify .htaccess configuration
   - Ensure mod_rewrite is enabled

3. **Login Issues**
   - Clear browser cache
   - Check case sensitivity
   - Verify password hash in database

### Performance Tips
- Enable PHP OPcache
- Use HTTPS for all requests
- Optimize database indexes
- Consider CDN for static assets

---

## 🎉 Deployment Complete!

Your MediaAV Auftragsportal is now ready for production use at:
**https://auftrag.mediaav.eu**

The application is fully functional with:
- ✅ Secure authentication
- ✅ Mobile-responsive design
- ✅ Real-time statistics
- ✅ Confirmation dialogs
- ✅ CSV export functionality

**Ready for your team to use!** 🚀

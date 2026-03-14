# XAMPP Setup Instructions

## 🚀 Quick Start for XAMPP Local Testing

### 1. Start XAMPP Services
- Open XAMPP Control Panel
- Start **Apache** service
- Start **MySQL** service

### 2. Access the Application
Open your web browser and go to:
```
http://localhost/Development%20of%20a%20web-based%20order%20distribution%20tool/
```

### 3. Default Login
- **Username**: `admin`
- **Password**: `admin123`

### 4. Test Database Connection
Visit the test page:
```
http://localhost/Development%20of%20a%20web-based%20order%20distribution%20tool/test.php
```

## ✅ Verification Checklist

### Database Status
- [x] Database `mediaav_orders` created
- [x] Tables: `users`, `orders`, `responses`
- [x] Default admin user exists

### Files Status
- [x] `index.php` - Main application
- [x] `api.php` - API endpoints  
- [x] `config.php` - Configuration
- [x] `.env` - Environment variables
- [x] `database.sql` - Database schema

### PHP Syntax
- [x] All PHP files have valid syntax
- [x] No syntax errors detected

## 🔧 Troubleshooting

### If you get "Object not found" error:
1. Make sure Apache is running in XAMPP
2. Check that files are in the correct directory:
   `/Applications/XAMPP/xamppfiles/htdocs/Development of a web-based order distribution tool/`

### If database connection fails:
1. Make sure MySQL is running in XAMPP
2. Check `.env` file has correct database credentials
3. Run the database import again if needed

### If you see PHP errors:
1. Check XAMPP PHP error logs
2. Ensure all files have correct permissions (755 for PHP files)

## 📱 Mobile Testing
The application is fully responsive and works on:
- Desktop browsers
- Mobile phones (iOS/Android)
- Tablets

## 🎯 Ready for Testing
The application is now fully configured and ready for local testing in XAMPP!

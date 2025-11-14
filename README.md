# Online Examination System

A comprehensive web-based examination system built with HTML, CSS, JavaScript, PHP, and MySQL (XAMPP).

## 📦 Repository

- **GitHub**: [View Repository](https://github.com/YOUR_USERNAME/online-examination-system)
- **Live Demo**: [View Live Site](https://yourdomain.com) *(Update after deployment)*

## Features

### Administrator Module
- Full system control
- Add/remove users
- Manage subjects
- Oversee all exams
- Monitor performance reports

### Student Module
- Online registration
- View available exams
- Take exams online
- View results instantly
- Update profile
- Reset password

### Examiner Module
- Create exam papers
- Set questions
- Schedule exams
- View student submissions
- Evaluate results
- Release final scores

## Technology Stack

- **Frontend**: HTML5, CSS3, Pure JavaScript
- **Backend**: PHP
- **Database**: MySQL (via XAMPP)
- **Server**: Apache (via XAMPP)

## Setup Instructions

### Prerequisites
1. Install [XAMPP](https://www.apachefriends.org/) (includes Apache, MySQL, and PHP)
2. Ensure XAMPP is running (Apache and MySQL services)

### Installation Steps

1. **Copy Project Files**
   - Copy the entire project folder to your XAMPP `htdocs` directory
   - Default path: `C:\xampp\htdocs\Online examination\`
   - Or create a folder named `online-examination` in `htdocs` and copy all files there

2. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click on "SQL" tab
   - Copy and paste the contents of `database.sql`
   - Click "Go" to execute
   - This will create the database `online_examination_system` with all required tables

3. **Configure Database Connection**
   - Open `config.php`
   - Verify database settings (default XAMPP settings should work):
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', ''); // Empty by default in XAMPP
     define('DB_NAME', 'online_examination_system');
     ```
   - If you changed MySQL root password, update `DB_PASS`

4. **Access the Application**
   - Open your web browser
   - Navigate to: `http://localhost/Online examination/index.html`
   - Or if you renamed the folder: `http://localhost/[your-folder-name]/index.html`

### Default Admin Account

After database setup, you can login with:
- **Email**: `admin@limkoexcels.com`
- **Password**: `admin123`
- **Role**: Admin

## Project Structure

```
Online examination/
├── api/                    # PHP API endpoints
│   ├── auth.php           # Authentication
│   ├── users.php          # User management
│   ├── exams.php          # Exam management
│   ├── questions.php      # Question management
│   ├── submissions.php    # Exam submissions
│   └── subjects.php       # Subject management
├── Images/                # Image assets
├── icons/                  # Icon files
├── admin-*.html           # Admin pages
├── student-*.html         # Student pages
├── examiner-*.html        # Examiner pages
├── exams.html             # Exam management page
├── index.html             # Home page
├── registration.html      # Registration page
├── config.php             # Database configuration
├── database.sql           # Database schema
├── api-utils.js           # API utility functions
├── script.js              # Main JavaScript file
├── style.css              # Stylesheet
└── README.md              # This file
```

## API Endpoints

All API endpoints are located in the `api/` directory:

- `api/auth.php` - User authentication (POST)
- `api/users.php` - User CRUD operations (GET, POST, DELETE)
- `api/exams.php` - Exam management (GET, POST, PUT)
- `api/questions.php` - Question management (GET, POST)
- `api/submissions.php` - Submission handling (GET, POST)
- `api/subjects.php` - Subject management (GET, POST)

## Usage Guide

### For Administrators
1. Login with admin credentials
2. Navigate to Users to manage all system users
3. Go to Subjects to view/manage subjects
4. Check Exams to see all created exams

### For Examiners
1. Register or login as Examiner
2. Go to Exam Management to create new exams
3. Use Question Bank to add questions
4. View Results to see student submissions

### For Students
1. Register or login as Student
2. View Available Exams to see exams you can take
3. Take exams (functionality can be extended)
4. Check Results to see your scores

## Troubleshooting

### Database Connection Issues
- Ensure MySQL service is running in XAMPP Control Panel
- Check `config.php` for correct database credentials
- Verify database `online_examination_system` exists in phpMyAdmin

### API Not Working
- Ensure Apache service is running
- Check browser console for JavaScript errors
- Verify file paths in `api-utils.js` (should be `api/` relative to project root)
- Check PHP error logs in XAMPP

### CORS Issues
- The API includes CORS headers in `config.php`
- If issues persist, check browser console for specific errors

## Development Notes

- All data is stored in MySQL database
- Session management uses `sessionStorage` for client-side
- Passwords are hashed using SHA-256
- The system uses RESTful API architecture

## Future Enhancements

- Real-time exam taking interface
- Timer functionality for exams
- Email notifications
- Advanced reporting and analytics
- Question randomization
- Multiple question types (essay, true/false, etc.)

## License

This project is created for educational purposes.

## 🚀 Deployment

For deployment instructions, see [DEPLOYMENT.md](DEPLOYMENT.md)

**Recommended Hosting Services:**
- **Free**: 000webhost, InfinityFree
- **Paid**: Hostinger, Bluehost, A2 Hosting, DigitalOcean

## 📤 GitHub Setup

For instructions on pushing to GitHub, see [GITHUB_SETUP.md](GITHUB_SETUP.md)

## Support

For issues or questions, please check:
1. XAMPP is running correctly
2. Database is created and accessible
3. All files are in correct locations
4. Browser console for JavaScript errors

## 📝 License

This project is created for educational purposes.

---

**Note**: 
- Make sure to keep your database credentials secure
- Never commit `config.php` with real credentials to version control
- Use `config.example.php` as a template


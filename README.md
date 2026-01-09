# BugTracker

A modern bug tracking web application for development teams. Built with PHP, MySQL, and vanilla JavaScript.

## 📋 Project Information

**Project:** BugTracker  
**Client:** GoodStufForDev (GSFD)  
**Development Period:** January 2025  
**Status:** Production Ready  

## 🎯 Features

- **User Authentication**: Secure login and registration system
- **Ticket Management**: Create, edit, update, and delete bug tickets
- **Real-time Status Updates**: Update ticket status directly from dashboard via AJAX
- **Advanced Filtering**: Filter tickets by status, category, and assignee
- **Statistics Dashboard**: Real-time ticket statistics (total, open, in progress, closed)
- **Responsive Design**: Mobile-first design that works on all devices
- **Category System**: Organize tickets by Front-end, Back-end, or Infrastructure
- **Priority Levels**: Low, Standard, and High priority classification
- **User Assignment**: Assign tickets to team members

## 🚀 Technologies Used

### Backend
- **PHP 8.x**: Server-side logic
- **MySQL/MariaDB**: Database management
- **PDO**: Database abstraction layer
- **Object-Oriented Programming**: Clean, maintainable code structure

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS Grid and Flexbox
- **JavaScript (Vanilla)**: Interactive features and AJAX
- **Space Grotesk**: Custom typography

### Tools
- **Git/GitHub**: Version control
- **AlwaysData**: Hosting platform

## 📁 Project Structure

```
BugTracker_Project/
├── config/
│   └── database.php          # Database configuration
├── models/
│   ├── User.php              # User model (OOP)
│   ├── Ticket.php            # Ticket model (OOP)
│   └── Category.php          # Category model (OOP)
├── views/
│   ├── login.php             # Login page
│   ├── register.php          # Registration page
│   ├── dashboard.php         # Main dashboard
│   ├── ticket_form.php       # Create/Edit ticket
│   └── logout.php            # Logout handler
├── controllers/
│   ├── update_status.php     # AJAX status update
│   └── delete_ticket.php     # AJAX ticket deletion
├── includes/
│   └── auth.php              # Authentication helpers
├── public/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── main.js           # JavaScript functionality
├── database/
│   └── schema.sql            # Database schema
├── .htaccess                 # Apache configuration
├── .gitignore                # Git ignore rules
└── README.md                 # This file
```

## 🔧 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or MariaDB 10.3+
- Apache with mod_rewrite enabled
- Git

### Step 1: Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/bugtracker.git
cd bugtracker
```

### Step 2: Configure Database

1. Create a MySQL database:
```sql
CREATE DATABASE bugtracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the schema:
```bash
mysql -u your_username -p bugtracker < database/schema.sql
```

3. Update database credentials in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bugtracker');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### Step 3: Configure Web Server

**Apache:**
- Ensure `.htaccess` is in the root directory
- Make sure `mod_rewrite` is enabled
- Set document root to the project directory

**PHP Settings:**
- `upload_max_filesize`: 10M
- `post_max_size`: 10M
- `memory_limit`: 128M

### Step 4: Set Permissions

```bash
chmod 755 /path/to/project
chmod 644 /path/to/project/.htaccess
```

### Step 5: Access the Application

Navigate to `http://localhost` or your domain

**Default Login Credentials:**
- Email: `admin@bugtracker.com`
- Password: `123456`

**⚠️ IMPORTANT: Change the default password immediately after first login!**

## 🎨 Brand Guidelines

- **Typography**: Space Grotesk
- **Colors**:
  - Dark: `#333333`
  - Accent: `#48e5c2`
  - Light: `#fcfaf9`

## 📊 Database Schema

### Tables

**user**
- `id_user` (INT, PRIMARY KEY)
- `email` (VARCHAR, UNIQUE)
- `password` (VARCHAR, hashed)
- `name` (VARCHAR)
- `created_at` (TIMESTAMP)

**category**
- `id_category` (INT, PRIMARY KEY)
- `title` (VARCHAR, UNIQUE)

**ticket**
- `id_ticket` (INT, PRIMARY KEY)
- `title` (VARCHAR)
- `description` (TEXT)
- `priority` (TINYINT: 0=low, 1=standard, 2=high)
- `status` (TINYINT: 0=open, 1=in progress, 2=closed)
- `created_at` (TIMESTAMP)
- `resolved_at` (TIMESTAMP, nullable)
- `id_category` (INT, FOREIGN KEY)
- `id_creator` (INT, FOREIGN KEY)
- `id_assignee` (INT, FOREIGN KEY, nullable)

## 🔒 Security Features

- Password hashing with `password_hash()` (bcrypt)
- SQL injection prevention via prepared statements
- XSS protection with `htmlspecialchars()`
- CSRF protection (session-based)
- Input validation and sanitization
- Secure session management

## 🧪 Testing

### Test Data
The database comes pre-loaded with:
- 1 test user
- 3 categories (Front-end, Back-end, Infrastructure)
- 10 sample tickets with various statuses

### Manual Testing Checklist
- [ ] User registration
- [ ] User login/logout
- [ ] Create new ticket
- [ ] Edit existing ticket
- [ ] Delete ticket
- [ ] Update ticket status
- [ ] Filter tickets
- [ ] View statistics
- [ ] Responsive design on mobile
- [ ] Responsive design on tablet

## 📱 Responsive Design

The application is fully responsive and tested on:
- Desktop (1920x1080, 1366x768)
- Tablet (768x1024, landscape and portrait)
- Mobile (375x667, 414x896)

## 🐛 Known Issues

None at this time.

## 🚧 Future Enhancements

- [ ] Email notifications
- [ ] File attachments
- [ ] Comment system on tickets
- [ ] Advanced search functionality
- [ ] Export tickets to PDF/CSV
- [ ] User roles and permissions
- [ ] Activity log
- [ ] Dark mode

## 📝 License

This project is for educational purposes as part of the CDA certification program at L'École Multimédia.

## 👤 Author

**Your Name**  
CDA 2ème année - L'École Multimédia - 2025

## 🙏 Acknowledgments

- GoodStufForDev for the project concept
- L'École Multimédia for the training program
- Space Grotesk font by Florian Karsten

## 📞 Support

For issues or questions, please open an issue on GitHub or contact the development team.

---

**Version:** 1.0.0  
**Last Updated:** January 2025

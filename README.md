# 🌍 Travel Wishlist CMS

A modern, responsive Content Management System for tracking travel destinations and planning your adventures. Built with PHP and MySQL, featuring a clean design, user authentication, destination management, and comprehensive travel planning tools.

## 🚀 Technologies Used

- **Backend**: PHP 7.4+, MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Database**: MySQL with PDO
- **Styling**: Custom CSS with Flexbox and Grid
- **Icons**: Font Awesome 6.0
- **Security**: BCrypt password hashing, PDO prepared statements
- **Responsive**: Mobile-first design approach

## 📋 Project Overview

The Travel Wishlist CMS is a comprehensive web application that allows users to create, manage, and track their travel destinations. It provides a centralized platform for travel planning, goal setting, and progress tracking with an intuitive interface that works seamlessly across all devices.

### Core Purpose
- **Travel Planning**: Organize and plan future trips
- **Progress Tracking**: Monitor travel goals and achievements
- **Memory Management**: Store travel memories and experiences
- **Goal Setting**: Define specific objectives for each destination

## ✨ Key Features

### 🔐 User Authentication
- Secure user registration and login system
- Password hashing with BCrypt algorithm
- Session management with security best practices
- User data isolation and privacy protection

### 🗺️ Destination Management
- **CRUD Operations**: Create, read, update, and delete destinations
- **Rich Information**: Name, country, description, notes, target dates
- **Status Tracking**: Planned, In Progress, Visited
- **Priority System**: 1-5 scale for organizing importance
- **Image Upload**: Support for JPG, PNG, GIF formats

### 📊 Dashboard & Analytics
- **Statistics Overview**: Total destinations, status breakdown
- **Recent Activity**: Latest additions and updates
- **Upcoming Trips**: Scheduled travel dates
- **Quick Actions**: Fast access to common tasks

### 🎯 Travel Goals System
- **Goal Types**: Budget, duration, activities, accommodation
- **Progress Tracking**: Mark goals as completed
- **Target Values**: Set specific objectives for each goal
- **Goal Management**: Add, edit, and track multiple goals per destination

### 📱 Responsive Design
- **Mobile-First**: Optimized for all screen sizes
- **Touch-Friendly**: Intuitive mobile navigation
- **Cross-Browser**: Compatible with all modern browsers
- **Accessibility**: Clean, readable interface design

## 👥 User Roles

### Regular User
- **Registration**: Create personal account
- **Authentication**: Secure login/logout
- **Data Management**: Full CRUD access to personal destinations
- **File Upload**: Upload destination images
- **Goal Setting**: Create and track travel objectives

### System Administrator
- **User Management**: Monitor user accounts
- **Database Access**: Full database administration
- **System Configuration**: Modify application settings
- **Security Monitoring**: Track system security

## 📁 Project Structure

```
travel-wishlist-cms/
├── 📁 assets/
│   ├── 📁 css/
│   │   └── 📄 style.css              # Main responsive stylesheet
│   └── 📁 js/                        # JavaScript functionality
├── 📁 config/
│   └── 📄 database.php               # Database configuration
├── 📁 includes/
│   └── 📄 functions.php              # Helper functions & utilities
├── 📁 sql/
│   └── 📄 setup.sql                  # Database schema & sample data
├── 📁 uploads/                       # User image uploads
├── 📄 index.php                      # Main entry point
├── 📄 login.php                      # User authentication
├── 📄 register.php                   # Account creation
├── 📄 logout.php                     # Session termination
├── 📄 dashboard.php                  # Main dashboard
├── 📄 destinations.php               # Destination listing
├── 📄 add_destination.php            # Create destinations
├── 📄 edit_destination.php           # Modify destinations
├── 📄 view_destination.php           # Detailed views
├── 📄 delete_destination.php         # Remove destinations
├── 📄 README.md                      # Project documentation

```

## 🛠️ Setup Instructions

### Prerequisites
- **Web Server**: Apache/Nginx with PHP support
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Extensions**: PDO MySQL, GD (for image processing)

### 1. Server Setup
```bash
# Clone or download the project
git clone https://github.com/noah-s-dev/travel-wishlist-cms.git
cd travel-wishlist-cms

# Set proper permissions
chmod 755 uploads/
chmod 644 config/database.php
```

**Important:** Ensure your web server is configured to serve the application at `http://localhost/project_name/` (or root if preferred). The application uses relative paths and will work correctly with any base URL configuration.

### 2. Database Configuration
```sql
-- Create database
CREATE DATABASE travel_wishlist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Import schema
mysql -u username -p travel_wishlist < sql/setup.sql
```

### 3. Application Configuration
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'travel_wishlist');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

### 4. Web Server Configuration
Ensure your web server can:
- Execute PHP files
- Serve static assets (CSS, JS, images)
- Handle file uploads (max 5MB)
- Process .htaccess rules (Apache)

### 5. Access Application
Navigate to your web server URL and you'll see the login page.

**Access URLs:**
- If installed in root: `http://localhost/`
- If installed in subdirectory: `http://localhost/project_name/`

**Note:** The application uses relative paths for all redirects, so it will work correctly regardless of the base URL. If you need to configure a specific base path, edit `BASE_PATH` in `config/database.php`.

## 🔑 Demo Credentials

For testing and demonstration purposes, you can use these sample credentials:

**Default Demo Account:**
- **Username**: `demo_user`
- **Password**: `password`

## 📖 Usage

### Getting Started
1. **Create Account**: Register with email and password
2. **Login**: Access your personal dashboard
3. **Add Destinations**: Start building your travel wishlist
4. **Set Goals**: Define objectives for each destination
5. **Track Progress**: Monitor your travel achievements

### Destination Management
- **Adding**: Fill out destination details and upload images
- **Organizing**: Use priority levels and status tracking
- **Planning**: Set target dates and travel goals
- **Tracking**: Monitor progress from planning to completion

### Advanced Features
- **Filtering**: View destinations by status or priority
- **Sorting**: Organize by name, country, date, or priority
- **Search**: Find specific destinations quickly
- **Export**: Generate lists for offline planning

### Mobile Usage
- **Touch Navigation**: Swipe and tap through destinations
- **Responsive Forms**: Optimized input fields for mobile
- **Image Management**: Easy photo uploads from mobile devices
- **Offline Access**: View cached destination information

## 🎯 Intended Use

### Personal Travel Planning
- **Individual Users**: Plan personal travel adventures
- **Family Planning**: Coordinate group travel activities
- **Memory Keeping**: Document travel experiences
- **Goal Achievement**: Track bucket list destinations

### Educational & Demo Purposes
- **Learning PHP**: Study modern PHP development practices
- **Database Design**: Understand relational database concepts
- **Web Development**: Learn responsive design principles
- **Security Implementation**: Study web application security

### Small Business Applications
- **Travel Agencies**: Manage client destination preferences
- **Tour Companies**: Track tour planning and execution
- **Event Planning**: Organize destination-based events
- **Corporate Travel**: Manage business travel planning

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

---

**© 2025 RiverTheme. All rights reserved.**
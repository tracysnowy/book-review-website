# Book Review Website - Academic Project

A comprehensive book discovery and review platform built with PHP and Bootstrap for our Advanced Website Development course.

## 📚 Project Overview

This is a collaborative academic project creating a modern book review website where users can:
- Browse and discover books by genre
- Read and write detailed book reviews
- Maintain personal favorites collections
- Track reading progress and goals
- Engage with a community of book lovers

## 🏗️ Current Status (Prototype Complete)

### ✅ What's Been Implemented

**Frontend Pages (Complete):**
- **Homepage** - Hero section with featured books, trending titles, genre categories
- **Browse Books** - Full catalog with genre filtering, search, and grid/list views
- **Book Details** - Individual book pages with ratings, reviews, and metadata
- **User Favorites** - Personal collection management with reading stats
- **User Account** - Profile dashboard with reading progress and settings
- **Reviews Management** - Personal review editing and organization

**Technical Features:**
- Responsive Bootstrap 5 design that works on all devices
- Complete navigation system linking all pages
- Static book collection with 12 real book covers
- Interactive elements (star ratings, filters, modals)
- Search functionality across titles and authors
- Professional UI/UX following modern web standards

**Asset Organization:**
- Organized image structure in `assets/images/books/` and `assets/images/profiles/`
- Clean, commented codebase with educational documentation
- Proper file structure following MVC-like patterns

## 🛠️ Local Development Setup

### Prerequisites
You'll need either **XAMPP** or **MAMP** installed for local PHP and MySQL development.

### XAMPP Setup (Windows/Linux)
1. Download and install [XAMPP](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel
3. Clone this repository to `C:\xampp\htdocs\book-review-website`
4. Access via: `http://localhost/book-review-website/frontend/`

### MAMP Setup (Mac)
1. Download and install [MAMP](https://www.mamp.info/)
2. Start MAMP servers (Apache & MySQL)
3. Clone this repository to `/Applications/MAMP/htdocs/book-review-website`
4. Access via: `http://localhost:8888/book-review-website/frontend/`

### Database Configuration
The project includes automatic XAMPP/MAMP detection in `config/db.php`:
- **XAMPP**: Connects to `localhost:3306` with root/no password
- **MAMP**: Connects to `localhost:8889` with root/root credentials

## 📁 Project Structure

```
book-review-website/
├── frontend/                 # Main website pages
│   ├── index.php            # Homepage with hero and trending books
│   ├── browse.php           # Book catalog with filtering
│   ├── book_detail.php      # Individual book pages
│   ├── favorites.php        # User favorites collection
│   ├── account.php          # User profile dashboard
│   ├── reviews.php          # Review management
│   ├── includes/            # Reusable components
│   │   ├── header.php       # Navigation and HTML head
│   │   └── footer.php       # Site footer and scripts
│   └── assets/              # Static assets
│       ├── css/style.css    # Custom Bootstrap styling
│       ├── js/              # JavaScript files
│       └── images/          # Book covers and user avatars
├── backend/                  # PHP backend logic
│   ├── login.php            # User authentication
│   ├── register.php         # User registration
│   └── logout.php           # Session cleanup
├── config/                   # Configuration files
│   └── db.php               # Database connection & settings
└── database/                 # Database files
    └── bookvibe.sql         # Complete database schema
```

## 👥 Team Responsibilities

**Tracy Nguyen (Backend Focus):**
- PHP authentication system
- Database design and implementation
- Server-side logic and API endpoints

**You (Frontend Focus):**
- Bootstrap responsive design
- User interface and experience
- JavaScript interactivity
- Asset organization and optimization

## 🎯 Next Steps for Development

### Phase 1: Database Integration
- [ ] Import the provided database schema (`database/bookvibe.sql`)
- [ ] Connect frontend pages to actual database queries
- [ ] Replace static arrays with dynamic PHP database calls
- [ ] Implement user authentication and session management

### Phase 2: Core Functionality
- [ ] User registration and login system
- [ ] Book review submission and editing
- [ ] Favorites system with database persistence
- [ ] User profile updates and settings
- [ ] Search functionality with database queries

### Phase 3: Advanced Features
- [ ] Book recommendation engine
- [ ] Reading progress tracking
- [ ] Community features (book clubs, discussions)
- [ ] Admin panel for content management
- [ ] API integration for external book data

### Phase 4: Polish & Deployment
- [ ] Form validation and error handling
- [ ] Performance optimization
- [ ] Security enhancements
- [ ] Mobile app considerations
- [ ] Production deployment setup

## 🔧 Development Notes

### For Tracy (Backend Development)
- The frontend is fully built and ready for database integration
- All PHP files are well-commented with explanations of the expected data structures
- Static arrays in each file show exactly what data format the frontend expects
- Authentication system is already set up in the `backend/` folder

### Current Database Needs
- Books table with: id, title, author, cover_image, genre, rating, review_count
- Users table with: id, username, email, password_hash, profile info
- Reviews table with: user_id, book_id, rating, review_text, created_at
- Favorites table with: user_id, book_id relationship

## 📱 Browser Testing

The prototype has been tested and works well on:
- Desktop browsers (Chrome, Firefox, Safari, Edge)
- Tablet devices (responsive design)
- Mobile phones (Bootstrap mobile-first approach)

## 🎓 Learning Outcomes

This project demonstrates:
- Modern PHP web development practices
- Responsive design with Bootstrap 5
- User experience design principles
- File organization and code documentation
- Team collaboration on web projects
- Database-driven application architecture

---

**Ready for database integration and backend functionality implementation!** 🚀
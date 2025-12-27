Blog Application - Laravel & React
A full-stack blog application with RESTful API built with Laravel (PHP) and modern UI built with React. Features JWT authentication, post management with 24-hour expiration, comments, tags, and automated post deletion.

-Features
  Backend (Laravel)
    JWT Authentication (Login, Register, Logout)
    Post Management (CRUD operations with 24-hour expiration)
    Comments System (Nested comments with ownership)
    Tags Management (Dynamic tags for posts)
    Automated Post Deletion (Scheduled job deletes expired posts)
    File Uploads (User profile images)
    Soft Deletes (Data retention with soft deletion)
    Redis Integration (Caching and queue management)
    API Testing (Comprehensive test coverage)

  Frontend (React)
    JWT Authentication (Secure login/logout)
    Post Feed (List of posts with expiration timer)
    Post Management (Create, edit, delete posts)
    Comments (Add, edit, delete comments)
    Tags Management (Edit tags on posts)
    Responsive UI (Material-UI based design)
    Auto-refresh (Posts expire after 24 hours)

  Prerequisites
    PHP 8.2
    Laravel
    Composer
    Node.js 14+ and npm
    MySQL 5.7+
    Redis 
    Git
    
  # Install dependencies
    composer install
  # Create environment file
    cp .env.example .env
  # Generate application key
    php artisan key:generate
  # Generate JWT secret
    php artisan jwt:secret
  # Configure database in .env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=
    DB_USERNAME=
    DB_PASSWORD=
  # For Redis (optional)
    REDIS_CLIENT=predis
    REDIS_HOST=127.0.0.1
    REDIS_PASSWORD=null
    REDIS_PORT=6379
  # Run migrations
    php artisan migrate
  # Link storage
    php artisan storage:link
  # Install predis for Redis (if using)
  composer require predis/predis

3. Frontend Setup (React)
  bash
  cd ../blog-frontend
  # Install dependencies
    npm install
  # Start development server
    npm start

4. Database Setup
  sql
  CREATE DATABASE blog_app;

Running the Application
  Start Backend Server
    bash
    cd blog-backend
    php artisan serve --port=8000
    Start Queue Worker (for scheduled tasks)
  bash
    # In a new terminal
      php artisan queue:work
      Start Scheduler (for post expiration)
      bash
    # In a new terminal (or use cron job)
      php artisan schedule:work
      Start Frontend Server
      bash
      cd blog-frontend
      npm start

  Configuration
    Environment Variables (.env)
      env
    # Backend Configuration
      APP_URL=http://localhost:8000
      FRONTEND_URL=http://localhost:3000
    # Database
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=
      DB_USERNAME=
      DB_PASSWORD=
    # JWT
      JWT_SECRET=your_jwt_secret_here
      JWT_TTL=60
      JWT_REFRESH_TTL=20160
    # Cache (use file for development)
      CACHE_DRIVER=file
      SESSION_DRIVER=file
      QUEUE_CONNECTION=sync
    # Redis (if using)
      REDIS_CLIENT=predis
      REDIS_HOST=127.0.0.1
      REDIS_PASSWORD=null
      REDIS_PORT=6379

  API Documentation
    Authentication Endpoints
    Method	Endpoint	Description
      POST	/api/auth/register	Register new user
      POST	/api/auth/login	Login user
      POST	/api/auth/logout	Logout user
      POST	/api/auth/refresh	Refresh JWT token
      GET	/api/auth/user	Get current user
  
    Post Endpoints
    Method	Endpoint	Description
      GET	/api/posts	List all posts
      POST	/api/posts	Create new post
      GET	/api/posts/{id}	Get single post
      PUT	/api/posts/{id}	Update post
      DELETE	/api/posts/{id}	Delete post
  
    Comment Endpoints
    Method	Endpoint	Description
      POST	/api/posts/{post}/comments	Add comment
      PUT	/api/posts/{post}/comments/{comment}	Update comment
      DELETE	/api/posts/{post}/comments/{comment}	Delete comment

  Running Tests
    Backend Tests
      bash
      cd blog-backend
    # Run all tests
      php artisan test
    # Run specific test suite
      php artisan test tests/Feature/AuthTest.php
      php artisan test tests/Feature/PostTest.php
    # Run with coverage
      php artisan test --coverage
  
Test Coverage Includes:
  User registration/login
  Invalid credentials handling
  Unauthorized access protection
  Post CRUD operations
  Comment management
  Ownership validation

Project Structure
blog/
├── blog-backend/              # Laravel Backend
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/   # API Controllers
│   │   │   └── Middleware/    # Custom Middleware
│   │   ├── Models/            # Eloquent Models
│   │   └── Jobs/              # Queue Jobs
│   ├── config/                # Configuration files
│   ├── database/
│   │   ├── migrations/        # Database migrations
│   │   └── factories/         # Model factories
│   ├── routes/                # API routes
│   └── tests/                 # PHPUnit tests
│
└── blog-frontend/             # React Frontend
    ├── src/
    │   ├── components/        # React components
    │   │   ├── Auth/          # Authentication components
    │   │   ├── Posts/         # Post management
    │   │   ├── Comments/      # Comment components
    │   │   └── Layout/        # Layout components
    │   ├── services/          # API services
    │   ├── contexts/          # React contexts
    │   └── utils/             # Utility functions
    └── public/                # Static files
 
Scheduled Tasks
  The application automatically deletes posts after 24 hours using Laravel Scheduler:

Post Requirements
  Each post must have at least one tag
  Posts automatically expire after 24 hours
  Users can only edit/delete their own posts
  Users can comment on any post
  Users can only edit/delete their own comments

Security Features
  JWT authentication for API endpoints
  Password hashing with bcrypt
  CSRF protection for web routes
  SQL injection prevention (Eloquent ORM)
  XSS protection (Blade templating)
  Rate limiting on API endpoints
  Secure file upload validation

Database Schema
  -- Users table
  id, name, email, password, image, remember_token, created_at, updated_at, deleted_at

  -- Posts table  
  id, title, body, user_id, tags (JSON), expires_at, created_at, updated_at, deleted_at

  -- Comments table
  id, body, post_id, user_id, created_at, updated_at, deleted_at

Bonus Features Implemented
  Docker Compose configuration
  Comprehensive API tests
  Redis caching support
  Queue workers for background jobs
  Automated post expiration
  File uploads with validation
  Soft deletes for data recovery
  Responsive Material-UI design

Authors
  Basma Magdy

Acknowledgments
  Laravel Framework
  React Library
  Material-UI Components
  JWT Authentication
  Redis for caching

Support
For support, basma.magdy998@gmail.com

# Simple Laravel Blog

A straightforward, elegant blog application built with Laravel. This project demonstrates a core CRUD (Create, Read, Update, Delete) implementation for blog posts, making it a perfect starting point for learning Laravel routing, controllers, and views.

## ✨ Features

- **Post Management (CRUD)**:
  - **Create**: Write new blog posts and save them to the database.
  - **Read**: View a list of all posts, or read individual posts on their own dedicated page.
  - **Update**: Edit existing posts seamlessly.
  - **Delete**: Remove posts no longer needed.
- **RESTful Routing**: Implements standard, clean RESTful routes utilizing Laravel's routing engine.
- **MVC Architecture**: Code is logically separated into Models, Views (Blade templates), and Controllers for maintainability.

## 📸 Screenshots

![Posts](screenshots/Screenshot%202026-04-09%20020337.png)
![View Post](screenshots/Screenshot%202026-04-09%20020417.png)
![Update Post](screenshots/Screenshot%202026-04-09%20020453.png)
![Delete Post](screenshots/Screenshot%202026-04-09%20020614.png)

## 🚀 Tech Stack

- **Backend**: Laravel PHP Framework
- **Frontend**: Blade Templates
- **Database**: configured via `.env` (typically MySQL or SQLite)

## 🛠️ Installation & Setup

1. **Clone the repository** to your local machine:
   ```bash
   git clone <repository-url>
   cd laravel-blog
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install frontend dependencies**:
   ```bash
   npm install
   ```

4. **Set up the environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure Database**:
   Update your `.env` file with your database credentials.

6. **Run Migrations**:
   ```bash
   php artisan migrate
   ```

7. **Start the Development Server**:
   ```bash
   php artisan serve
   ```
   (And in a separate terminal window, if using Vite or Mix for frontend assets, run `npm run dev`)

You can now visit `http://localhost:8000` in your browser to see the application!

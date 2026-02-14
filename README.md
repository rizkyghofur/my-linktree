# My Linktree - Personal Link Management System

A robust and customizable Linktree clone built with **Laravel 12** and **Bootstrap 5**. This project allows users to manage their personal links, customize their public profile appearance, and share a single URL for all their social media and content presence.

![Public Profile](/screenshots/2.png)

## 🚀 Features

### 🔗 Link Management
- **CRUD Operations**: Create, Read, Update, and Delete links easily.
- **Social Media Links**: Special support for social media links (Instagram, GitHub, LinkedIn, etc.) that are displayed as icons.
- **Standard Links**: Large clickable buttons for your main content.

### 🎨 Customization & Theming
- **Dark/Light Mode**: Fully supported admin dashboard with auto-detection and a manual toggle.
- **Public Themes**: Choose from multiple public page themes:
  - Default Gradient (Purple/Blue)
  - Ocean Blue
  - Sunset Orange
  - Dark Mode
  - Minimal Light
- **Page Settings**: Customize your:
  - **Site Title**: Personalized browser tab title.
  - **Meta Description**: Custom SEO description.
  - **Favicon**: Upload your own site icon.

### 👤 Profile Management
- **Profile Photo**: Upload and crop your profile picture.
- **Bio/Description**: Add a personal bio to your public page.
- **Account Settings**: Update name, email, and password.

### 🌍 Localization
- **Multi-language Support**: Switch between **English** and **Indonesian (Bahasa Indonesia)**.

## 🛠️ Technology Stack
- **Framework**: Laravel 12
- **Frontend**: Blade Templates, Bootstrap 5, Bootstrap Icons
- **Database**: MySQL / SQLite
- **Styling**: Custom CSS & SCSS variables for dynamic theming

## 📸 Screenshots

### Admin Dashboard (Dark Mode)
Manage your links with a clean, dark-themed interface.
![Admin Dashboard](/screenshots/1.png)

### Profile Customization
Update your bio, photo, theme, and SEO settings.
![Profile Settings](/screenshots/3.png)

### Social Media Badges
Clear visual distinction for social media links in the admin panel.
![Social Badge](/screenshots/4.png)

## 📦 Installation & Deployment

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/rizkyghofur/my-linktree.git
    cd my-linktree
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    *Configure your database settings in `.env`.*

4.  **Run Migrations**
    ```bash
    php artisan migrate --seed
    ```
    *The seeder creates a default admin user:*
    - **Email**: `admin@linktree.test`
    - **Password**: `password`

5.  **Build Assets & Run**
    ```bash
    npm run build
    php artisan serve
    ```

6.  **Access the App**
    - Public Page: `http://localhost:8000`
    - Admin Dashboard: `http://localhost:8000/links`

## 🔒 Security
- **Registration Disabled**: Only the site owner can manage links (registration route is disabled).
- **Secure Authentication**: Built on Laravel's robust authentication system.

---
© 2026 My Linktree Project

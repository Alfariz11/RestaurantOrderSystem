# Restaurant Order System

Just A random project

## 🛠 Tech Stack

### Backend
- **Framework**: [Laravel 12.0](https://laravel.com)
- **Language**: PHP ^8.2
- **Authentication**: Laravel Breeze

### Frontend
- **Templating**: Laravel Blade
- **Styling**: [Tailwind CSS](https://tailwindcss.com) (v4.0 / v3.1)
- **Interactivity**: [Alpine.js](https://alpinejs.dev) (v3.4)
- **Build Tool**: [Vite](https://vitejs.dev) (v7.0)

### Database
- **System**: MySQL / SQLite
- **ORM**: Eloquent

## 📂 Project Structure
The project adheres to the standard Laravel architecture, organized by functional modules:

```text
RestaurantOrderSystem/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/      # Logic for Admin dashboard & management
│   │   │   ├── Waiter/     # Logic for Waiter dashboard & management
│   │   │   └── Guest/      # Logic for Guest dashboard & management
│   │   ├── Middleware/     # Middleware for authentication & authorization
│   │   └── ...
│   ├── Models/             # Data Models (Product, User, Order, etc.)
│
├── resources/
│   ├── css/                # Tailwind CSS entry points
│   ├── js/                 # Javascript & Alpine.js initialization
│   ├── views/
│   │   ├── admin/          # Admin-facing Blade templates
│   │   ├── waiter/         # Waiter-specific interfaces
│   │   ├── layouts/        # Shared application layouts
│   │   └── ...
│
├── database/
│   ├── migrations/         # Database schema definitions
│   ├── seeders/            # Sample data generators (ProductSeeder)
│
└── routes/
    ├── web.php             # Application route definitions
    └── ...
```

## 📜 Version Log

### v1.1.0 - Modern UI & Interactivity Update
- **UI Modernization**: Integrated Tailwind CSS v4 for a cleaner, responsive aesthetics.
- **Frontend Interactivity**: Implemented Alpine.js for dynamic components without page reloads.
- **Role-Based Views**: Enhanced interfaces specifically for Admin and Waiter roles.
- **Performance**: Optimized asset bundling with Vite.

### v1.0.0 - Initial Release
- Core MVC Architecture setup.
- User Authentication & Role Management (Admin, Waiter).
- Product Management (CRUD).
- Basic Order Processing features.
- Database Schema and Seeding.

## 🚀 Installation & Setup

1. **Clone the Repository**
   ```bash
   git clone <repository_url>
   cd RestaurantOrderSystem
   ```

2. **Install Backend Dependencies**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies**
   ```bash
   npm install
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database settings in the `.env` file.*

5. **Database Migration & Seeding**
   ```bash
   php artisan migrate --seed
   ```

6. **Run the Application**
   Start the Vite development server:
   ```bash
   npm run dev
   ```
   Start the Laravel server (in a new terminal):
   ```bash
   php artisan serve
   ```

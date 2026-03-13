# Kuza Starter Kit

A robust, modular Laravel starter kit pre-loaded with essential tools and an extensible plugin architecture. Built with Laravel 11, Filament v3, Livewire v3, and Tailwind CSS.

## Features

- **Filament Admin Panel**: Beautiful, responsive administration interface.
- **Roles & Permissions**: Fine-grained access control using Spatie Laravel Permission.
- **Plugin Architecture**: Modular design for building and isolating features in `app/Plugins`.
- **Pre-configured DX**: Code quality tools including Laravel Pint (code style) and PHPStan (static analysis).
- **Authentication**: Fully functional login, password management, and user profiles.

## Getting Started

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL or compatible database

### 1. Clone the Repository

Clone this template to start your new project:

```bash
git clone https://github.com/ianadamskelly/kuza_starter_kit.git your-project-name
cd your-project-name
```

### 2. Setup Dependencies

Install PHP dependencies using Composer:

```bash
composer install
```

Install Frontend dependencies using NPM:

```bash
npm install
npm run build
```

### 3. Environment Configuration

Copy the example environment file and generate your application key:

```bash
cp .env.example .env
php artisan key:generate
```

Configure your database connection in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Database Seeding & Migration

Run the migrations and seed the database. This step is critical as it sets up the `super-admin` role, default permissions, and creates the default Super Admin user account.

```bash
php artisan migrate:fresh --seed
```

#### Default Admin Credentials:

- **Email:** `admin@kuza.app`
- **Password:** `password`

*Important: Remember to change these credentials immediately after your first login.*

## Architecture: Building Plugins

This starter kit uses a modular approach. Instead of placing everything into the default `app` directories, features should be isolated into standalone **Plugins** within the `app/Plugins` directory.

### Example: KuzaAdminPlugin

Look at `app/Plugins/KuzaAdminPlugin` for a reference implementation.

1. **Structure:** Create a new folder for your plugin (e.g., `app/Plugins/BlogPlugin`).
2. **Components:** Inside your plugin, you can have standard Laravel directories like `Controllers`, `Models`, `Filament/Resources`, etc.
3. **Registration:** If your plugin adds Filament resources or pages, ensure they are registered correctly in your main PanelProvider (`app/Providers/Filament/AdminPanelProvider.php`) using the `discoverResources` and `discoverPages` methods pointing to your plugin's namespace.

This keeps your core application clean and makes features highly portable and maintainable.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

The Kuza Starter Kit is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

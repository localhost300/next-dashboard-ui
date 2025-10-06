# GreenLife Hospital Portal

A PHP-based hospital website with a role-aware administration dashboard designed for XAMPP deployments. Doctors, receptionists, admins, and super admins receive secure access to manage hospital news, doctor profiles, informational pages, and branding without touching code.

## Features
- **Public Website**: Hero section, news feed, doctors directory, and contact form styled with a green primary palette.
- **Role-Based Login**: Staff sign in with email and password. Super admins retain full control, including user management.
- **Content Management**: Administrators can add, edit, or remove news, doctor profiles, and page content directly from the dashboard.
- **Branding Controls**: Update site name, color, logo, hero messaging, and contact details from the settings screen.
- **Contact Inbox**: Messages submitted from the public site are stored for follow-up inside the admin panel.

## Requirements
- PHP 8.1+
- MySQL 5.7+/MariaDB 10+
- XAMPP or a similar LAMP/WAMP stack

## Download & Installation
1. **Download the bundle**
   - The quickest way is to run `./tools/package_for_xampp.sh` which generates `greenlife-hospital-xampp.zip` containing only the PHP assets required for deployment.
   - Alternatively, clone the repository or grab the auto-generated ZIP from your Git platform (e.g. GitHub's **Code → Download ZIP** action).
2. **Extract to XAMPP** – Unzip the package into your XAMPP `htdocs` directory (e.g. `C:\xampp\htdocs\greenlife`).
3. **Create the database** – In phpMyAdmin, create a database named `hospital_portal` and import `database.sql` from the project root.
4. **Configure credentials** – Update `config/database.php` with the database username/password that XAMPP provides (default is usually `root` with an empty password).
5. **Set permissions** – Ensure the `uploads/` directory is writable by Apache so staff can upload logos and images.
6. **Visit the site** – Navigate to `http://localhost/greenlife/` for the public pages and `http://localhost/greenlife/login.php` for the staff portal.

For a detailed walkthrough—including screenshots of the phpMyAdmin steps—see [`docs/XAMPP_DEPLOYMENT.md`](docs/XAMPP_DEPLOYMENT.md).

## Default Super Admin
After importing the seed data, log in with:

- **Email**: `superadmin@hospital.test`
- **Password**: `password123`

Immediately change this password under **Admin → User Management**.

## Project Structure
```
config/           Database bootstrap and helpers
admin/            Authenticated dashboard (news, doctors, pages, settings, users)
public/           Front-facing pages (index, login, contact handler)
assets/css/       Shared styles
uploads/          Uploaded logos and images (gitignored)
```

## Available Scripts
While this is a PHP project, a `database.sql` file is provided for database setup. No build step is required—once the files are in `htdocs`, the application is ready.

## Security Notes
- Passwords are stored using PHP's `password_hash`.
- Session-based authentication protects admin routes.
- Always deploy behind HTTPS in production and configure proper file permissions for `uploads/`.

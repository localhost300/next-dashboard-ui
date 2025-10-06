# XAMPP Deployment Guide

The following walkthrough shows how to download the GreenLife Hospital portal, load it into XAMPP, and verify that the admin dashboard is running locally.

## 1. Download the project ZIP

### Option A: Use the packaging script
1. Clone this repository or pull the latest changes.
2. Run the packaging helper from the project root:
   ```bash
   ./tools/package_for_xampp.sh
   ```
3. The script generates `greenlife-hospital-xampp.zip` in the project root. Copy the ZIP to your Windows machine if you created it elsewhere.

### Option B: Download directly from your Git platform
- On GitHub: open the repository, click **Code → Download ZIP**, and save the archive.
- On GitLab/Bitbucket: use the **Download** button for the default branch.

## 2. Extract into XAMPP
1. Open the ZIP file and extract it to `C:\xampp\htdocs\greenlife`.
2. After extraction, you should have a structure similar to:
   ```
   C:\xampp\htdocs\greenlife\admin
   C:\xampp\htdocs\greenlife\config
   C:\xampp\htdocs\greenlife\public
   C:\xampp\htdocs\greenlife\database.sql
   ...
   ```

## 3. Create and seed the database
1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` in your browser.
3. Click **New** and create a database named `hospital_portal`.
4. With the database selected, go to the **Import** tab.
5. Choose the `database.sql` file from the project root and click **Import**. phpMyAdmin should confirm the tables were created.

## 4. Configure the application
1. Open `config/database.php` in a text editor.
2. Update the credentials if your MySQL username/password differ from the defaults (XAMPP uses `root`/empty password by default).
3. Ensure `uploads/` remains writable so staff can upload logos and images; on Windows this is the default.

## 5. Log into the site
1. Visit `http://localhost/greenlife/` to confirm the public pages load.
2. Navigate to `http://localhost/greenlife/login.php` and sign in with the seeded Super Admin credentials:
   - Email: `superadmin@hospital.test`
   - Password: `password123`
3. Immediately change the password from **Admin → User Management**.

## 6. Optional: create additional staff accounts
- Use the **User Management** screen (available only to the Super Admin) to add doctors, receptionists, or standard admins.
- Each user can be assigned to the correct role, and they will only see the screens they have access to.

## Troubleshooting tips
- If you encounter a blank page, enable PHP error reporting in `config/bootstrap.php` by setting `display_errors` to `true` temporarily.
- Ensure the database credentials match your XAMPP configuration; authentication failures will redirect back to the login page.
- When uploading logos, verify that the file extension is allowed (`.png`, `.jpg`, `.jpeg`, `.svg`).
- If you move the site to a subdirectory (e.g. `http://localhost/hospital/`), update any absolute links in the settings screen accordingly.

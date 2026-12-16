# PawCare Hub

A student project demonstrating sign-in and registration, plus role-based access control and user management. The pet care website is an original academic example, not an actual booking or e-commerce service.

## Requirements

PHP 8.1 or newer with PDO MySQL (`pdo_mysql`), MySQL or MariaDB, Apache (XAMPP is an easy option), and a web browser. VS Code is optional. No Composer or npm installation is required.

## Windows / XAMPP setup

1. Install XAMPP and open its control panel. Start Apache and MySQL.
2. Extract the ZIP so the `pawcare-hub` folder is directly inside `C:\xampp\htdocs\` (the final path should be `C:\xampp\htdocs\pawcare-hub\index.php`). If your XAMPP directory differs, adjust the path.
3. Open `http://localhost/phpmyadmin/`, select **Import**, choose `database.sql`, and import it. It creates the `pawcare_hub` database, two tables, and four example products. If your database account cannot create databases, ask your administrator or create the database first and import with appropriate permissions.
4. Open Command Prompt and run:

   ```bat
   cd /d C:\xampp\htdocs\pawcare-hub
   C:\xampp\php\php.exe create_admin.php
   ```

   Enter a name, a unique username (for example `admin`), a unique email (for example `admin@example.test`), and a unique password of at least 12 bytes. Password entry is visible in this local setup script; do not screen-share it. This creates an approved administrator. No default credentials are shipped.
5. Visit `http://localhost/pawcare-hub/` and sign in with your administrator credentials.
6. Use a private/incognito window to register a separate regular user. Use the administrator's **Manage users** page to approve it. The regular user can now sign in.

The default database connection is XAMPP's local root account with an empty password. For a different installation, configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the environment, or modify `config.php` locally. Do not commit actual database passwords. Use a separate least-privilege database user and HTTPS before exposing this system to the internet. For macOS/Linux, place the folder in your server document root and run `php create_admin.php` using your PHP installation with PDO MySQL enabled.

## How the logic works

| File | Purpose |
|---|---|
| `index.php` | Original pet care homepage |
| `register.php` | Validate user data and insert a pending regular user with a hashed password |
| `login.php` | Verify password and approved status; establish a session |
| `dashboard.php` | Display role-specific content and database-driven admin counts |
| `users.php` | Administrator-only listing, search, and status filters |
| `user_action.php` | Administrator-only POST endpoint for approval, disable and reactivation |
| `bootstrap.php` | Session, CSRF, authentication, role checks, common layout |
| `logout.php` | Destroy session and session cookie |
| `products.php` | Public, database-backed sample product catalog |
| `db.php`, `config.php` | PDO database connection |
| `database.sql` | Database schema and sample products |
| `create_admin.php` | CLI-only admin creation |
| `assets/` | Responsive CSS and small JavaScript interactions |

### Activity 1 — registration and sign-in

The form submits to PHP. PHP validates the fields, hashes the password using `password_hash()`, and inserts the user using a prepared statement. Unique constraints prevent duplicate usernames and emails. Login looks up the account, uses `password_verify()`, checks approval status, and stores the user ID in the session.

### Activity 2 — access control and user management

New users have the `user` role and `pending` status regardless of any client-supplied role. The admin is created through the local CLI. `require_user(true)` enforces administrator access on both the management page and the action endpoint. `current_user()` reloads the account status and role from the database on each protected request, so a disabled account loses access on its next request. Administrative account status changes use POST, CSRF verification and prepared SQL. The server protects administrator accounts from being disabled through this interface.

## Classroom demonstration / manual test checklist

- [ ] Open the homepage, services section and products page.
- [ ] Register with mismatched passwords; the server must reject it.
- [ ] Register a valid regular user; the account should be pending.
- [ ] Register again with the same email or username; the system must reject duplicates.
- [ ] Try logging in with an incorrect password; login must fail.
- [ ] Try signing in with valid pending-account credentials; login must be blocked.
- [ ] Sign in as administrator; view the dashboard and pending-account count.
- [ ] Open Manage users; search for the registered user and filter by pending status.
- [ ] Approve the regular user and confirm the status/count changes.
- [ ] Sign in as the approved user in a private browser window.
- [ ] Confirm the regular dashboard lacks the admin management link.
- [ ] As the regular user, manually visit `users.php` and `user_action.php`; both must deny access.
- [ ] As admin, disable the user; refresh the regular user's dashboard and confirm access is revoked.
- [ ] Attempt to log in as the disabled user; login must be blocked.
- [ ] As admin, reactivate the account and sign in as the user again.
- [ ] Sign out, then manually visit `dashboard.php`; it must redirect to sign-in.
- [ ] Inspect the `users` table in phpMyAdmin; passwords must be hashes, not plaintext.
- [ ] Verify the product count comes from the products table (four seeded records).

## GitHub submission

Create a repository on GitHub, then upload the project contents (not just screenshots). Include the SQL file, README, and assets. If using Git, run these in the project folder:

```sh
git init
git add .
git commit -m "Implement registration and role-based access control"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPOSITORY.git
git push -u origin main
```

Replace the placeholder repository URL. Submit the GitHub repository link using the form provided by your professor. GitHub Pages alone cannot execute PHP or MySQL; demonstrate locally with XAMPP or use a PHP/MySQL hosting provider if a live URL is required.

## Scope and verification

PHP syntax checks passed in the authoring environment. That environment does not include PDO MySQL or a MySQL server, so database import, full authentication and approval flows must be tested in XAMPP using the checklist above. This is an educational starter, not a production security audit; real deployments need rate limiting, HTTPS, secure secrets, monitoring, account recovery, and other operational controls. The website does not include real reservations, payments, email notifications, or stock editing. The project assumes the professor accepts a new pet care concept and PHP/MySQL; adapt the branding or requirements if your professor requires an existing website or a particular framework.

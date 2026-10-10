# Mini Computer Center Management System

PHP/MySQL web app for managing customers, service work, documents, payments, reports, and backups.

## Requirements

- PHP 8.1+
- MySQL 5.7+ or MariaDB
- Apache/Nginx or PHP built-in server for local testing

## Setup

1. Create the database by importing `database/schema.sql` in phpMyAdmin or MySQL CLI.
2. Edit `config/config.php` with your MySQL username/password.
3. Point your web server document root to the main project folder.
4. For local testing, run this from the project folder:

```bash
php -S localhost:8000
```

After importing the schema, the first successful login below creates the admin account with a secure hashed password:

- Email: `admin@example.com`
- Password: `admin123`
- Extra Password or Face Authentication System

Change the password immediately after first login.

## Full Data Backup

The in-app backup records the schema for a quick structural backup. For production data backup, use:

```bash
mysqldump -u root -p mini_computer_center > storage/backups/full-backup.sql
```

Restore with:

```bash
mysql -u root -p mini_computer_center < storage/backups/full-backup.sql
```

## Security Notes

- All app SQL uses prepared statements.
- Login uses `password_hash`/`password_verify`.
- Mutating forms use CSRF tokens.
- Uploads are restricted to PDF, JPG, PNG, and DOCX with an 8 MB size limit.
- Admin-only actions include deleting customers/work/documents and creating/downloading backups.

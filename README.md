# Pop Hotel

## Database setup

The backend uses PHP PDO with MySQL/MariaDB. PHP's `pdo_mysql` extension is required; no Composer packages are needed.

1. Start MySQL in the XAMPP Control Panel.
2. Set `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the root `.env` file. `.env` is ignored by Git.
3. From the project root, initialize the schema and seed the demo data:

   ```powershell
   C:\xampp\php\php.exe backend\database\init.php
   C:\xampp\php\php.exe backend\database\seed.php
   ```

The initializer creates the `users`, `rooms`, and `bookings` tables, adds missing timestamps and relationships to an existing hotel database, and can be rerun safely. The seed script adds two demo users and three rooms without overwriting existing rows.

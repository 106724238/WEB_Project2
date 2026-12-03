# Project-Web

## Database setup

Run `project2_db.sql` on the MySQL/MariaDB server configured in `settings.php`.
It creates the `project2_db` database and seeds the job listings used by the
search form. For a database that already contains the original project data,
run the complete `INSERT INTO jobs ...` statement from the `jobs` data section
to add or update those listings rather than importing the full file again.

Job searches read from the `jobs` table, and valid application submissions are
inserted into the `eoi` table.
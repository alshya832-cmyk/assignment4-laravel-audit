# Database Audit Report

## Schema & Indexes
- Added migration for `users` table covering `created_at` and `is_admin` columns.
- Made the index migration idempotent by checking existing indexes before creation, preventing `SQLSTATE[42000] / 1061 Duplicate key name` errors across repeated migrations.

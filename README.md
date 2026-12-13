# Assignment 4  AI-Powered Laravel Project Auditing (WEBC3301)

- **Course:** WEBC3301
- **Target Project:** `laravel-8-crud-example` (Laravel `8.58.0`, PHP `8.0.30`, Windows/XAMPP)
- **Repository:** `https://github.com/alshya832-cmyk/assignment4-laravel-audit.git`
- **Deadline:** Tuesday, December 15, 2026 (11:59 PM)

## Before vs After Summary

| Metric | Before | After |
| :--- | :--- | :--- |
| `php artisan test` | 2 passed (4.32s) | 5 passed (1.60s) |
| `php artisan route:list` | 1716.8212 ms | 818.0497 ms |
| Git Status & Remote | Local baseline + unpushed changes | Pushed to `origin/master` |

## Key Fixes Implemented

1. **Delete Protection (`UsersController@destroy`):** Prevented self-deletion and deletion of the last administrator account.
2. **Idempotent Database Indexes Migration:** Added safe index checks for `users` (`created_at`, `is_admin`) to avoid duplicate-key errors.
3. **Search & Pagination (`UsersController@index`):** Added parameterized search filtering (`q`), explicit column selection, and pagination with query string preservation.
4. **Password Mutator Guard (`User@setPasswordAttribute`):** Prevented re-hashing already hashed password values.
5. **Auth Fallback & Feature Tests (`Authenticate.php`, `UsersCrudAndAuthTest.php`):** Added fallback to `login.show` when `login` is not defined and added feature tests covering guest redirection, search, and self-delete protection.

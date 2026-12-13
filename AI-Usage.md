# AI Usage Log  WEBC3301 Assignment 4

## How AI Was Used
- Assisted in structuring the audit across security, performance, database, code quality, and testing.
- Helped diagnose the `1061` duplicate index migration error, the `1364` missing `username` factory/test issue, and the `500` unauthenticated redirect caused by `route('login')`.
- Helped organize clean, scoped Git commits and verify before-and-after metrics (`php artisan test` and `php artisan route:list`).

## Verification & Human Oversight
- Every generated change and command was executed and verified locally in PowerShell with Laravel 8.58.0 and PHPUnit before committing and pushing to `origin/master`.

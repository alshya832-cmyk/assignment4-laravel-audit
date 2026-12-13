# Performance Audit Report

## Route Listing Benchmark (`php artisan route:list`)
- **Before optimization:** `1716.8212 ms`
- **After optimization & caching:** `818.0497 ms`

## Controller & Query Optimizations
- Added pagination (`paginate(10)`) with query string preservation (`appends` / `withQueryString`) and selected explicit columns in `UsersController@index`.

---
name: database-optimization
description: Read-only Laravel Eloquent and MySQL database optimization audit skill.
---
# Laravel Database Optimization Audit (Read-Only)
1. Scan controllers, models, and Blade templates for N+1 query problems (missing `with()` eager loading).
2. Inspect `database/migrations` for missing foreign key constraints, missing indexes on filtered/sorted columns, and inefficient column types.
3. Check Eloquent queries for `SELECT *` overfetching, missing chunking on large datasets, and unindexed `where` clauses.
4. Provide exact file/line references, SQL/Eloquent impact, and recommended fixes without modifying files.

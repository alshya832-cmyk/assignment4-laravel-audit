---
name: performance-audit
description: Read-only Laravel performance audit skill for identifying bottlenecks, caching gaps, and slow response paths.
---
# Laravel Performance Audit (Read-Only)
1. Inspect routes, controllers, and Blade views for uncached heavy operations, redundant loops, and large payload responses.
2. Check `config/cache.php`, `config/session.php`, and `.env.example` for suboptimal drivers in production.
3. Identify missing pagination (`->get()` instead of `->paginate()`), unoptimized asset loading, and blocking synchronous calls.
4. Report exact file paths, line numbers, impact severity, and concrete optimization steps without modifying any code.

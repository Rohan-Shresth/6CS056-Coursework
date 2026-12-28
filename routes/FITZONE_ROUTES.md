# FitZone route plan

`web.php` is the web route entry point. Keep future routes in named route groups for `auth`, `admin`, and `member`; use `auth` and role middleware for protected groups once those checks are implemented.

This Laravel skeleton does not enable API routes by default. Add `routes/api.php` and register it in `bootstrap/app.php` only if API endpoints are needed. The USDA integration can initially use the server-side nutrition service without exposing a separate API.

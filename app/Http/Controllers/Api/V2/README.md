# API V2 Controllers

This directory will contain version 2 controllers when we start implementing v2.

Guidelines:
- Mirror structure from V1 (e.g., `AuthController`, resource controllers) but isolate breaking changes here.
- Keep routes under `routes/api/v2.php` once v2 is ready to be activated and update `RouteServiceProvider` to load it.
- Prefer additive changes; deprecate v1 endpoints gradually with clear timelines.

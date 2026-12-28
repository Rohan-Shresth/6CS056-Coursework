# FitZone migration plan

This file records the intended schema before any FitZone tables are created. Keep Laravel's existing user, cache, and job migrations intact. Add timestamped migration files after the relationships and columns have been agreed.

## Planned relationships

- `users` has many `memberships`, `bookings`, `attendances`, `workouts`, and `food_entries`.
- `trainers` can be linked to many `fitness_classes`.
- `fitness_classes` belongs to a trainer and has many `bookings` and `attendances`.
- `membership_plans` has many `memberships`; each membership belongs to one user and one plan.
- `bookings` belongs to a user and a fitness class. Attendance can refer to the booking and record the member's attendance for that class.
- `workouts` belongs to a user. `workout_exercises` links workouts and exercises and can later hold exercise-specific sets, reps, or duration.
- `food_entries` belongs to a user and can store food information returned by USDA FoodData Central alongside the diary entry.

Foreign keys, delete behavior, uniqueness rules, and nullable fields will be set in the actual migrations when the database design is implemented.

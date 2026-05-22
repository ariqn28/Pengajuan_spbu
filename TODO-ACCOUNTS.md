# Setup Accounts Task

## Steps:
- [x] 1. Run `php artisan migrate:fresh` to setup DB tables. (DONE)
- [x] 2. Run `php artisan db:seed` to create users (user1@gmail.com role=user, admin1@gmail.com role=admin, pw=12345678). (DONE)
- [ ] 3. Run `php artisan serve` to start server.
- [ ] 4. Test:
  | Account | Email | Password | Route |
  |---------|-------|----------|-------|
  | User | user1@gmail.com | 12345678 | /login → user home |
  | Admin | admin1@gmail.com | 12345678 | /login → admin home |

Progress will be updated here.

# Approve/Reject Pengajuan Feature (Admin-only)

## Status: 0/12

## Steps:
1. [x] Model Pengajuan.php: Add 'status' fillable, scopes/accessors for badges.
2. [x] Controller PengajuanController: approve/reject methods.
3. [x] Routes: PATCH approve/reject (admin group).
4. [x] Update index(): Paginate w/ user relation, pass to view.
5. [x] admin/index.blade.php: Status badge column, Approve/Reject buttons (pending only).
6. [x] admin/detail.blade.php: Status badge, Approve/Reject buttons.
7. [x] Controller getById: Pass pengajuan w/ user.
8. [x] Storage link: php artisan storage:link (exists).
9. [x] Create PengajuanSeeder.php w/ sample data.
10. [x] Update DatabaseSeeder call it.
11. [x] php artisan db:seed (done).
12. [ ] Test: Admin login, submit user pengajuan, approve/reject → status badge updates.

Next: Model → Controller → Routes.


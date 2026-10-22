# Point of Sale operations

The POS reuses the existing `orders`, `order_items`, `products`, and `inventory_movements` tables. The additive migration adds cashier/source/idempotency/cash/refund fields to orders, a nullable customer reference for walk-ins, service and discount snapshots on order items, and an explicit staff `can_access_pos` flag. Payment state stays in the existing order payment fields; this project does not have a separate payment ledger.

## Checkout policy

- Product stock is deducted when a POS order is committed, including a bank transfer awaiting verification. This reserves the physical stock and avoids overselling. Service items never create inventory movements.
- A cash checkout is recorded as paid and completed only after the received amount covers the server-calculated total. Change is stored on the order.
- A transfer checkout requires a reference and stays `pending_verification`; an administrator must verify funds using the existing order payment workflow.
- Refunds are admin-only, preserve the order, mark it refunded, record the actor/reason/time, and restore product quantities as `returned` inventory movements.
- Cashier line and order discounts share the administrator-configured `pos_max_discount_percent` cap. Its default is 0%, so discounts are disabled until an administrator sets a cap in Clinic Settings.
- Tax is zero because the current project has no tax configuration. No payment gateway is integrated.

## Permissions

Administrators have POS access automatically. Staff accounts require the **Cashier access** flag in Admin → Users. A customer cannot enter the cashier interface. Cashier sales history is limited to the cashier's own transactions; administrators can view all sales and the daily report.

Adding a customer from POS creates a normal customer account with a random generated password. No password is shown or set by the cashier. The customer must use password reset, which requires configured outbound mail, or an administrator can set credentials through the existing account-management process.

## Safe local setup

Back up the configured database before applying new migrations. From the Laravel project directory run:

```powershell
php artisan migrate --force
php artisan route:list --path=pos
php artisan test --testsuite=Feature
```

The migration is additive; it does not remove order, customer, product, service, or inventory records. Do not use `migrate:fresh`, `migrate:refresh`, or `db:wipe`.

SQLite does not implement row-level `SELECT FOR UPDATE` locks. Checkout still uses a transaction and validates stock again while recording movements; on a concurrent write SQLite may serialize or return a busy/locked error, which safely rolls the transaction back. A production MySQL/PostgreSQL database should provide row-level locking for higher concurrent cashier volume.

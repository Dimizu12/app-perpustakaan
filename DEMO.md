# Demo Scenario (UAS)

Run both servers first (see [README.md](./README.md)):

```bash
php artisan serve --port=8000
php artisan serve --port=8011
```

Base URL: `http://127.0.0.1:8000`

## 1. Login

1. Open `/login`.
2. Sign in as `admin@library.test` / `password` (or an officer account for the role check).
3. Confirm the redirect lands on the **Dashboard**, and the navbar shows the logged-in name and role.

## 2. Dashboard

1. Confirm the three cards show `Total Books`, `Total Members`, and `Active Loans`.
2. Explain that the numbers come from `GET /api/stats` through Laravel HTTP Client, not a direct Eloquent query.
3. Optionally stop the port `8011` server and refresh: the cards show `0` instead of a 500 error.

## 3. Add a category (admin only)

1. Open `/categories` (visible only for the admin role).
2. Add a new category and confirm the success flash and the new row.
3. Log out, sign in as `officer1@library.test` / `password`, and confirm the Categories menu is gone and `/categories` returns 403.

## 4. Add a book

1. Open `/books` → **Add Book**.
2. Fill title, writer, publisher, publication year, optional ISBN, stock, and category.
3. Submit; confirm the redirect, success flash, and that the category name (not the ID) appears in the table.

## 5. Add a member

1. Open `/members` → **Add Member**.
2. Fill name, NIM, email, phone, address, and status.
3. Submit; confirm the new member appears. Try the search box to filter by name.

## 6. Create a loan

1. Open `/loans` → **Add Loan**.
2. Select a member, choose dates, and tick one or more books.
3. Confirm the "Recorded by" text shows the logged-in officer — there is no officer dropdown.
4. Submit; confirm the success flash and that the new row shows names, book titles, and status `Borrowed`.

## 7. View active loans and process a return

1. On `/loans`, find a loan with status `Borrowed` and click **Return**.
2. Confirm the status changes to `Returned` and the date returned is filled.
3. Open the member's detail page and confirm the transaction appears in their loan history.

## 8. Loan report (API consumption)

1. Open `/loans/report` (or click **Report** in the navbar).
2. Confirm the table shows member, officer, books, dates, and colored status badges — all fetched from `GET /api/loans`.
3. If more than one page exists, use the Previous/Next links.

## 9. REST API in Postman

Base URL: `http://127.0.0.1:8000/api`, header `Accept: application/json`.

Try:

- `GET /books`, `GET /books?title=Harry`, `GET /books?category_id=11`
- `GET /books/3`, `GET /books/999` (404)
- `POST /books` valid (201) and empty (422)
- `PUT /books/{id}`, `DELETE /books/{id}`
- `GET /members`, `GET /members/{id}`
- `GET /loans`, `POST /loans`, `PUT /loans/{id}/return`
- `GET /stats`

See [API.md](./API.md) for request bodies and real response examples.

# REST API Documentation — Campus Digital Library

Base URL: `http://127.0.0.1:8000/api`

Send `Accept: application/json` on every request, and `Content-Type: application/json` for requests with a body.

All endpoints below are intentionally public at this stage (P-9). API authentication with tokens is outside the scope of this meeting.

## Endpoint summary

| Method | URL | Body | Success | Failure |
|---|---|---|---|---|
| GET | `/books` | — | 200 | — |
| GET | `/books?title=Harry&category_id=11` | — | 200 | — |
| GET | `/books/{id}` | — | 200 | 404 |
| POST | `/books` | book fields | 201 | 422 |
| PUT | `/books/{id}` | book fields | 200 | 404, 422 |
| DELETE | `/books/{id}` | — | 200 | 404 |
| GET | `/members` | — | 200 | — |
| GET | `/members/{id}` | — | 200 | 404 |
| GET | `/loans` | — | 200 | — |
| POST | `/loans` | loan fields | 201 | 422 |
| PUT | `/loans/{id}/return` | — | 200 | 404 |
| GET | `/stats` | — | 200 | — |

## 1. GET `/books`

Returns 10 books per page with nested category data.

```json
{
  "data": [
    {
      "id": 3,
      "title": "Harry Potter and the Philosopher's Stone",
      "writer": "J.K. Rowling",
      "publisher": "Bloomsbury Publishing",
      "publication_year": 1997,
      "isbn": "9780747532699",
      "stock": 8,
      "cover": null,
      "category": { "id": 11, "category_name": "Fiction" },
      "created_at": "2026-09-30T01:13:24.000000Z",
      "updated_at": "2026-09-30T05:42:01.000000Z"
    }
  ],
  "links": { "first": ".../api/books?page=1", "last": ".../api/books?page=1", "prev": null, "next": null },
  "meta": { "current_page": 1, "from": 1, "last_page": 1, "per_page": 10, "to": 6, "total": 6 }
}
```

Optional filters: `?title=` (partial match) and `?category_id=` (exact match).

## 2. GET `/books/{id}`

Status 200:

```json
{
  "data": {
    "id": 3,
    "title": "Harry Potter and the Philosopher's Stone",
    "writer": "J.K. Rowling",
    "publisher": "Bloomsbury Publishing",
    "publication_year": 1997,
    "isbn": "9780747532699",
    "stock": 8,
    "cover": null,
    "category": { "id": 11, "category_name": "Fiction" },
    "created_at": "2026-09-30T01:13:24.000000Z",
    "updated_at": "2026-09-30T05:42:01.000000Z"
  }
}
```

Status 404 for a missing id: `{"message": "No query results for model [App\\Models\\Book] 999"}`.

## 3. POST `/books`

Body:

```json
{
  "title": "API Test Book",
  "writer": "API Writer",
  "publisher": "API Press",
  "publication_year": 2024,
  "isbn": "API-TEST-001",
  "stock": 2,
  "category_id": 11
}
```

Status 201:

```json
{
  "data": {
    "id": 10,
    "title": "API Test Book",
    "writer": "API Writer",
    "publisher": "API Press",
    "publication_year": 2024,
    "isbn": "API-TEST-001",
    "stock": 2,
    "cover": null,
    "category": { "id": 11, "category_name": "Fiction" },
    "created_at": "2026-12-02T00:49:09.000000Z",
    "updated_at": "2026-12-02T00:49:09.000000Z"
  }
}
```

Status 422 with an empty body:

```json
{
  "message": "The book title is required. (and 5 more errors)",
  "errors": {
    "title": ["The book title is required."],
    "writer": ["The writer name is required."],
    "publisher": ["The publisher name is required."],
    "publication_year": ["The publication year is required."],
    "stock": ["The stock is required."],
    "category_id": ["The category must be selected."]
  }
}
```

## 4. PUT `/books/{id}`

Body: same fields as POST. Status 200:

```json
{
  "data": {
    "id": 10,
    "title": "API Test Book Updated",
    "writer": "API Writer",
    "publisher": "API Press",
    "publication_year": 2024,
    "isbn": "API-TEST-001",
    "stock": 3,
    "cover": null,
    "category": { "id": 11, "category_name": "Fiction" },
    "created_at": "2026-12-02T00:49:09.000000Z",
    "updated_at": "2026-12-02T00:49:09.000000Z"
  }
}
```

## 5. DELETE `/books/{id}`

Status 200:

```json
{ "message": "Book successfully deleted." }
```

## 6. GET `/members`

Status 200:

```json
{
  "data": [
    {
      "id": 13,
      "name": "Budi Santoso",
      "nim": "20231015042",
      "email": "budisantoso@student.university.ac.id",
      "phone_num": "081234567890",
      "address": "Jl. Merdeka No. 45, Jakarta Selatan",
      "status": "active",
      "created_at": "2026-09-30T06:13:16.000000Z",
      "updated_at": "2026-09-30T06:13:16.000000Z"
    }
  ],
  "links": { "...": "..." },
  "meta": { "current_page": 1, "per_page": 10, "total": 8 }
}
```

## 7. GET `/members/{id}`

Status 200:

```json
{
  "data": {
    "id": 13,
    "name": "Budi Santoso",
    "nim": "20231015042",
    "email": "budisantoso@student.university.ac.id",
    "phone_num": "081234567890",
    "address": "Jl. Merdeka No. 45, Jakarta Selatan",
    "status": "active",
    "created_at": "2026-09-30T06:13:16.000000Z",
    "updated_at": "2026-09-30T06:13:16.000000Z"
  }
}
```

## 8. GET `/loans`

Status 200 — each loan includes member, officer, and books:

```json
{
  "data": [
    {
      "id": 2,
      "member": { "id": 14, "name": "Emily Johnson" },
      "officer": { "id": 6, "name": "Officer One" },
      "loan_date": "2026-12-02",
      "return_date": "2026-12-16",
      "date_returned": "2026-12-01",
      "status": "returned",
      "books": [{ "id": 6, "title": "Dune" }]
    }
  ],
  "links": { "...": "..." },
  "meta": { "current_page": 1, "per_page": 10, "total": 3 }
}
```

## 9. POST `/loans`

`user_id` must be sent explicitly because the API is public and has no session.

Body:

```json
{
  "member_id": 13,
  "user_id": 7,
  "loan_date": "2026-12-02",
  "return_date": "2026-12-16",
  "book_ids": [3]
}
```

Status 201 — note `status` is `"borrowed"` (the database default), not `null`:

```json
{
  "data": {
    "id": 6,
    "member": { "id": 13, "name": "Budi Santoso" },
    "officer": { "id": 7, "name": "Officer Two" },
    "loan_date": "2026-12-02",
    "return_date": "2026-12-16",
    "date_returned": null,
    "status": "borrowed",
    "books": [{ "id": 3, "title": "Harry Potter and the Philosopher's Stone" }]
  }
}
```

Status 422 example: `{"message": "The member is required. (and 3 more errors)", "errors": {...}}`.

## 10. PUT `/loans/{id}/return`

Status 200:

```json
{
  "data": {
    "id": 6,
    "member": { "id": 13, "name": "Budi Santoso" },
    "officer": { "id": 7, "name": "Officer Two" },
    "loan_date": "2026-12-02",
    "return_date": "2026-12-16",
    "date_returned": "2026-12-02",
    "status": "returned",
    "books": [{ "id": 3, "title": "Harry Potter and the Philosopher's Stone" }]
  }
}
```

## 11. GET `/stats`

Status 200:

```json
{ "total_books": 6, "total_members": 8, "active_loans": 2 }
```

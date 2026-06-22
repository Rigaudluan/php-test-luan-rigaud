# Legacy PHP Developer Test

## Goal

Show that you can work with messy legacy PHP code, understand it quickly, improve
it safely, and add a small feature without rewriting everything.

**Time limit:** 2 hours max

## Scenario

This repo represents a small legacy PHP app that manages customer invoices.

Your task is to build a tiny invoice system using plain PHP. Imagine this
codebase already exists, is old, and needs careful improvement.

You should demonstrate that you can:

- Work with legacy-style PHP
- Improve messy code without overengineering
- Add tests or testable structure where reasonable
- Handle basic data validation
- Keep changes readable and maintainable
- Explain your decisions clearly

## Requirements

### 1. Invoice List

A page or endpoint that shows a list of invoices. Each invoice includes:
Invoice ID, customer name, customer email, amount, status
(`draft`, `sent`, `paid`, `cancelled`), and created date.

Data may be stored in a JSON file, SQLite, or plain PHP arrays. Don't spend too
much time on database setup.

### 2. Invoice Detail

A page or endpoint to view a single invoice by ID. If the invoice does not
exist, return a sensible error message.

### 3. Mark Invoice as Paid

Add functionality to mark an invoice as `paid`.

Rules:

- Only invoices with status `sent` can be marked as `paid`
- `draft`, `paid`, and `cancelled` invoices cannot be marked as paid
- Invalid invoice IDs should be handled safely

### 4. Legacy Code Refactor

Include at least one file that starts as intentionally messy legacy-style PHP,
then refactor it. Keep the original (e.g. `legacy/original_invoice_processor.php`)
alongside the improved version.

---

## Structure

```
test/
├── data/
│   └── invoices.json                   # JSON data store
├── legacy/
│   ├── original_invoice_processor.php  # intentionally messy "before"
│   ├── original_tests.php              # legacy "tests" — the weakest part
│   └── REFACTOR_NOTES.md               # explanation of the changes
├── src/
│   ├── InvoiceRepository.php           # data access
│   ├── InvoiceService.php              # business rules (mark-as-paid logic)
│   ├── InvoiceController.php           # HTTP logic, separates routing from business rules
│   └── helpers.php                     # validation + formatting helpers
├── public/
│   ├── index.php                       # front controller / router
│   ├── list.php                        # invoice list view
│   └── detail.php                      # invoice detail view
└── tests/
    └── InvoiceServiceTest.php          # plain-PHP test runner (no PHPUnit needed)
```

## Running it

Requires PHP 8.0+.

```bash
# serve the app
php -S localhost:8000 -t public

# then visit:
#   http://localhost:8000/                       -> invoice list
#   http://localhost:8000/?action=detail&id=2    -> single invoice
#   http://localhost:8000/?action=pay&id=2       -> mark invoice #2 as paid
```

## Running the tests

No external dependencies. Just:

```bash
php tests/InvoiceServiceTest.php
```

You should see: `OK (14 assertions)`.

## Notes on the approach

- **Don't rewrite everything.** The legacy files are preserved untouched in
  `legacy/`. The improved code lives in `src/` so reviewers can diff the two.
- **Separation of concerns.** Reading/writing data (`InvoiceRepository`) is split
  from the business rules (`InvoiceService`) so the rules can be unit-tested
  without touching the filesystem or HTTP layer.
- **Validation lives in one place** (`helpers.php`) rather than being scattered.
- **Status transitions are explicit.** `markAsPaid()` throws typed exceptions instead
  of silently returning false — the caller always knows exactly what went wrong.
- See `legacy/REFACTOR_NOTES.md` for a rationale on the changes.

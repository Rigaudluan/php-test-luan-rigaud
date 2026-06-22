# Refactor Notes

The original `legacy/original_tests.php` is not a test suite — it's a manual
verification script. This is **the part where we fell short the most**.

## Problems in the legacy tests

1. **No isolation** — uses the real `data/invoices.json`. After one run, the file
   is modified and subsequent tests see different state.

2. **No cleanup** — no rollback. The final comment literally says
   *"restore manually if you need to run again"*.

3. **Order-dependent tests** — test 4 only makes sense after test 3 has mutated
   invoice 2. Reorder them and results change.

4. **No real assertions** — free-text output that a human must read.
   Cannot be integrated into CI or checked automatically.

5. **Duplicates code** — reimplements the id-lookup loop instead of using the
   service. If the logic changes, the "tests" silently go stale.

6. **Does not test exceptions** — only checks the `true/false` return value.
   No way to distinguish "id not found" from "wrong status".

## What changed

`tests/InvoiceServiceTest.php` fixes all of the above:

- Each test calls `makeService()` which copies the seed data to a temp file —
  the real JSON is never touched.
- Tests are fully independent and can run in any order.
- `check()` and `expectException()` give real pass/fail output.
- Exception types are asserted, not just return values.
- Worth noting: the tests are tied to the seed data — specific IDs and values. Ideally tests would run independently of the file content, but that adds complexity that doesn't fit the scope here.

---

## On the code structure

- Verbose docblocks removed — the method names already say what they do.
- Views are pure templates, no logic in them — anything that needed a decision was moved to the controller.
- Tried to keep things as simple as possible, if something wasn't needed it didn't go in.
<?php

$file = dirname(__FILE__) . "/../data/invoices.json";
$data = json_decode(file_get_contents($file), true);
$invoices = $data["invoices"];

echo "=== TESTS START ===\n\n";

// --- test 1: count how many invoices exist ---
// "Tests" by doing count() manually -- no real assertion
echo "Invoices loaded: " . count($invoices) . "\n";
// we expect 5... but if it changed, this passes anyway

// --- test 2: find invoice 2 (Motorola) -- code duplicated from get_invoice() ---
$found = null;
foreach ($invoices as $inv) {
    if ($inv["id"] == 2) {   // loose comparison again
        $found = $inv;
        break;
    }
}
if ($found) {
    echo "OK: invoice 2 found -- " . $found["customer_name"] . "\n";
} else {
    echo "ERROR: invoice 2 not found\n";
}

// --- test 3: mark invoice 2 as paid (MUTATES THE REAL FILE) ---
require_once dirname(__FILE__) . "/original_invoice_processor.php";

$result = pay(2);
echo "pay(2): " . ($result ? "ok" : "nope") . "\n";
// if it returned "nope", why? wrong status? id not found? impossible to know.

// --- test 4: try to pay again (should fail, but we don't know why) ---
$result2 = pay(2);
echo "pay(2) again: " . ($result2 ? "ok" : "nope") . "\n";
// the file now has invoice 2 as "paid" -- dirty state for anyone running after

// --- test 5: invalid id -- no validation, might explode ---
$result3 = pay("abc");
echo "pay('abc'): " . ($result3 ? "ok" : "nope") . "\n";
// "abc" == 0 in PHP with loose comparison, or undefined behavior

// --- test 6: non-existent invoice ---
$result4 = pay(999);
echo "pay(999): " . ($result4 ? "ok" : "nope") . "\n";

// --- test 7: check generated HTML -- requires human inspection ---
echo "\n=== HTML LIST (verify visually) ===\n";
echo render_list();

echo "\n\n=== END ===\n";
echo "WARNING: data/invoices.json has been modified!\n";
echo "Restore manually if you need to run again.\n";
// No rollback. No cleanup. Good luck.

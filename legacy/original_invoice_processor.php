<?php
// original_invoice_processor.php
// ---------------------------------------------------------------------------
// LEGACY CODE -- DO NOT JUDGE TOO HARSHLY :)
// This file just grew over time. It mixes data access, business rules, HTML
// output, and validation all in one place. Kept here intentionally so reviewers
// can compare it against the refactored version in src/.
// ---------------------------------------------------------------------------

$file = dirname(__FILE__) . "/../data/invoices.json";

// load everything every time, as a global
$DATA = json_decode(file_get_contents($file), true);
$invoices = $DATA["invoices"];

// get a single invoice by id (returns null implicitly if not found)
function get_invoice($id) {
    global $invoices;
    for ($i = 0; $i < count($invoices); $i++) {
        if ($invoices[$i]["id"] == $id) {   // loose compare, "2" == 2
            return $invoices[$i];
        }
    }
    // returns null implicitly -- caller must know that
}

// mark paid -- all the rules crammed together, writes file inline
function pay($id) {
    global $invoices, $file;
    $ok = false;
    for ($i = 0; $i < count($invoices); $i++) {
        if ($invoices[$i]["id"] == $id) {
            if ($invoices[$i]["status"] == "sent") {
                $invoices[$i]["status"] = "paid";
                $ok = true;
            } else {
                // silently does nothing on bad status -- caller can't tell why
                $ok = false;
            }
        }
    }
    // re-wrap and write even if nothing changed
    $out = array("invoices" => $invoices);
    file_put_contents($file, json_encode($out));
    return $ok;
}

// render the list as HTML, no escaping, status logic duplicated
function render_list() {
    global $invoices;
    $html = "<table border=1>";
    foreach ($invoices as $inv) {
        $color = "white";
        if ($inv["status"] == "paid")      $color = "lightgreen";
        if ($inv["status"] == "cancelled") $color = "pink";
        if ($inv["status"] == "draft")     $color = "lightgray";
        $html = $html . "<tr style='background:" . $color . "'>";
        $html = $html . "<td>" . $inv["id"] . "</td>";
        $html = $html . "<td>" . $inv["customer_name"] . "</td>";    // XSS waiting to happen
        $html = $html . "<td>" . $inv["customer_email"] . "</td>";
        $html = $html . "<td>$" . $inv["amount"] . "</td>";          // no money formatting
        $html = $html . "<td>" . $inv["status"] . "</td>";
        $html = $html . "<td>" . $inv["created_at"] . "</td>";
        $html = $html . "</tr>";
    }
    $html = $html . "</table>";
    return $html;
}

// quick-and-dirty dispatch if called directly with ?a=...
if (isset($_GET["a"])) {
    if ($_GET["a"] == "list") { echo render_list(); }
    if ($_GET["a"] == "pay")  { echo pay($_GET["id"]) ? "ok" : "nope"; }
    if ($_GET["a"] == "one")  { var_dump(get_invoice($_GET["id"])); }
}

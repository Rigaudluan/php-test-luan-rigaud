<?php
declare(strict_types=1);

// run with: php tests/InvoiceServiceTest.php

require_once __DIR__ . '/../src/InvoiceService.php';

$assertions = 0;
$failures   = 0;

function check(bool $condition, string $message): void
{
    global $assertions, $failures;
    $assertions++;
    if ($condition) {
        echo "  OK: {$message}\n";
    } else {
        $failures++;
        echo "  FAIL: {$message}\n";
    }
}

function expectException(callable $fn, string $class, string $message): void
{
    try {
        $fn();
        check(false, $message . " (expected {$class}, none thrown)");
    } catch (Throwable $e) {
        check($e instanceof $class, $message . " (got " . get_class($e) . ")");
    }
}

// each test gets its own copy so nothing bleeds between runs
function makeService(): InvoiceService
{
    $tmp = tempnam(sys_get_temp_dir(), 'inv') . '.json';
    copy(__DIR__ . '/../data/invoices.json', $tmp);
    return new InvoiceService(new InvoiceRepository($tmp));
}

echo "InvoiceServiceTest\n";
echo str_repeat('-', 40) . "\n";

$service = makeService();
check(count($service->list()) === 5, 'list() returns all 5 invoices');

$service  = makeService();
$list = $service->list();
check(
    array_key_exists('id', $list[0]) &&
    array_key_exists('customer_name', $list[0]) &&
    array_key_exists('status', $list[0]),
    'list() items have expected keys'
);

$service = makeService();
$invoice = $service->get(2);
check($invoice['customer_name'] === 'Motorola', 'get(2) returns the Motorola invoice');
check($invoice['status'] === 'sent', 'get(2) has correct status');
check($invoice['amount'] == 1540.75, 'get(2) has correct amount');

$service = makeService();
expectException(fn() => $service->get(999), InvoiceNotFoundException::class, 'get(999) throws on missing id');

$service  = makeService();
$paid = $service->markAsPaid(2);
check($paid['status'] === 'paid', 'markAsPaid(2) flips sent -> paid');
check($service->get(2)['status'] === 'paid', 'paid status is persisted');
check($service->get(1)['status'] === 'draft', 'markAsPaid(2) does not affect other invoices');

$service = makeService();
expectException(fn() => $service->markAsPaid(1), InvalidStatusTransitionException::class, 'draft cannot be paid (Nokia)');
expectException(fn() => $service->markAsPaid(3), InvalidStatusTransitionException::class, 'already paid cannot be paid again (Samsung)');
expectException(fn() => $service->markAsPaid(4), InvalidStatusTransitionException::class, 'cancelled cannot be paid (Ericsson)');

$service = makeService();
$paid = $service->markAsPaid(5);
check($paid['status'] === 'paid', 'markAsPaid(5) also works for Apple (sent)');

$service = makeService();
expectException(fn() => $service->markAsPaid(999), InvoiceNotFoundException::class, 'markAsPaid(999) throws on missing id');

echo str_repeat('-', 40) . "\n";
if ($failures === 0) {
    echo "OK ({$assertions} assertions)\n";
    exit(0);
}
echo "FAILED ({$failures} of {$assertions} assertions)\n";
exit(1);

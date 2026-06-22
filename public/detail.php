<?php
/** @var InvoiceService $invoiceService */
/** @var array|null $invoice */
/** @var string|null $error */
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice<?= isset($invoice) ? ' #' . (int) $invoice['id'] : '' ?></title>
</head>
<body>
    <a href="?action=list">&larr; Back</a>

    <?php if (!empty($error)): ?>
        <p><strong>Error:</strong> <?= e($error) ?></p>
    <?php else: ?>
        <?php if ($justPaid): ?>
            <p>Invoice marked as paid.</p>
        <?php endif; ?>

        <h1>Invoice #<?= (int) $invoice['id'] ?></h1>
        <table border="1" cellpadding="4">
            <tr><th>Customer</th><td><?= e($invoice['customer_name']) ?></td></tr>
            <tr><th>Email</th><td><?= e($invoice['customer_email']) ?></td></tr>
            <tr><th>Amount</th><td><?= e(format_money((float) $invoice['amount'])) ?></td></tr>
            <tr><th>Status</th><td><?= e($invoice['status']) ?></td></tr>
            <tr><th>Created</th><td><?= e(format_date($invoice['created_at'])) ?></td></tr>
        </table>

        <?php if ($isSent): ?>
            <p><a href="?action=pay&id=<?= (int) $invoice['id'] ?>">Mark as paid</a></p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>

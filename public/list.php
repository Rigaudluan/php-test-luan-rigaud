<?php
/** @var array $invoices */
declare(strict_types=1);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Invoices</title>
</head>

<body>
    <h1>Invoices</h1>
    <table border="1" cellpadding="4">
        <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Created</th>
            <th></th>
        </tr>
        <?php foreach ($invoices as $invoice): ?>
            <tr>
                <td><?= (int) $invoice['id'] ?></td>
                <td><?= e($invoice['customer_name']) ?></td>
                <td><?= e($invoice['customer_email']) ?></td>
                <td><?= e(format_money((float) $invoice['amount'])) ?></td>
                <td><?= e($invoice['status']) ?></td>
                <td><?= e(format_date($invoice['created_at'])) ?></td>
                <td><a href="?action=detail&id=<?= (int) $invoice['id'] ?>">View</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>
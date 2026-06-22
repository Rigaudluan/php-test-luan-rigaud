<?php
declare(strict_types=1);

final class InvoiceRepository
{
    public function __construct(private string $path)
    {
    }

    public function allInvoices(): array
    {
        $raw = file_get_contents($this->path);
        if ($raw === false) {
            throw new RuntimeException("Could not read: {$this->path}");
        }

        $data = json_decode($raw, true);
        if (!isset($data['invoices'])) {
            throw new RuntimeException('Data file is malformed.');
        }

        return $data['invoices'];
    }

    public function find(int $id): ?array
    {
        $invoices = $this->allInvoices();
        $i = array_search($id, array_column($invoices, 'id'));
        return $i !== false ? $invoices[$i] : null;
    }

    public function save(array $UpdatedInvoice): bool
    {
        $invoices = $this->allInvoices();
        $i = array_search($UpdatedInvoice['id'], array_column($invoices, 'id'));

        if ($i === false) {
            return false;
        }

        $invoices[$i] = $UpdatedInvoice;

        $json = json_encode(['invoices' => array_values($invoices)], JSON_PRETTY_PRINT);

        $tmp = $this->path . '.tmp';
        if (file_put_contents($tmp, $json) === false || !rename($tmp, $this->path)) {
            throw new RuntimeException('Failed to save changes.');
        }

        return true;
    }
}

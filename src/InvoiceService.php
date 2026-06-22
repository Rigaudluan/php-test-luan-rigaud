<?php
declare(strict_types=1);

require_once __DIR__ . '/InvoiceRepository.php';

final class InvoiceNotFoundException extends RuntimeException {}
final class InvalidStatusTransitionException extends RuntimeException {}

final class InvoiceService
{
    public function __construct(private InvoiceRepository $repository)
    {
    }

    public function list(): array
    {
        return $this->repository->allInvoices();
    }

    public function get(int $id): array
    {
        $invoice = $this->repository->find($id);
        if ($invoice === null) {
            throw new InvoiceNotFoundException("Invoice #{$id} not found.");
        }
        return $invoice;
    }

    public function markAsPaid(int $id): array
    {
        $invoice = $this->get($id);

        if ($invoice['status'] !== 'sent') {
            throw new InvalidStatusTransitionException(
                "Invoice #{$id} can't be paid, status is '{$invoice['status']}'."
            );
        }

        $invoice['status'] = 'paid';
        $this->repository->save($invoice);

        return $invoice;
    }
}

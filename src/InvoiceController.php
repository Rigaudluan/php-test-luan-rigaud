<?php
declare(strict_types=1);

final class InvoiceController
{
    public function __construct(private InvoiceService $service) {}

    public function list(): void
    {
        $invoices = $this->service->list();
        require __DIR__ . '/../public/list.php';
    }

    public function detail(): void
    {
        $id = parse_invoice_id($_GET['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            $error = 'Invalid invoice id.';
            require __DIR__ . '/../public/detail.php';
            return;
        }
        $isSent = false;
        $justPaid = isset($_GET['paid']);
        try {
            $invoice = $this->service->get($id);
            $isSent = $invoice['status'] === 'sent';
        } catch (InvoiceNotFoundException $e) {
            http_response_code(404);
            $error = $e->getMessage();
        }
        require __DIR__ . '/../public/detail.php';
    }

    public function pay(): void
    {
        $id = parse_invoice_id($_GET['id'] ?? null);
        if ($id === null) {
            http_response_code(400);
            $error = 'Invalid invoice id.';
            require __DIR__ . '/../public/detail.php';
            return;
        }
        try {
            $this->service->markAsPaid($id);
            header('Location: ?action=detail&id=' . $id . '&paid=1');
            exit;
        } catch (InvoiceNotFoundException $e) {
            http_response_code(404);
            $error = $e->getMessage();
        } catch (InvalidStatusTransitionException $e) {
            http_response_code(409);
            $error = $e->getMessage();
        }
        require __DIR__ . '/../public/detail.php';
    }
}

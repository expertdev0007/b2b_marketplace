<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceService
{
    public function generateInvoice(Order $order)
    {
        $invoice = Invoice::firstOrCreate(
            ['order_id' => $order->id],
            [
                'invoice_date' => now(),
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'total_amount' => $order->total_amount,
                'status' => 'sent',
            ]
        );

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'order' => $order,
        ]);

        $filename = "invoice_{$invoice->invoice_number}.pdf";
        $path = storage_path("app/public/invoices/{$filename}");
        
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $pdf->save($path);
        $invoice->update(['file_path' => "invoices/{$filename}"]);

        return $invoice;
    }

    public function downloadInvoice(Invoice $invoice)
    {
        if (!$invoice->file_path || !file_exists(storage_path("app/public/{$invoice->file_path}"))) {
            $this->generateInvoice($invoice->order);
            $invoice->refresh();
        }

        return response()->download(
            storage_path("app/public/{$invoice->file_path}"),
            "invoice_{$invoice->invoice_number}.pdf"
        );
    }
}




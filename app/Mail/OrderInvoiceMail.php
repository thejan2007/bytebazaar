<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $embeddedCids = [];

    public function __construct(public Order $order)
    {
        $this->order->loadMissing('items');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice #{$this->order->order_number} — ByteBazaar",
        );
    }

    public function content(): Content
    {
        $productImages = [];

        foreach ($this->order->items as $item) {
            if ($item->product_id) {
                $product = Product::find($item->product_id);
                if ($product && $product->image) {
                    $fullPath = public_path('storage/' . $product->image);
                    if (is_file($fullPath)) {
                        $productImages[$item->id] = $fullPath;
                    }
                }
            }
        }

        return new Content(
            view: 'emails.order-invoice',
            with: [
                'order' => $this->order,
                'productImages' => $productImages,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
<?php

namespace App\Services;

use App\Models\ContactMessage;

class ContactMessagePdf
{
    public function __construct(private PdfRenderer $renderer) {}

    public function render(ContactMessage $message): string
    {
        return $this->renderer->render('pdf.message', ['message' => $message]);
    }

    public function filename(ContactMessage $message): string
    {
        return "message-{$message->id}.pdf";
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ContactMessagePdf;
use App\Services\MailboxSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class MessageController extends Controller
{
    public function index(Request $request, MailboxSync $mailboxes): View
    {
        $mailboxes->refreshInBackground();

        $messages = ContactMessage::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function pdf(ContactMessage $message, ContactMessagePdf $pdf): Response
    {
        return response($pdf->render($message), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="message-'.$message->id.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', __('admin.messages.deleted'));
    }
}

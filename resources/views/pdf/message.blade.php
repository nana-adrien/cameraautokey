@php
    $messageType = $message->typeLabel();
@endphp
@extends('pdf.layout')

@section('title', 'Message '.$message->id)

@section('styles')
        body { line-height: 1.5; }
        .section { margin-bottom: 16px; }
        .kv td { padding: 4px 0; }
        .kv .k { width: 26%; }
        .body { background: #f5f6fa; border-left: 3px solid #d6262e; padding: 10px 12px; font-size: 9.8px; white-space: pre-line; }
@endsection

@section('content')
    <h1 class="title">{{ $messageType }}</h1>
    <p class="subtitle">Message reçu sur le site {{ $settings['company_name'] }}.</p>

    <table class="meta">
        <tr>
            <td><span class="label">Reçu le</span><span class="value">{{ $message->created_at->translatedFormat('d F Y à H\hi') }}</span></td>
            <td><span class="label">Nom</span><span class="value">{{ $message->name }}</span></td>
            <td><span class="label">E-mail</span><span class="value">{{ $message->email }}</span></td>
            <td><span class="label">Téléphone</span><span class="value">{{ $message->phone ?: '—' }}</span></td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">Coordonnées</div>
        <table class="kv">
            @if ($message->company)<tr><td class="k">Société</td><td class="v">{{ $message->company }}</td></tr>@endif
            @if ($message->subject)<tr><td class="k">Sujet</td><td class="v">{{ $message->subject }}</td></tr>@endif
            <tr><td class="k">Type</td><td class="v">{{ $messageType }}</td></tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Message</div>
        <div class="body">{{ $message->message }}</div>
    </div>
@endsection

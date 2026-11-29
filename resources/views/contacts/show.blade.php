@extends('layout.app')

@section('title', 'Detail Pesan')

@section('content')
    <h1 style="text-align: center;">Detail Pesan Masuk</h1>

    <div style="width: 60%; margin: 0 auto; border: 1px solid #000; padding: 20px;">
        <p><strong>Pengirim:</strong> {{ $contact->name }} ({{ $contact->email }})</p>
        <p><strong>Subjek:</strong> {{ $contact->subject ?? '(Tanpa Subjek)' }}</p>
        <p><strong>Waktu Kirim:</strong> {{ $contact->created_at->format('d M Y, H:i') }}</p>
        <p>
            <strong>Status:</strong>
            <span style="background-color: #28a745; color: white; padding: 2px 8px; border-radius: 4px; font-size: 12px;">
                Sudah dibaca
            </span>
        </p>

        <hr>
        <p><strong>Isi Pesan:</strong></p>
        <div style="background-color: #f8f9fa; padding: 15px; border: 1px solid #ddd; white-space: pre-line;">{{ $contact->message }}</div>

        <div style="margin-top: 20px;">
            <a href="{{ route('admin.contacts.index') }}" style="padding: 6px 14px; background-color: #6c757d; color: white; text-decoration: none;">
                &larr; Kembali ke Daftar Pesan
            </a>
        </div>
    </div>
@endsection
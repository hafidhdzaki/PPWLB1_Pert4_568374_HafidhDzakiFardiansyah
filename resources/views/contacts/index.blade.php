@extends('layout.app')

@section('title', 'Pesan Masuk (Messages)')

@section('content')
    <h1 style="text-align: center;">Daftar Pesan Masuk (Contacts)</h1>

    <div style="width: 80%; margin: 0 auto;">
        <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead style="background-color: #f2f2f2;">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Waktu Kirim</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $index => $contact)
                    <tr style="{{ !$contact->is_read ? 'font-weight: bold; background-color: #fffdf0;' : '' }}">
                        <td>{{ $contacts->firstItem() + $index }}</td>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject ?? '(Tanpa Subjek)' }}</td>
                        <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($contact->is_read)
                                <span style="background-color: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                    Sudah dibaca
                                </span>
                            @else
                                <span style="background-color: #dc3545; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px;">
                                    Belum dibaca
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}" style="padding: 4px 10px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;">
                                Baca Pesan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: gray;">Belum ada pesan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="text-align: center;">
            {{ $contacts->links() }}
        </div>
    </div>
@endsection
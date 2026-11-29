@extends('layout.app')

@section('title', 'Kontak')

@section('content')
    <h1 style="text-align: center;">Hubungi Saya</h1>

    <div style="width: 50%; margin: 0 auto; border: 1px solid #000; padding: 20px;">
        @if (session('success'))
            <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div style="margin-bottom: 15px;">
                <label for="name">Nama:</label><br>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required style="width: 100%; padding: 6px;">
                @error('name')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email">Email:</label><br>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required style="width: 100%; padding: 6px;">
                @error('email')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="subject">Subjek (Opsional):</label><br>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" style="width: 100%; padding: 6px;">
                @error('subject')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom: 15px;">
                <label for="message">Pesan:</label><br>
                <textarea name="message" id="message" rows="5" required style="width: 100%; padding: 6px;">{{ old('message') }}</textarea>
                @error('message')
                    <small style="color: red;">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer;">
                Kirim Pesan
            </button>
        </form>
    </div>
@endsection
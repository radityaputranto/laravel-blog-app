@extends('layouts.app')

@section('content')
    <h1>Tambah Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div>
            <label>Judul</label><br>
            <input type="text" name="title" value="{{ old('title') }}">
            @error('title')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Konten</label><br>
            <textarea name="content" rows="5">{{ old('content') }}</textarea>
            @error('content')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Simpan</button>
    </form>

    <br>

    <a href="{{ route('posts.index') }}">Kembali</a>
@endsection

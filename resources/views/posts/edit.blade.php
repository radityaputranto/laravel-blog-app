@extends('layouts.app')

@section('content')
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Judul</label><br>
            <input type="text" name="title" value="{{ old('title', $post->title) }}">

            @error('title')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Konten</label><br>
            <textarea name="content" rows="5">{{ old('content', $post->content) }}</textarea>

            @error('content')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Update</button>
    </form>

    <br>

    <a href="{{ route('posts.index') }}">Kembali</a>
@endsection

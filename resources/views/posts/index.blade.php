<!DOCTYPE html>
<html>
<head>
    <title>Daftar Post</title>
</head>
<body>
    <h1>Daftar Post</h1>
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <a href="{{ route('posts.create') }}">Tambah Post</a>

    <hr>

    @forelse ($posts as $post)
        <article>
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
            <small>Dibuat pada: {{ $post->created_at->format('d M Y') }}</small>
            <a href="{{ route('posts.edit', $post) }}">Edit</a>

            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" onclick="return confirm('Yakin ingin menghapus post ini?')">
                    Hapus
                </button>
            </form>

        </article>
        <hr>
    @empty
        <p>Belum ada post.</p>
    @endforelse
    
    {{ $posts->links() }}
</body>
</html>

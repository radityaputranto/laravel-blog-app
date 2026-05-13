<!DOCTYPE html>
<html>
<head>
    <title>Blog Admin</title>
</head>
<body>
    <nav>
        <a href="{{ route('posts.index') }}">Posts</a>
    </nav>

    <hr>

    @yield('content')
</body>
</html>

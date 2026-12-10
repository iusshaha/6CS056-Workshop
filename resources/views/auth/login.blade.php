
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>Login</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>Password</label>
        <input type="password" name="password">
        <br><br>

        <button type="submit">Login</button>

    </form>

    <br>

    <a href="/register">Create an account</a>

</body>
</html>

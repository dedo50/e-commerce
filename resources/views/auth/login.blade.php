<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CommerceCore</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <main>
        <h1>CommerceCore</h1>
        <h2>Login</h2>

        <form id="login-form" method="POST" action="/login">
    @csrf

            <div>
                <label for="email">Email</label>
                <input type="email" id="email"
                       name="email" autocomplete="email" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password"
                       name="password" autocomplete="current-password" required>
            </div>

            <button type="submit">Sign in</button>

        </form>

        <p id="message" role="status"></p>

    </main>
<script>
    const form = document.getElementById('login-form');

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        fetch('/login', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        })
            .then(response => {
            if (response.ok) {
                window.location.href = '/dashboard';
                return;
            }

            return response.json().then(data => {
                document.getElementById('message').textContent = data.message;
            });
        });
    });
</script>
</body>
</html>
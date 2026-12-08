<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | CommerceCore</title>
</head>
<body>

    <h1>CommerceCore</h1>
    <h2>Welcome, {{ auth()->user()->name }}</h2>

    <p>You are logged in successfully.</p>
    <p>But if you not logged in successgully, you will not see this page.</p>


<form method="POST" action="/logout">

    @csrf

    <button type="submit">logout</button>

</form>
</body>
</html>
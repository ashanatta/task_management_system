<!DOCTYPE html>
<html>
<head>
    <title>Account Registration Confirmation</title>
</head>
<body>
    <h2>Welcome {{ $user->name }},</h2>
    <p>Your account has been created by the administrator.</p>
    <p><strong>Here are your login credentials:</strong></p>
    <ul>
      <li>Email: {{ $user->email }}</li>
      <li>Password: {{ $plainPassword }}</li>
    </ul>
    <p>Please <a href="{{ route('login') }}">login</a> and work with your team.</p>
</body>
</html>

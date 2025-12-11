<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>

    <!-- Bootstrap 5.3.8 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">

    <!-- Bootstrap 5.3.8 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" 
            crossorigin="anonymous"></script>
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-start" style="min-height: 100vh;">
    <div class="card shadow p-4 mt-5" style="max-width: 500px; width: 100%;">

        <h1 class="fs-4 fw-bold mb-4 text-danger">Delete User</h1>

        <p class="mb-4">Are you sure you want to delete the following user?</p>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Username:</strong> {{ $user->username }}</li>
            <li class="list-group-item"><strong>Role:</strong> {{ ucfirst($user->role) }}</li>
            <li class="list-group-item"><strong>Created At:</strong> {{ date('M d, Y', strtotime($user->created_at)) }}</li>
        </ul>

        <form action="{{ url('/admin/users/delete/' . $user->userid) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger w-100">Confirm Delete</button>
        </form>

        <a href="{{ url('/admin/users') }}" class="mt-3 d-inline-block text-decoration-none">← Back to Users</a>

    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow">

                    <div class="card-header bg-warning">
                        <h3 class="mb-0">Edit User</h3>
                    </div>

                    <div class="card-body">

                        <form action="{{ url('/admin/users/update/' . $user->userid) }}" method="POST">
                            @csrf

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text"
                                       name="username"
                                       class="form-control"
                                       value="{{ $user->username }}"
                                       required>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       value="{{ $user->password }}"
                                       required>
                            </div>

                            <!-- Role Selector -->
                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="admin"        {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="supplystaff"  {{ $user->role == 'supplystaff' ? 'selected' : '' }}>Supply Staff</option>
                                    <option value="requester"    {{ $user->role == 'requester' ? 'selected' : '' }}>Requester</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-warning w-100">Update User</button>
                        </form>

                        <a href="{{ url('/admin/users') }}" class="btn btn-secondary w-100 mt-2">
                            Back to Users
                        </a>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

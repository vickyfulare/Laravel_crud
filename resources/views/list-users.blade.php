<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    {{-- ✅ Success & Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif
     
    <h2 class="text-center mb-4">Users List</h2>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <a href="{{ url('add-user') }}" class="btn btn-primary">Add User</a>
    </div>

    <div class="table-responsive shadow rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Image</th>
                    <th>Created At</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                {{-- ✅ Check if users exist before looping --}}
                @if(isset($usersList) && $usersList->count() > 0)
                    @foreach($usersList as $user)
                        <tr class="text-center">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->age }}</td>
                            <td>{{ $user->address }}</td>
                            <td>
                            <img src="{{ asset('storage/'.$user->path) }}" width="60" height="60" alt="Profile">
                            </td>
                            <td>{{ $user->created_at->format('d M Y, h:i A') }}</td>
                            <td> <a href="edit/{{$user->id}}" class="btn btn-sm btn-warning">Edit</a></td>
                            <td>
                                <a href="delete/{{$user->id}}" 
                                 class="btn btn-sm btn-danger"
                                 onclick="return confirm('Are you sure you want to delete this user?')">
                                 Delete
                        </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center text-danger">No Users Found!</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

</div>


</body>
</html>

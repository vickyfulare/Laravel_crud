<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <h1 class="text-center">CRUD Operations Using Laravel </h1>
    <h2 class="text-center mb-4 text-primary mt-5">Add New User</h2>
    <div class="container mt-5 center">
        <div class="card shadow-lg p-4 rounded-4 col-md-9">
            

            <!-- Form Start -->
            <form action="adduser" method="post" enctype="multipart/form-data">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter full name" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Enter email address" required>
                </div>

                <!-- Age -->
                <div class="mb-3">
                    <label for="age" class="form-label fw-semibold">Age</label>
                    <input type="number" name="age" id="age" class="form-control" placeholder="Enter your age" required>
                </div>

                <!-- Address -->
                <div class="mb-3">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <input type="text" name="address" id="address" class="form-control" placeholder="Enter your address" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
                </div>

                <!-- Path (File Upload) -->
                <div class="mb-3">
                    <label for="path" class="form-label fw-semibold">Profile Image</label>
                    <input type="file" name="path" id="path" class="form-control" required>
                </div>

                <!-- Submit Button -->
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary px-5 fw-semibold">Submit</button>
                </div>
            </form>
            <!-- Form End -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

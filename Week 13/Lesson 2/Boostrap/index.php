
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>

    <link rel="stylesheet" href="../vendor/bootstrap-5.3.8/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container my-4">

    <h1 class="mb-4">Student List</h1>

    <!-- Validation error example -->
    <div class="alert alert-danger" role="alert">
        Please check your input. All fields are required.
    </div>

    <!-- Alpine live filter -->
    <div x-data="{
        search: '',
        students: [
            { name: 'Naim Ampatua', email: 'naim@gmail.com' },
            { name: 'Maria Santos', email: 'maria@gmail.com' },
            { name: 'Pedro Reyes', email: 'pedro@gmail.com' },
            { name: '<b>Test</b>', email: 'test@gmail.com' }
        ]
    }">

        <input
            type="text"
            class="form-control mb-4"
            placeholder="Search student..."
            x-model="search">

        <div class="row g-3">

            <template x-for="student in students" :key="student.email">
                <div class="col-12 col-md-6 col-lg-4"
                     x-show="student.name.toLowerCase().includes(search.toLowerCase()) ||
                             student.email.toLowerCase().includes(search.toLowerCase())">

                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title" x-text="student.name"></h5>
                            <p class="card-text" x-text="student.email"></p>
                        </div>
                    </div>

                </div>
            </template>

        </div>
    </div>

</div>

<script src="../vendor/bootstrap-5.3.8/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/alpine/alpine.min.js" defer></script>

</body>
</html>

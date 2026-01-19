<!DOCTYPE html>
<html>

<head>
    <title>Student List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        nav .w-5 {
            display: none;
        }
    </style>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <h2 class="mb-4">Students List</h2>
        <div class="text-end mb-3">
               <div>@if(session('error'))
                <p style="color:red">{{ session('error') }}</p>
                @endif
            </div>
            <form action="{{ route('logout') }}" method="GET" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
            @auth
            @if(Auth::user()->role === 'admin')
            <button id="openAddModal" class="btn btn-primary">
                Add New Student
            </button>

            @endif
            @endauth
        </div>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <!-- <th width="10px">password</th> -->
                    <th>hobby</th>
                    <th>Gender</th>
                    <th>State</th>
                    <th>role</th>
                    <th width="25%">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $student)
                <tr>
                    <td style="display: flex; gap:1.6rem;">
                        <span>
                            <img src="{{ asset($student->image 
        ? 'uploads/'.$student->image 
        : 'image/no-image.png') }}" alt="" style="height: 60px;width:60px; border-radius:50%;">
                        </span>
                        {{ $student->name }}
                    </td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <!-- <td>{{ $student->password }}</td> -->
                    <td>@php
                        $phpArray = json_decode($student->hobbies, true) ?? []
                        @endphp

                        @foreach ($phpArray as $hobby)
                        {{ $hobby }}<br>
                        @endforeach
                    </td>
                    <td>{{ $student->gender }} </td>
                    <td>{{ $student->state }} </td>
                    <td>{{ $student->role }}</td>
                    <td>
                        <a href="{{ route('student.show', $student->id) }}" class="btn btn-info btn-sm">View</a>

                        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('student.destroy', $student->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this student?');">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-5">
            {{$students -> links()}}
        </div>

    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="addStudentForm" action="{{ route('student.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        @include('student.form')

                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>


            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {

            // Open modal
            $('#openAddModal').click(function() {
                $('#addModal').modal('show');
            });

            // AJAX form submit
            $('#addStudentForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('student.Add') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    success: function(response) {
                        console.log(response)
                        alert(response.message);
                        $('#addModal').modal('hide');
                        location.reload();
                    },

                    error: function(xhr) {
                        console.log(xhr.responseText);
                        alert('Validation failed. Check console.');
                    }
                });
            });

        });
    </script>

</body>

</html>
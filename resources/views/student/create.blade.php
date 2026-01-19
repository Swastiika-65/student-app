<!DOCTYPE html>
<html>

<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow p-4" style="max-width: 750px; margin:auto;">
            <h2 class="text-center mb-4">Create Student</h2>

            <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Age --}}
                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age"
                        class="form-control @error('age') is-invalid @enderror"
                        value="{{ old('age') }}">
                    @error('age') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Password (AFTER EMAIL) --}}
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="form-control">
            </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone"
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone') }}">
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Gender --}}
                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control">
                        <option value="">-- Select --</option>
                        <option value="male" {{ old('gender')=='male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                {{-- State --}}
                <div class="mb-3">
                    <label class="form-label">State</label>
                    <select name="state" class="form-control">
                        <option value="">-- Select State --</option>
                        @php
                        $states = [
                        'Andhra Pradesh','Bihar','Delhi','Gujarat',
                        'Karnataka','Maharashtra','Rajasthan',
                        'Tamil Nadu','Uttar Pradesh','West Bengal'
                        ];
                        @endphp
                        @foreach($states as $state)
                        <option value="{{ $state }}" {{ old('state')==$state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Hobbies --}}
                <div class="mb-3">
                    <label class="form-label">Hobbies</label><br>
                    <input type="checkbox" name="hobbies[]" value="Reading"
                        {{ in_array('Reading', old('hobbies', [])) ? 'checked' : '' }}> Reading
                    <input type="checkbox" name="hobbies[]" value="Music"
                        {{ in_array('Music', old('hobbies', [])) ? 'checked' : '' }}> Music
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label class="form-label">Role</label><br>
                    <input type="radio" name="role" value="user"
                        {{ old('role','user')=='user' ? 'checked' : '' }}> User
                    <input type="radio" name="role" value="admin"
                        {{ old('role')=='admin' ? 'checked' : '' }}> Admin
                </div>

                <hr>
                <h5>Education Details</h5>

                <div id="education-wrapper">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" name="course[]" class="form-control" placeholder="Course">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="stream[]" class="form-control" placeholder="Stream">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="year[]" class="form-control" placeholder="Year">
                        </div>
                    </div>
                </div>

                {{-- Add More Education --}}
                <button type="button" class="btn btn-secondary mb-3" onclick="addEducation()">
                    + Add More Education
                </button>

                {{-- Profile Image (LAST FIELD) --}}
                <div class="mb-3">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="image"
                        class="form-control @error('image') is-invalid @enderror">
                    @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-success w-100">
                    Save Student
                </button>

            </form>
        </div>
    </div>

    {{-- JS --}}
    <script>
        function addEducation() {
            let html = `
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="course[]" class="form-control" placeholder="Course">
            </div>
            <div class="col-md-4">
                <input type="text" name="stream[]" class="form-control" placeholder="Stream">
            </div>
            <div class="col-md-4">
                <input type="text" name="year[]" class="form-control" placeholder="Year">
            </div>
        </div>`;
            document.getElementById('education-wrapper').insertAdjacentHTML('beforeend', html);
        }
    </script>

</body>

</html>


</body>

</html>
@csrf

<div class="mb-3">
    <label class="form-label">Name</label>
    <input
        type="text"
        name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name') }}">
    @error('name')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Age</label>
    <input
        type="number"
        name="age"
        class="form-control @error('age') is-invalid @enderror"
        value="{{ old('age') }}">
    @error('age')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input
        type="email"
        name="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email') }}">
    @error('email')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Phone Number</label>
    <input
        type="text"
        name="phone"
        class="form-control @error('phone') is-invalid @enderror"
        value="{{ old('phone') }}">
    @error('phone')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="mb-3">
    <label class=" form-label">password</label>
    <input
        type="password"
        name="password"
        class="form-control @error('password') is-invalid @enderror">
    @error('password')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="mb-3">
    <label class=" form-label"> confirm password</label>
    <input
        type="password"
        name="password_confirmation"
        class="form-control @error('confirm password') is-invalid @enderror">
    @error('confirm password')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="mb-3">
    <label>Hobbies</label><br>

    <input type="checkbox" name="hobbies[]" value="reading"> Reading
    <input type="checkbox" name="hobbies[]" value="sports"> Sports
    <input type="checkbox" name="hobbies[]" value="music"> Music

    @error('hobbies')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class=" form-label"> Gender</label>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="gender" value="Female" id="flexRadioDefault1">
        <label class="form-check-label" for="flexRadioDefault1">
            Female
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="gender" value="Male" id="flexRadioDefault2" checked>
        <label class="form-check-label" for="flexRadioDefault2">
            Male
        </label>
    </div>
</div>
<div class="mb-3">
    <label>State</label>
    <select name="state" class="form-control">
        <option value="">-- Select State --</option>
        <option value="Odisha">Odisha</option>
        <option value="West Bengal">West Bengal</option>
        <option value="Delhi">Delhi</option>
        <option value="Karnataka">Karnataka</option>
    </select>
    @error('state')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="mb-3">
    <label class=" form-label"> Image</label>
    <input
        type="file"
        name="image"
        class="form-control @error('image') is-invalid @enderror">
    @error('image')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="mb-3">
    <label class=" form-label"> role</label>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="role" value="user" id="flexRadioDefault1">
        <label class="form-check-label" for="flexRadioDefault1">
            user
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="role" value="admin" id="flexRadioDefault2" checked>
        <label class="form-check-label" for="flexRadioDefault2">
            admin
        </label>
    </div>
    <h5 class="mb-3">Education Details</h5>

<div id="education-container">
    <div class="row mb-3 education-row">
        <div class="col-md-4">
            <input type="text" name="course[]" class="form-control" placeholder="Course">
        </div>

        <div class="col-md-4">
            <input type="text" name="stream[]" class="form-control" placeholder="Stream">
        </div>

        <div class="col-md-3">
            <input type="text" name="year[]" class="form-control" placeholder="Year">
        </div>

        <div class="col-md-1">
            <button type="button" class="btn btn-danger remove-education">✕</button>
        </div>
    </div>
</div>

<button type="button" class="btn btn-primary" id="add-education">
    Add Education
</button>

    <script>
        const container = document.getElementById('education-container');
        const addBtn = document.getElementById('add-education');

        addBtn.addEventListener('click', () => {
            const newRow = container.querySelector('.education-row').cloneNode(true);
            // Clear input values
            newRow.querySelectorAll('input').forEach(input => input.value = '');
            container.appendChild(newRow);
        });

        // Event delegation for remove button
        container.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-education')) {
                const rows = container.querySelectorAll('.education-row');
                if (rows.length > 1) { // Keep at least 1 row
                    e.target.closest('.education-row').remove();
                }
            }
        });
    </script>
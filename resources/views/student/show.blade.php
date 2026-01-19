<h3>{{ $student->name }}</h3>

<img src="{{ asset(
    $student->image?->image
    ? 'uploads/'.$student->image->image
    : 'image/no-image.png'
) }}" width="120" class="rounded-circle mb-3">

<p><strong>Email:</strong> {{ $student->email }}</p>
<p><strong>Phone:</strong> {{ $student->phone }}</p>
<p><strong>Gender:</strong> {{ $student->gender }}</p>
<p><strong>State:</strong> {{ $student->state }}</p>

<hr>

<h4>Education Details</h4>

@forelse($student->educations as $edu)
<div class="border p-2 mb-2">
    <table>
        <thead>
            <tr>
                <th>course</th>
                <th>stream</th>
                <th>year</th>
            </tr>
        </thead>
        <tbody>
            <td>{{ $edu->course}}</td>
            <td>{{ $edu->stream }}</td>
            <td>{{ $edu->year }}</td>
        </tbody>
    </table>


</div>
@empty
@endforelse
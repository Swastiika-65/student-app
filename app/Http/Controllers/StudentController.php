<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Educations;
use App\Rules\Uppercase;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
        if (Auth::user()->role == 'admin') {
            // Admin → show all studentsUser
            $students = DB::table('users')
                ->leftJoin('student_images', 'users.id', '=', 'student_images.user_id')
                ->select('users.*', 'student_images.image')
                ->orderBy('users.created_at', 'desc')
                ->paginate(4);
        } else {
            // User → show only their own record
            $students = DB::table('users')  // Use DB query like admin
                ->leftJoin('student_images', 'users.id', '=', 'student_images.user_id')
                ->select('users.*', 'student_images.image')
                ->where('users.id', Auth::id())
                ->orderBy('users.created_at', 'desc')
                ->paginate(1);
        }
        return view('student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //  dd($request->image->extension());


        $request->validate([
            'name' => ['required', 'alpha', new Uppercase],
            'age' => 'required|integer',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|integer',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
            'image' => 'required|mimes:jpg,png,jpeg,webp|max:2048',
            'role'  => 'required',
        ]);

        // $imageName = time() . '.' . $request->image->extension();
        // $request->image->move(public_path('uploads'), $imageName);
        // if ($request->hasFile('image')) {
        // } else {
        //     $imageName = null;
        // }
        $student = User::create([
            'name' => $request->name,
            'age' => $request->age,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'gender' => $request->gender,
            'hobbies' => json_encode($request->hobbies),  // convert array to JSON
            'state' => $request->state,
            'role'  => $request->role,
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);

        $studentId = $student->id;

        StudentImage::create([
            'user_id' => $studentId,
            'image'  => $imageName,

        ]);
        if ($request->course) {
            foreach ($request->course as $key => $course) {
                Educations::create([
                    'user_id' => $student->id,
                    'course'  => $course,
                    'stream'  => $request->stream[$key],
                    'year'    => $request->year[$key],
                ]);
            }
        }

        return  redirect('/login')->with('success', 'Registration Successful! Please Login.');
    }
    public function Add(Request $request)
    {
        $request->validate([
            'name' => 'required|alpha',
            'age' => 'required|integer',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|integer',
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
            'image' => 'required|mimes:jpg,png,jpeg,webp|max:2048',
            'role'  => 'required'
        ]);

        // $imageName = time() . '.' . $request->image->extension();
        // $request->image->move(public_path('uploads'), $imageName);
        // if ($request->hasFile('image')) {
        // } else {
        //     $imageName = null;
        // }
        $student = User::create([
            'name' => $request->name,
            'age' => $request->age,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => bcrypt($request->password),
            'gender' => $request->gender,
            'hobbies' => json_encode($request->hobbies),  // convert array to JSON
            'state' => $request->state,
            'role'  => $request->role,
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);

        $studentId = $student->id;

        StudentImage::create([
            'user_id' => $studentId,
            'image'  => $imageName,

        ]);
        if ($request->course) {
            foreach ($request->course as $key => $course) {
                Educations::create([
                    'user_id' => $student->id,
                    'course'  => $course,
                    'stream'  => $request->stream[$key],
                    'year'    => $request->year[$key],
                ]);
            }
        }

        return response()->json([
            'message' => 'Student added successfully'
        ]);
    }


    public function show($id)
    {
        $student = User::with(['educations', 'image'])->findOrFail($id);
        return view('student.show', compact('student'));
    }


    // ✔ CORRECT — Route Model Binding
    public function edit(User $student)
    {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $validated = $request->validate([
            'name'    => 'required|string',
            'age'     => 'required|integer',
            'email'   => 'required|email|unique:users,email,' . $student->id,
            'phone'   => 'required',


        ]);

        // Convert hobbies array to string (or json)
        // $validated['hobbies'] = json_encode($validated['hobbies']);
        // OR: implode(',', $validated['hobbies']);

        $student->update($validated);


        return redirect()->route('student.index')
            ->with('success', 'Student updated successfully!');
    }


    public function destroy($id)
    {
        $student = User::find($id);
        $student->delete();

        return redirect()->route('student.index')
            ->with('success', 'Student deleted successfully!');
    }

    public function accounts(Request $request)
    {
        // Middleware will check age before reaching this method
        return view('student.accounts'); // create this blade file
    }
}

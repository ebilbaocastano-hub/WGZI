<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $students = Student::all();

        // Ikasle guztiak izenaren arabera ordenatu.
        // $students = Student::orderBy('name')->get();

        // Ikasle guztiak udalerriaren arabera ordenatu, eta izenaren arabera bigarren mailan.
        // $students = Student::orderBy('city')->orderBy('name', 'desc')->get();

        // Bilboko ikasleak eskuratu.
        // $students = Student::where('city', 'Bilbo')->get();

        // Bilboko edo Basauriko ikasleak eskuratu.
        // $students = Student::where('city', 'Bilbo')
        //     ->orWhere('city', 'Basauri')
        //     ->get();

        // 10 ikasle orrialde bakoitzeko
        $students = Student::orderBy('name')->paginate(10);

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Student::create([
        //     'name' => $request->input('name'),
        //     'email' => $request->input('email'),
        //     'birth_date' => $request->input('birth_date'),
        //     'city' => $request->input('city'),
        // ]);

        //Student::create($request->all());

        $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:students,email'],
        'birth_date' => ['required', 'date'],
        'city' => ['required', 'string', 'max:100'],
    ]);

    Student::create($validated);

        return redirect()->route('students.index')->with('status', 'Ikaslea gorde da.');
    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     $student = Student::find($id);

    //     return view('students.show', compact('student'));
    // }

    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        // Array parametro guztiekin
        // $student->update([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'birth_date' => $request->birth_date,
        //     'city' => $request->city,
        // ]);

        // Edo request osoa pasatuz
        // $student->update($request->all());

        $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('students', 'email')->ignore($student),
        ],
        'birth_date' => ['required', 'date'],
        'city' => ['required', 'string', 'max:100'],
    ]);

    $student->update($validated);

        return to_route('students.show', $student)->with('status', 'Ikaslea gorde da.');
    }

    /**
     * Show the form for deleting the specified resource. Is an advisory page to confirm the deletion of a student.
     */
    public function delete(Student $student)
    {
        return view('students.delete', compact('student'));
    }
    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Student $student)
    {
        $student->delete();

        return to_route('students.index')->with('status', 'Ikaslea ezabatu da.');
    }
}

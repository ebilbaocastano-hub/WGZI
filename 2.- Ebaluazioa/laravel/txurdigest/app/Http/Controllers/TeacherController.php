<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::orderBy('name')->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
        public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:255', 'unique:teachers,email'],
        
    ]);
        Teacher::create($validated);

        return redirect()->route('teachers.index')->with('status', 'Irakaslea gorde da.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Teacher $teacher)
    {
        // Array parametro guztiekin
        // $teacher->update([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'birth_date' => $request->birth_date,
        //     'city' => $request->city,
        // ]);

        // Edo request osoa pasatuz
        // $teacher->update($request->all());

        $validated = $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('teachers', 'email')->ignore($teacher->id),
        ],
        
    ]);

    $teacher->update($validated);

        return to_route('teachers.show', $teacher)->with('status', 'Irakaslea gorde da.');
    }

    /**
     * Show the form for deleting the specified resource. Is an advisory page to confirm the deletion of a student.
     */
    public function delete(Teacher $teacher)
    {
        return view('teachers.delete', compact('teacher'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return to_route('teachers.index')->with('status', 'Irakaslea ezabatu da.');
    }
}

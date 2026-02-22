<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;
use App\Student;
use App\Classes;

use App\DataTables\UsersDataTable;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $students = Student::paginate(10);
        return view('student.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $classes = Classes::all();
        return view('student.create', compact('classes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //

        // $validated = $request->validate([
        //     'username' => 'required',
        //     'email' => 'required|email|unique:student,email',
        //     'age' => 'required',
        //     'phone_number' => 'required|unique:student,phone_number',
        //     'picture' => 'nullable',
        // ], [
        //     'username.required' => 'Nama wajib diisi.',
        //     'email.required' => 'Email wajib diisi.',
        //     'age.required' => 'Umur wajib diisi.',
        //     'phone_number.required' => 'Nomor telepon wajib diisi.',
        // ]);

        // Student::create($validated);


        // return redirect()->route('student.index')->with('success', 'Student Created successfully');

        // dibawah adalah hasil dari modifikasi AI setelah saya perbarui 2 tab pada view (student.create).
        $validated = $request->validate([
            'username'      => 'required',
            'email'         => 'required|email|unique:student,email',
            'age'           => 'required|numeric',
            'phone_number'  => 'required|unique:student,phone_number',
            'picture'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'class_id'      => 'required|array',
            'class_id.*'    => 'distinct'
        ], [
            'username.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'age.required' => 'Umur wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'class_id.required' => 'Minimal pilih 1 kelas.',
        ]);

        if ($request->hasFile('picture')) {
            $path = $request->file('picture')->store('students', 'public');
            $validated['picture'] = $path;
        }

        $student = Student::create([
            'username'     => $validated['username'],
            'email'        => $validated['email'],
            'age'          => $validated['age'],
            'phone_number' => $validated['phone_number'],
            'picture'      => $validated['picture'] ?? null,
        ]);

        foreach ($validated['class_id'] as $classId) {

            $class = Classes::find($classId);

            $student->classes()->attach($classId, [
                'major' => $class->major,
                'created_date' => now(),
                'modified_date' => now(),
            ]);
        }

        return redirect()
            ->route('student.index')
            ->with('success', 'Student Created successfully');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $student = Student::with('classes')->findOrFail($id);
        $classes = Classes::all();

        return view('student.update', compact('student', 'classes'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $validated = $request->validate([
            'username' => 'required',
            'email' => 'required|email|unique:student,email,' . $id,
            'age' => 'required',
            'phone_number' => 'required|unique:student,phone_number,' . $id,
            'picture' => 'nullable',
            'class_id' => 'required|array'
        ], [
            'username.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'age.required' => 'Umur wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'class_id' => 'required|array'
        ]);

        $student = Student::where('id', $id)->first();
        $student->update($validated);

        $syncData = [];

        foreach ($request->class_id as $classId) {
            $class = Classes::find($classId);

            $syncData[$classId] = [
                'major' => $class->major,
                'modified_date' => now(),
            ];
        }

        $student->classes()->sync($syncData);

        return redirect()->route('student.index')->with('success', 'Data have Successfully Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        // $ids = $request->id;

        // $ids = $id ? [$id] : $request->ids;


        $students = Student::where('id', $id)->delete();
        return redirect()->route('student.index')->with('success', 'Data student berhasil dihapus');
    }

    public function deleteAllSelected (Request $request) {
        $ids = $request->ids;
        Student::whereIn('id', $ids)->delete();

        // return redirect()->route('student.index')->with('success', 'Student have been deleted');
        return response()->json(['success' => "Data berhasil dihapus"]);
    }
}

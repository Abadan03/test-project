<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Student;
use App\Classes;

class StudentController extends Controller
{
    //

    public function GETStudent(Request $request) {

        // $students = Student::all();
        // $classes = Classes::all();

        // return response()->json([
        //     'status' => 200,
        //     'data' => [$students, $classes]
        // ], 200);

        try {

            $classFilter = $request->query('class');

            $students = Student::with('classes');

            if ($classFilter && $classFilter !== 'all') {
                $students->whereHas('classes', function ($q) use ($classFilter) {
                    $q->where('class.id', $classFilter);
                });
            }

            $students = $students->get();

            if ($students->isEmpty()) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Data not found'
                ], 404);
            }

            $data = $students->map(function ($student) {

                return [
                    'id' => $student->id,
                    'name' => $student->username,
                    'age' => $student->age,
                    'phone_number' => $student->phone_number,
                    'email' => $student->email,
                    'picture' => $student->picture 
                        ? url('storage/'.$student->picture) 
                        : null,
                    'class' => $student->classes->map(function ($class) {
                        return [
                            'id' => $class->id,
                            'title' => $class->name,
                            'major' => $class->pivot->major
                        ];
                    })
                ];
            });

            return response()->json([
                'status' => 200,
                'data' => $data
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error'
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {

            $request->validate([
                'name' => 'required',
                'age' => 'required|numeric',
                'phone_number' => 'required|unique:student,phone_number',
                'email' => 'required|email|unique:student,email',
                'class_id' => 'required|array'
            ]);

            // Upload picture (optional)
            $picturePath = null;

            if ($request->hasFile('picture')) {
                $file = $request->file('picture');
                $picturePath = $file->store('students', 'public');
            }

            // Create student
            $student = Student::create([
                'username' => $request->name,
                'age' => $request->age,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'picture' => $picturePath
            ]);

            // Attach class
            foreach ($request->class_id as $classId) {

                $class = Classes::find($classId);

                if (!$class) {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Class not found'
                    ], 404);
                }

                $student->classes()->attach($classId, [
                    'major' => $class->major,
                    'created_date' => now(),
                    'modified_date' => now()
                ]);
            }

            $student->load('classes');

            // Format response
            $data = [
                [
                    'id' => $student->id,
                    'name' => $student->username,
                    'age' => $student->age,
                    'phone_number' => $student->phone_number,
                    'email' => $student->email,
                    'picture' => $student->picture 
                        ? url('storage/'.$student->picture) 
                        : null,
                    'class' => $student->classes->map(function ($class) {
                        return [
                            'id' => $class->id,
                            'title' => $class->name,
                            'major' => $class->pivot->major
                        ];
                    })
                ]
            ];

            return response()->json([
                'status' => 201,
                'data' => $data
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([
                'status' => 400,
                'message' => $e->errors()
            ], 400);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'message' => 'Internal Server Error'
            ], 500);
        }
    }
}

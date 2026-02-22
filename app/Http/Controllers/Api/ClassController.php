<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Classes;

use Illuminate\Support\Facades\Validator;

class ClassController extends Controller
{
//

public function index()
{
    $classes = Classes::paginate(10);

    return response()->json([
        'status' => 200,
        'data' => $classes
    ], 200);
}

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required',
        'major' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'message' => $validator->errors()
        ], 400);
    }

    $class = Classes::create([
        'name' => $request->name,
        'major' => $request->major
    ]);

    return response()->json([
        'status' => 201,
        'data' => $class
    ], 201);
}

public function update(Request $request, $id)
{
    $class = Classes::findOrFail($id);

    $class->update([
        'name' => $request->name,
        'major' => $request->major
    ]);

    return response()->json([
        'status' => 200,
        'data' => $class
    ]);
}

public function destroy($id)
{
    $class = Classes::findOrFail($id);
    $class->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Deleted successfully'
    ]);
}



}

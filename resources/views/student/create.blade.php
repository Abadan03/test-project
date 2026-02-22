@extends('layouts.app')

@section('content')

<div class=" d-flex justify-content-start align-items-center py-3 border-3 border-bottom rounded-3">
  <div class="border-bottom row ">
    <h4 class="col">Hello, </h4>
    @if (Auth()->user())
        <h4 class="col text-start">
        {{ Auth()->user()->username }}
        </h4>
    @endif
  </div>
</div>
@include('layouts.flash-message')

<div class="py-4">
  <h2 class="fw-bold">Module Student</h2>
  <h4 class="fw-semibold mb-4">Create Student</h4>
</div>


<div class="container-fluid bg-white">
    {{-- <form method="POST" action="{{ route('student.store') }}" class="d-block row">
        @csrf
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="John Doe Example..">
            @error('username')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="exampleFormControlInput1">Email address</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com">
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="age">Age</label>
            <input type="number" min="0" max="50"  class="form-control" id="age" name="age" placeholder="18 ...">
            @error('age')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="phone_number">Phone Number</label>
            <input type="number" min="0" maxlength="13" class="form-control" id="phone_number" name="phone_number" placeholder="085xx">
            @error('phone_number')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="picture">Upload Picture</label>
            <input type="file" name="picture" id="picture" >
        </div>

        <div class="col gap-4">
            <button type="submit" class="btn btn-primary justify-content-end col-sm my-3">
                Create Student
            </button>

            <a href="{{ route('student.index') }}" class="btn bg-secondary text-white col-sm">
                Cancel
            </a>
        </div>

    </form> --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('student.store') }}" enctype="multipart/form-data">
        @csrf

        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#general">
                    General Info
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#assign">
                    Assign Class
                </a>
            </li>
        </ul>

        <div class="tab-content mt-3">

            <!-- TAB 1 -->
            <div id="general" class="tab-pane fade show active">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" name="username" placeholder="John Doe..">
                    @error('username')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" required placeholder="name@example.com">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Age</label>
                    <input type="number" class="form-control" min="0" name="age" required placeholder="18...">
                    @error('age')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" class="form-control" name="phone_number" required placeholder="085xx">
                    @error('phone_number')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Upload Picture</label>
                    <input type="file" name="picture">
                </div>
            </div>

            <!-- TAB 2 -->
            <div id="assign" class="tab-pane fade">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Title</th>
                            <th>Major</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $class)
                        <tr>
                            <td>
                                <input type="checkbox"
                                    name="class_id[]"
                                    value="{{ $class->id }}">
                            </td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->major }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        <!-- SUBMIT BUTTON -->
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">
                Create Student
            </button>

            <a href="{{ route('student.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
  </div>
</div>

@endsection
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
  <h2 class="fw-bold">Module Class</h2>
  <h4 class="fw-semibold mb-4">List Class</h4>
</div>

<div class="d-flex justify-content-end align-middle">
    <a href="{{ route('class.create') }}" class="btn btn-primary" >Create a new Classes</a>
</div>

{{-- content --}}
<div class="table-responsive container">
    <table class="table table-hover col">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tittle</th>
                <th>Major</th>
                <th>Actions</th>
            </tr>
            @forelse ($classes as $index => $class)
                <tr id="valueSeperate">
                    <td>
                        {{ $class->id }}
                    </td>
                    <td>
                        {{ $class->name }}
                    </td>
                    <td>
                        {{ $class->major }}
                    </td>
                
                    <td class="d-flex">
                        <a href="{{ route('class.edit', $class->id) }}" class="btn btn-primary mr-2"> 
                            Edit
                        </a>
                        <form method="POST" action="{{ route('class.destroy', $class->id) }}" class=" text-white">
                            @csrf
                            @method('DELETE')
                            <button 
                            type="submit" class="btn btn-danger" style="">
                                <span class="text-white">Hapus</span>
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data tersedia.</td>
                </tr>
            @endforelse

        </thead>
        <tbody>
            

        </tbody>
    </table>

    <div class="mt-3 justify-content-end row">
        {{-- {{ $students->links() }} --}}
    </div>
</div>




@endsection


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
  <h4 class="fw-semibold mb-4">List Student</h4>
</div>

<div class="d-flex justify-content-between align-middle">
    <a href="#" class="btn btn-danger" id="deleteAllSelectedRecord">Delete All Selected</a>
    <a href="{{ route('student.create') }}" class="btn btn-primary" >Create a new Student</a>
</div>


{{-- Tables --}}
<div class="table-responsive container">
    <table class="table table-hover col">
        <thead>
            <tr>
                <th>
                    <input type="checkbox" name="" id="select_all_ids" />
                </th>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Age</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $s)
            <tr id="studend_ids{{ $s->id }}">
                <td>
                    <input type="checkbox" name="ids" id="" class="checkbox_ids" value="{{ $s->id }}"/>
                </td>
                <td>{{ $s->id ?? '' }}</td>
                <td>{{ $s->username ?? '' }}</td>
                <td>{{ $s->email ?? '' }}</td>
                <td>{{ $s->age ?? '' }}</td>
                <td>{{ $s->phone_number ?? '' }}</td>
                <td class="d-flex w-100">
                    <a href="{{ route('student.edit', $s->id) }}" class="btn btn-primary mr-2 ">
                        <span>Edit</span>
                    </a>
                    <form method="POST" action="{{ route('student.destroy', $s->id) }}" class="d-flex">
                        @csrf
                        @method('DELETE')
                        <button 
                        type="submit" style="" class='btn btn-danger'>
                            <span>Hapus</span>
                        </button>
                    </form>
                    
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data tersedia.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3 justify-content-end row">
        {{ $students->links() }}
    </div>
</div>

@endsection


@push('scripts')
<script>
    $(document).ready(function() {
        $('#select_all_ids').click(function() {
            $('.checkbox_ids').prop('checked', $(this).prop('checked'));
        })


        $('#deleteAllSelectedRecord').click(function(e) {
            e.preventDefault();

            var all_ids = [];

            $('input:checkbox[name=ids]:checked').each(function() {
                all_ids.push($(this).val());
            });

            $.ajax({
                url: "{{ route('stud.multidelete') }}",
                type: "DELETE",
                data: {
                    ids: all_ids,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    $.each(all_ids, function(key, value) {
                        $('#studend_ids'+ value).remove();
                    })
                }
            })
        })
    })
</script>
@endpush
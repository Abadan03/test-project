@extends('layouts.app')

@section('content')

<div class="py-4">
    <h2 class="fw-bold">Edit Class</h2>
</div>

<div class="container-fluid">
    <form id="editForm" class="container">
        @csrf

        <div class="row">
            <div class="form-group mb-3 col">
                <label>Title</label>
                <input type="text" 
                    class="form-control" 
                    id="name" 
                    value="{{ $class->name }}" 
                    required>
            </div>

            <div class="form-group mb-3 col">
                <label>Major</label>
                <select class="form-control" id="major" required>
                    <option value="{{ $class->major }}" selected>
                        {{ $class->major }}
                    </option>
                </select>
            </div>
        </div>


        <div class="row mt-5 justify-content-end">
            <button type="submit" class="btn btn-primary col-2 mr-4">
                Update
            </button>

            <a href="{{ route('class.index') }}" class="btn btn-secondary col-2">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection

@push('scripts')
<script>

const classId = {{ $class->id }};

// Populate major from external API
fetch('https://www.eannov8.com/career/case/getMajor.json')
.then(res => res.json())
.then(result => {
    if(result.status === 200) {
        const select = document.getElementById('major');
        select.innerHTML = '';

        result.data.forEach(item => {
            select.innerHTML += `
                <option value="${item.name}"
                ${item.name === "{{ $class->major }}" ? 'selected' : ''}>
                ${item.name}
                </option>
            `;
        });
    }
});

// Submit update
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();

    fetch(`/api/mobile/class/update/${classId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            name: document.getElementById('name').value,
            major: document.getElementById('major').value
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 200) {
            alert('Updated successfully');
            window.location.href = "{{ route('class.index') }}";
        } else {
            alert('Update failed');
        }
    })
    .catch(err => console.error(err));
});

</script>
@endpush
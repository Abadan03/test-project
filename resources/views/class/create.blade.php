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
  <h2 class="fw-bold">Module Classes</h2>
  <h4 class="fw-semibold mb-4">Create Classes</h4>
</div>

<div class="container-fluid bg-white">
    <form id="classForm" class="d-block row">
        @csrf
        <div class="form-group">
            <label for="name">Title</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Nama Kelas.." required>
        </div>
        <div class="form-group mb-3" >
            <label for="major">Major</label>
            <select class="custom-select" id="inputGroupSelect01" name="major" required>
                    <option disabled selected>Choose...</option>
            </select>

        </div>

        <div class="col gap-4">
            <button type="submit" class="btn btn-primary justify-content-end col-sm my-3">
                Create Classes
            </button>

            <a href="{{ route('class.index') }}" class="btn bg-secondary text-white col-sm">
                Cancel
            </a>
        </div>

    </form>
  </div>
</div>

@endsection


@push('scripts')

<script>

    fetch('https://www.eannov8.com/career/case/getMajor.json')
    .then(res => res.json())
    .then(result => {
        // console.log(JSON.stringify(result))
        if(result.status === 200) {
            const inputGroup = document.getElementById('inputGroupSelect01');
            inputGroup.innerHTML = '';

            result.data.forEach(item => {
                inputGroup.innerHTML += `
                    <option value="${item.name}">${item.name}</option>
                `;
            });
        }
        
        
    });

    document.getElementById('classForm').addEventListener('submit', function(e){
    e.preventDefault();

    const name = document.getElementById('name').value;
    const major = document.getElementById('inputGroupSelect01').value;

    fetch('/api/mobile/class/insert', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        
        body: JSON.stringify({
            name: name,
            major: major
        })
    })
    .then(res => res.json())
    .then(response => {
        console.log(JSON.stringify(response))
        if(response.status === 201){
            alert('Class Created Successfully');
            window.location.href = '/class';
        }
    })
    .catch(error => {
        console.error(error);
    });
});

</script>

@endpush
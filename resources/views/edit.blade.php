<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="text-center font-family-sans-serif text-decoration-underline" >
        <h1> EDIT/UPDATE THE STUDENT DETAILS</h1>
    </div>
    
    <div class="card shadow mt-4 border rounded" style="width: 400px; justify-self: center;" >
        <form action="{{ route('update', $student->id ) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3 mt-3 ml-3 mr-3 p-2">
                <label for="" class="fw-bold">Name</label><br>
                <input type="text" class="form-control form-control border border-danger rounded w" name="name" value="{{ $student->name }}" >
            </div>
            <div class="form-group mb-3 mt-3 ml-3 mr-3 p-2"> 
                <label class="fw-bold">Email</label><br>
                <input type="email" class="form-control border border-danger rounded" name="email" value="{{ $student->email }}"> 
            </div>
            <div class="form-group mb-3 mt-3 ml-3 mr-3 p-2">
                <label class="fw-bold">Student Number</label><br>
                <input type="number" class="form-control border border-danger rounded" name="student_number" value="{{ $student->student_number }}">
             </div>
             <button type="submit" class="btn btn-success m-3 ">Edit Details</button>
        </form>

        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error )
            <li>{{ $error }}</li>
            
            @endforeach
        </ul>
        
        @endif

    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="card shadow p-3 mt-4 bg-white rounded">
        <div class="text-center text-primary">
            <h1>Students information</h1>
        </div>
    </div>
    <div class="card bg-light shadow p-3 mt-3  bg-secondary rounded wd-50 mx-auto" style="width: 400px;">
        <div class="card-head text-center">
            <div class="card-img-top">
                <img src="banner.jpg" style="width: 350px ; height: 300px;" alt="">
            </div>
            <h3 class="text-success">Get The To know More</h3>
            <p>Lorem ipsum dolor si ipsum ipsam delectus explicabo impedit neque nisi voluptates <br>veniam, reprehenderit dolorem quam atque unde quisquam iusto totam?</p>
        </div>

    </div>
    <a href="create" class="btn btn-success  mt-4 mb-4  d-block  mx-auto" style="width: 500px;">ADD</a>
    
    <div class="card mt-3 card-align-middle mr-4">
        <table class="table table-dark table-hover table-align-middle text-center">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">NAME</th>
                    <th scope="col">EMAIL</th>
                    <th scope="col">STUDENT NUMBER</th>
                    <th scope="col">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->student_number }}</td>
                    <td>
                        <a href="{{ route('edit', $student->id) }}" class="btn btn-outline-success">Edit</a>
                        <a href="" class="btn btn-outline-success">View</a>
                        
                    </td>
                    <td>
                        <form action="{{ route('delete',$student->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                
            </tbody>
        </table>
    </div>
</body>
</html>
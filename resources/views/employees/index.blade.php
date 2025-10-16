<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Index</title>
</head>
<body>
    <h1>Employee Information</h1>
    <div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($employees as $employees)
                    <tr>
                        <td>{{$employees->id}}</td>
                        <td>{{$employees->name}}</td>
                        <td>{{$employees->age}}</td>
                        <td>{{$employees->position}}</td>
                        <td>{{$employees->salary}}</td>
                    </tr>
                    
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
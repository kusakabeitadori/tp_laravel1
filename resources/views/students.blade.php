<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
</head>
<body>
     <table>
          <thead>
               <tr>
                    <th>First_name</th>
                    <th>Last_name</th>
                    <th>Age</th>
               </tr>
          </thead>
          <tbody>
               @foreach ($students as $student)
                    <tr>
                         <td>{{ $student['first_name'] }}</td>
                         <td>{{ $student['last_name'] }}</td>
                         <td>{{ $student['age'] }}</td>
                    </tr>
               @endforeach
          </tbody>
     </table>
     
</body>
</html>
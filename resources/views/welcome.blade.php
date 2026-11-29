<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
      @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CRUD Students</title>
</head>

<body>
<table>
    <thead class="round bg-slate-900">
  <tr>
    <th class="px-9 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">ID</th>
    <th class="px-9 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Name</th>
    <th class="px-9 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Age</th>
    <th class="px-9 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">Class</th>
  </tr>
</thead>
<tbody>
      @foreach ($all as $al)
        
  <tr>
    <td class="px-9 py-4 text-left text-lg text-slate-900">{{$al->id}}</td>
    <td class="px-9 py-4 text-left text-lg text-slate-900">{{$al->name}}</td>
    <td class="px-9 py-4 text-left text-lg text-slate-900">{{$al->age}}</td>
    <td class="px-9 py-4 text-left text-lg text-slate-900">{{$al->class}}</td>
  </tr>
</tbody>
   @endforeach
</table>




        
</body>
</html>
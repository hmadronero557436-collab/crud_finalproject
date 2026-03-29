@extends('layout')

@section('content')
<h2>Medicine List</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Actions</th>
</tr>

@foreach($medicines as $med)
<tr>
    <td>{{ $med->name }}</td>
    <td>{{ $med->price }}</td>
    <td>{{ $med->quantity }}</td>
    <td>
        <a href="/medicines/{{ $med->id }}/edit">Edit</a>

        <form method="POST" action="/medicines/{{ $med->id }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>
@endsection
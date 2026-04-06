@extends('layout')

@section('content')
<h2>Edit Medicine</h2>

<form method="POST" action="/medicines/{{ $medicine->id }}">
    @csrf
    @method('PUT')

    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $medicine->name }}"><br><br>

    <label>Price:</label><br>
    <input type="text" name="price" value="{{ $medicine->price }}"><br><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity" value="{{ $medicine->quantity }}"><br><br>

    <button type="submit">Update</button>
</form>
@endsection
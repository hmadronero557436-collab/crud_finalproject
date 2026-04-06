@extends('layout')

@section('content')
<h2>Add Medicine</h2>

<form method="POST" action="/medicines">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name"><br><br>

    <label>Price:</label><br>
    <input type="text" name="price"><br><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity"><br><br>

    <button type="submit">Save</button>
</form>
@endsection
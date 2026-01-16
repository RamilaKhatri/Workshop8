@extends('layouts.master')

@section('content')

<a href="?page=create">Add New Student</a>

<br><br>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

    @foreach($students as $student)
        <tr>
            <td>{{ $student['name'] }}</td>
            <td>{{ $student['email'] }}</td>
            <td>{{ $student['course'] }}</td>
            <td>
                <a href="?page=edit&id={{ $student['id'] }}">Edit</a>
                <a href="?page=delete&id={{ $student['id'] }}">Delete</a>
            </td>
        </tr>
    @endforeach

</table>

@endsection

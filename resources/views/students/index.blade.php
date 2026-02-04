<h2>Students List</h2>
<a href="{{ route('students.create') }}">Add Student</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Roll</th>
    <th>Reg</th>
    <th>Phone</th>
    <th>Marks</th>
    <th>Action</th>
</tr>

@foreach($students as $student)
<tr>
    <td>{{ $student->name }}</td>
    <td>{{ $student->roll_number }}</td>
    <td>{{ $student->reg_number }}</td>
    <td>{{ $student->phone }}</td>
    <td>{{ $student->marks }}</td>
    <td>
        <a href="{{ route('students.edit',$student->id) }}">Edit</a>

        <form action="{{ route('students.destroy',$student->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>

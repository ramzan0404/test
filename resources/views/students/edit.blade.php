<h2>Edit Student</h2>

<form action="{{ route('students.update',$student->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $student->name }}"><br><br>
<input type="text" name="roll_number" value="{{ $student->roll_number }}"><br><br>
<input type="text" name="reg_number" value="{{ $student->reg_number }}"><br><br>
<input type="text" name="phone" value="{{ $student->phone }}"><br><br>
<input type="number" name="marks" value="{{ $student->marks }}"><br><br>

<button type="submit">Update</button>
</form>

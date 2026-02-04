<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST">
@csrf
<input type="text" name="name" placeholder="Name"><br><br>
<input type="text" name="roll_number" placeholder="Roll Number"><br><br>
<input type="text" name="reg_number" placeholder="Registration Number"><br><br>
<input type="text" name="phone" placeholder="Phone"><br><br>
<input type="number" name="marks" placeholder="Marks"><br><br>
<button type="submit">Save</button>
</form>

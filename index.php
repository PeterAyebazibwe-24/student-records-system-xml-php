<?php
// PROTECT PAGE (LOGIN SYSTEM)
include("auth.php");

// SAFE XML LOADING
if (!file_exists("students.xml") || filesize("students.xml") == 0) {
    file_put_contents("students.xml", "<students></students>");
}

$xml = simplexml_load_file("students.xml");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color: #f4f4f4;
            font-family: Arial;
        }

        .box{
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>

<body>

<div class="container">
<div class="box">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Student Records System</h2>

    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

<?php

// ================= ADD STUDENT =================
if(isset($_POST['add_student']))
{
    $student = $xml->addChild('student');

    $student->addChild('id', $_POST['id']);
    $student->addChild('name', $_POST['name']);
    $student->addChild('course', $_POST['course']);
    $student->addChild('year', $_POST['year']);
    $student->addChild('status', 'active');

    $xml->asXML("students.xml");

    echo "<div class='alert alert-success'>Student Added</div>";
}

// ================= DELETE (SOFT) =================
if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    foreach($xml->student as $student)
    {
        if($student->id == $id)
        {
            $student->status = "deleted";
            break;
        }
    }

    $xml->asXML("students.xml");

    echo "<div class='alert alert-warning'>Student Deleted</div>";
}

// ================= RESTORE =================
if(isset($_GET['restore']))
{
    $id = $_GET['restore'];

    foreach($xml->student as $student)
    {
        if($student->id == $id)
        {
            $student->status = "active";
            break;
        }
    }

    $xml->asXML("students.xml");

    echo "<div class='alert alert-success'>Student Restored</div>";
}

// ================= UPDATE =================
if(isset($_POST['update_student']))
{
    $id = $_POST['id'];

    foreach($xml->student as $student)
    {
        if($student->id == $id)
        {
            $student->name = $_POST['name'];
            $student->course = $_POST['course'];
            $student->year = $_POST['year'];
            break;
        }
    }

    $xml->asXML("students.xml");

    echo "<div class='alert alert-info'>Student Updated</div>";
}

?>

<!-- EDIT FORM -->
<?php
if(isset($_GET['edit']))
{
    $edit_id = $_GET['edit'];

    foreach($xml->student as $student)
    {
        if($student->id == $edit_id)
        {
?>

<h4>Edit Student</h4>

<form method="POST" class="mb-3">

<input type="hidden" name="id" value="<?php echo $student->id; ?>">

<div class="row">

    <div class="col-md-4">
        <input type="text" name="name" class="form-control" value="<?php echo $student->name; ?>" required>
    </div>

    <div class="col-md-4">
        <input type="text" name="course" class="form-control" value="<?php echo $student->course; ?>" required>
    </div>

    <div class="col-md-3">
        <input type="number" name="year" class="form-control" value="<?php echo $student->year; ?>" required>
    </div>

    <div class="col-md-1">
        <button class="btn btn-primary w-100" name="update_student">Save</button>
    </div>

</div>

</form>

<?php
        }
    }
}
?>

<!-- ADD STUDENT -->
<h4>Add Student</h4>

<form method="POST" class="mb-3">

<div class="row">

    <div class="col-md-3">
        <input type="text" name="id" class="form-control" placeholder="ID" required>
    </div>

    <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
    </div>

    <div class="col-md-3">
        <input type="text" name="course" class="form-control" placeholder="Course" required>
    </div>

    <div class="col-md-2">
        <input type="number" name="year" class="form-control" placeholder="Year" required>
    </div>

    <div class="col-md-1">
        <button class="btn btn-success w-100" name="add_student">Add</button>
    </div>

</div>

</form>

<!-- SEARCH -->
<form method="GET" class="mb-3">

<div class="row">

    <div class="col-md-10">
        <input type="text" name="search" class="form-control" placeholder="Search by Name or ID">
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>

</div>

</form>

<?php

$search = "";
if(isset($_GET['search']))
{
    $search = strtolower(trim($_GET['search']));
}

// ================= TABLE =================
echo "<table class='table table-bordered table-striped'>";

echo "<tr class='table-dark'>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
        <th>Actions</th>
      </tr>";

if(isset($xml->student)) {

foreach($xml->student as $student)
{
    if($student->status == "active")
    {
        $id = strtolower($student->id);
        $name = strtolower($student->name);

        if($search == "" || strpos($id,$search)!==false || strpos($name,$search)!==false)
        {
            echo "<tr>";

            echo "<td>$student->id</td>";
            echo "<td>$student->name</td>";
            echo "<td>$student->course</td>";
            echo "<td>$student->year</td>";

            echo "<td>
                    <a href='?edit=$student->id' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='?delete=$student->id' class='btn btn-danger btn-sm'>Delete</a>
                    <a href='?restore=$student->id' class='btn btn-success btn-sm'>Restore</a>
                  </td>";

            echo "</tr>";
        }
    }
}

}

echo "</table>";

?>

</div>
</div>

</body>
</html>
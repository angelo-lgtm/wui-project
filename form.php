<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buttons</title>
    <link rel="stylesheet" href="form.css">
</head>
<body>
    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST"  autocomplete="on" name="wui">
        <div class="div1">
            Username: <input class="input" type="text" name="username" required maxlength="20" placeholder="Enter username" ><br>
            Class: <input class="input" type="text" name="class" required><br>
            Age: <input class="input" type="number" name="age" min="1" max="100"required><br>
            Lesson: <input class="input" type="text" name="lesson" autocomplete="on" required><br>
           <input class="button" type="submit" value="Submit"> 
        </div>
       
    </form>
<?PHP
if($_SERVER['REQUEST_METHOD'] == 'POST'){
 $user=$_POST['username'];
 $class=$_POST['class'];
 $lesson=$_POST['lesson'];
 $age=$_POST['age'];
}
?>
    <table border="1">
        <tr>
            <th>Username</th>
            <th>Class</th>
            <th>Lesson</th>
            <th>Age</th>
        </tr>
        <tr>
            <td><?php echo $user;?></td>
            <td><?php echo $class;?></td>
            <td><?php echo $lesson;?></td>
            <td><?php echo $age;?></td>
        </tr>
    </table>
</body>
</html>
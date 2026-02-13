<?php
include("connectdb.php");

if(isset($_POST['submit'])){
    $prefix = $_POST['prefix'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $university = $_POST['university'];

    $sql = "INSERT INTO author(prefix, firstname, lastname, email, phone, university)
            VALUES('$prefix','$firstname','$lastname','$email','$phone','$university')";
    mysqli_query($conn,$sql);
    header("location:author_list.php");
}
?>

<h2>เพิ่มข้อมูลผู้เขียน</h2>
<form method="post">
คำนำหน้า: <input type="text" name="prefix"><br>
ชื่อ: <input type="text" name="firstname"><br>
นามสกุล: <input type="text" name="lastname"><br>
อีเมล: <input type="email" name="email"><br>
โทรศัพท์: <input type="text" name="phone"><br>
มหาวิทยาลัย: <input type="text" name="university"><br>
<input type="submit" name="submit" value="บันทึก">
</form>

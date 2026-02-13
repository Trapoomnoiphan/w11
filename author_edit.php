<?php
include("connectdb.php");

$id = $_GET['id'];
$sql = "SELECT * FROM author WHERE author_id='$id'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])){
    $prefix = $_POST['prefix'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $university = $_POST['university'];

    $sql = "UPDATE author SET
            prefix='$prefix',
            firstname='$firstname',
            lastname='$lastname',
            email='$email',
            phone='$phone',
            university='$university'
            WHERE author_id='$id'";

    mysqli_query($conn,$sql);
    header("location:author_list.php");
}
?>

<h2>แก้ไขข้อมูลผู้เขียน</h2>
<form method="post">
คำนำหน้า: <input type="text" name="prefix" value="<?php echo $row['prefix']; ?>"><br>
ชื่อ: <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>"><br>
นามสกุล: <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>"><br>
อีเมล: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
โทรศัพท์: <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br>
มหาวิทยาลัย: <input type="text" name="university" value="<?php echo $row['university']; ?>"><br>
<input type="submit" name="submit" value="อัปเดต">
</form>

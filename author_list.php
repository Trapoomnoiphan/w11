<?php
include("connectdb.php");
include("topbanner.php");
include("menu.php");

$sql = "SELECT * FROM author";
$result = mysqli_query($conn, $sql);
?>

<h2>รายการข้อมูลผู้เขียนบทความ</h2>
<a href="author_add.php">เพิ่มข้อมูลผู้เขียน</a>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>ชื่อ-นามสกุล</th>
    <th>อีเมล</th>
    <th>โทรศัพท์</th>
    <th>มหาวิทยาลัย</th>
    <th>จัดการ</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['author_id']; ?></td>
    <td><?php echo $row['prefix'].$row['firstname']." ".$row['lastname']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['university']; ?></td>
    <td>
        <a href="author_edit.php?id=<?php echo $row['author_id']; ?>">แก้ไข</a> |
        <a href="author_delete.php?id=<?php echo $row['author_id']; ?>" onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
    </td>
</tr>
<?php } ?>
</table>

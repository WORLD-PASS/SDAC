<?php
include 'db.php';
$result=$conn->query('select *from product');
?>
<table border="1" cellpadding="20" style="background:linear-gradient(red,blue);">
    <tr>
        <td>PID</td>
        <td>PNAME</td>
        <td>PPRICE</td>
        <td>PCATEGORY</td>
        <td>PQUANTITY</td>
</tr>

<?php while($row=$result->fetch_assoc()){
    ?>
    <tr>
    <td><?php echo $row['pid']?></td>
     <td><?php echo $row['pname']?></td>
      <td><?php echo $row['pprice']?></td>
       <td><?php echo $row['pcategory']?></td>
        <td><?php echo $row['pquantity']?></td>
        </tr>

        <?php } ?>
        </table>


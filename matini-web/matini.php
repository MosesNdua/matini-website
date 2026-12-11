<?php 
$conn=mysqli_connect
("localhost","root","","matini");

if(!$conn)
    {
        die("connection failed".mysqli_connect_error());
    }
if(isset($_POST['submit']))
    {
    $sql="INSERT INTO items(`itemno`,`itemname`,`saleprice`)
     VALUES 
     (1,'Cement','1250 per 50kg bag'),
    (2,'Gypsum','135 per 10kg bag'),
    (3,'Steel Bars','650 per metre'),
    (4,'Waterproof','3000 per 10kg packet')
    ";

    if(mysqli_query($conn,$sql))
        {
            echo"submitted";
             }
        else
            {
                echo"error".mysqli_error($conn);
            }

    }
    mysqli_close($conn);
    ?>
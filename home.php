<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@700&display=swap"
    rel='stylesheet'>
    <style>
        body{
            background-color:whitesmoke;
           font-family: 'Cairo', sans-serif;
        }
        #mother{
            width:100%;
            font-size : 20px;

        }
        main{
            float:left;
            border: 1px solid gray;
            padding: 5px;
        }
        input{
            padding:4px ;
            border: 2px solid black;
            text-align: center;
            font-size : 17px;
            font-family: 'Cairo', sans-serif;

        }
        aside{
            text-align : center;
            width: 300px;
            float:right;
            border:1px solid black;
            padding: 10px;
            font-size:20px;
            background-color:silver;
            color:white;

        }
        #tbl{
            width:750px;
            font-size:20px;
             text-align: center;
        }
        #tbl:hover{
            background-color:red;
        }
        #tbl th{
            background-color: silver;
            color: black;
            front-size:20px;
            padding: 10px;
            text-align: center;

        }

        aside button{
            width:190px;
            padding: 8px;
            margin-top : 10px;
            font-size : 20px;
            font-family: 'Cairo', sans-serif;


        }

    </style>
</head>
<body dir= 'rtl'>
    <?php
    #الاتصال مع قاعده البيانات 
    $host='localhost';
    $user='root';
    $pass='';
    $db='student';
    $con=mysqli_connect($host,$user,$pass,$db);
    $res= mysqli_query($con,'select * from student');
    #الازرار
     $id='';
     $name='';
     $address='';
     if(isset($_POST['id'])){
        $id= $_POST['id'];
     }
     if(isset($_POST['name'])){
        $name = $_POST['name'];
     }
     if(isset($_POST['address'])){
        $address = $_POST['address'];
     }
     $sqls='';
     if(isset($_POST['add'])){
        $sqls= "insert into student value ($id,'$name','$address')";
        mysqli_query($con,$sqls);
        header("location: home.php");
     }
     if(isset($_POST['del'])){
        $sqls= "delete from student where name ='$name'";
        mysqli_query($con,$sqls);
        header("location: home.php");
     }

    ?>
<div id='mother'>
<form method='post'>
<aside>
<div id='div'>
    <img src='https://cdn-icons-png.flaticon.com/128/3135/3135773.png' alt ='لوجو الموقع' width='150px'>
    <h3> لوحة الطالب</h3>
    <label>رقم الطالب : </label><br>
    <input type= 'text' name= 'id' id='id'><br>
    <label>اسم الطالب :</label><br>
    <input type = 'text'name ='name' id='name'><br>
    <label> عنوان الطالب </label><br>
    <input type= 'text' name ='address' id='address'><br><br>
    <button name='add'>  اضافه طالب</button>
    <button name='del'>  حذف الطالب</button>
 </div>    
 </aside>

 <main>
 <table id='tbl'>
 <tr>
 <th>الرقم التسلسلي</th> 
 <th>اسم الطالب</th>
 <th>عنوان الطالب</th>
 </tr>  
 <?php
 while($row = mysqli_fetch_array($res)){
    echo"<tr>";
    echo"<td>".$row['id']."</td>";
    echo"<td>".$row['name']."</td>";
    echo"<td>".$row['address']."</td>";
    echo "</tr>";
 }
 ?>

</table>
</main>
</form>
</div>
</body>
</html>
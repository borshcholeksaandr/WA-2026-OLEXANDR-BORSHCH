<?php
$name = "";
$messenge = "";
$age = 0;



if($_SERVER["REQUEST_METHOD"] == "POST") {
     $name = $_POST["myname"];
     if($name) == "Pepa") {
        $messenge = "Ahoj Pepo";
        $age = $_POST["age"];
    } else {
        $messenge = "neznam te";
     }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Test formularze</h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste laudantium quia libero et quod, adipisci ipsa voluptatibus quo itaque fugiat eaque corporis expedita error reiciendis accusantium rem officia suscipit temporibus.</p>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste laudantium quia libero et quod, adipisci ipsa voluptatibus quo itaque fugiat eaque corporis expedita error reiciendis accusantium rem officia suscipit temporibus.</p>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste laudantium quia libero et quod, adipisci ipsa voluptatibus quo itaque fugiat eaque corporis expedita error reiciendis accusantium rem officia suscipit temporibus.</p>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste laudantium quia libero et quod, adipisci ipsa voluptatibus quo itaque fugiat eaque corporis expedita error reiciendis accusantium rem officia suscipit temporibus.</p>
    <form method="post">
        <input type="text" name="myname" placeholder="zadejte jmeno">
        <input type=number name="age" placeholder="zadejte vek"> 
        <button type="submit">Odeslat</button>
</form>

    <p>
          <?php  
                 echo "Vystup: "; $message; 
                 echo $messange;
                 ?>"
    </p>
    <p>
          <?php  
                 echo "Vystup: "; $message; 
                 echo $age;
                 ?>"
    </p>

</body>
</html>

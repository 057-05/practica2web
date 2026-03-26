<?php
$conexion = mysqli_connect("localhost", "root", "", "utesa") or die("Error en la conexion");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estudiantes</title>
</head>
<body>
      <h3>formulario</h3>
    <form action="insert.php" method="post">
        <div>
             <label for="">Nombre</label>
            <input type="" name="nombre" placeholder="nombre" >
         </div>
    
         <div>
            <label for="">Apellido</label>
            <input type="" name="apellido" placeholder="apellido" >
         </div>
         <div>
            <label for="">Correo</label>
            <input type="" name="correo" placeholder="correo" >
         </div>
         <div>
            <label for="">telefono</label>
            <input type="" name="telefono" placeholder="telefono" >
         </div>
         <div>
            <label for="">Matricula</label>
            <input type="" name="matricula" placeholder="matricula" >
         </div>
        <div>
            <button type="submit">registrar</button>
        </div>


    </form>
    
</body>
</html>
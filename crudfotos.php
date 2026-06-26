<?php

include("setup/config.php");



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/mistyle.css">
    <link href="css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<div id="grillausuario">

<?php

                    $sql="select * from fotospropiedades where idprop=".$_GET['idprop'];
                    $result=mysqli_query(conectar(),$sql);
                    while($datos=mysqli_fetch_array($result))
                    {

?>
    <div class="card">
        <div class="card-header">Fotografía Propieda N° <?php echo $_GET['idprop'];?></div>
        <div class="card-body">
            <div class="card shadow p-3">
                <img src="img/<?php echo $datos['nombrefoto'];?>" width="200px">
            </div>
         <div class="card-footer">
            
         <?php

        if($datos['principal']==1){?>
         <img src="img/principal.png" width="32px">
         <?php } else { ?>
                
            <a href="crudestados.php?idfoto=<?php echo $datos['idfoto'];?>&idprop=<?php echo $_GET['idprop'];?>"><img src="img/noprincipal.png" width="32px"></a>

        <?php
         }
         if($datos['estado']==1){?>

        <a href="crudestados.php?estado=0&idfoto=<?php echo $datos['idfoto'];?>&idprop=<?php echo $_GET['idprop'];?>"><img src="img/estadook.png" width="32px"></a>
        
        <?php } else { ?>
        
        <a href="crudestados.php?estado=1&idfoto=<?php echo $datos['idfoto'];?>&idprop=<?php echo $_GET['idprop'];?>"><img src="img/estadono.png" width="32px"></a>
        
        <?php
        }
        ?>
        </div>
        </div>
    </div>
    <br>
<?php
            }
?>
    
</div>


    <script src="js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="js/sweetalert2@11"></script>
    <script src="js/crudusuario.js"></script>
</body>
</html>
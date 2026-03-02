<?php
    $pessoa = array("Maria", 25, 1.70, 47.8, true);
     //usando for

     for($x=0 <5; $x++;);
     {
         echo $pessoa[$x]."<br>";
     }
     echo"<br><br>";

     //usando foreach de forma reduzida

     foreach($pessoa as $dado)
     {
         echo $dado."<br>";
     }

    //usando foreach de forma completa
    foreach($pessoa as $indice=>$dado)
    {
        echo "$indice => $dado<br>";
    }
    
    //colocando mais um item na matriz
    $pessoa[] = 'Castanho';

    echo "<br><br>";

    //usando foreach de forma reduzida
    foreach($pessoa as $dado)
    {
        echo "$dado<br>";
    }
?>
<?php
    echo "Declarando Vetores e Matrizes com PHP.";
    echo "<br><br>";

    //Vetor com índice ordenado (0, 1, 2...)
    $vetor1 = array("Carlos", 18, 1.75, true);

    //$vetor2[0] = "Pedro"; <- Outra forma de declarar vetores no PHP
    echo "Primeira forma utilizando 'for': ";

    //Usando for
    for($x=0; $x < 4; $x++) {
        echo $vetor1[$x];
    }

    //Usando foreach
    echo "<br><br>";
    echo "Segunda forma utilizando 'foreach': <br>";
    foreach($vetor1 as $dado) {
        echo "$dado<br>";
    }

    //Vetores com índices nomeados
    echo "<br>";
    echo "Vetor com índices nomeados (nomes): <br>";
    $estados = array("SP" => "São Paulo", "MG" => "Minas Gerais", "PR" => "Paraná");

    //Usando foreach de modo completo
    foreach($estados as $ind => $valor) {
        echo "$valor($ind)<br>";
    }

    //Matriz de duas dimensões com índice ordenado
    $matriz1 = array(
        array("João", 7.5, 10.0, 9.0,),
        array("Marcelo", 8.0, 9.0, 5.5),
        array("Pedro", 10.0, 6.0, 4.0),
        array("Bruno", 8.0, 5.0, 10.0),
        array("Lucas", 8.5, 9.0, 7.0)
    );
    //Mostrando com for
    echo "<br>";
    echo "Matriz de duas dimensões com índices ordenados: <br>";
    echo "Primeira parte mostrando com 'for':<br>";
    for($linha=0; $linha < 5; $linha++) {
        for($coluna=0; $coluna < 4; $coluna++) {
            echo "{$matriz1[$linha][$coluna]}<br>";
        }
        echo "<br>";
    }

    //Mostrando com foreach
    echo "Segunda parte mostrando com 'foreach':<br>";
    foreach($matriz1 as $vetor)
    { 
        foreach($vetor as $dado) 
        {
            echo "$dado<br>";
        }
        echo "<br>";
    }

    //Usando "var_dump" para visualizar os vetores na matriz
    echo "Usando 'var_dump' para visualiar os vetores na matriz (usado só pra visualizar os vetores). <br>";
    foreach($matriz1 as $vetor){
        var_dump($vetor);
        echo "<br>";
    }

    echo "<br>";

    echo "Matriz com índices de coluna nomeados e de linhas ordenadas. <br>";
    echo "<br>";
    //Matriz com índices de coluna nomeado e de linha ordenada
    $matriz2 = array(
        array("nome" => "Marcos", "p1"=>6,"p2"=>8,"t"=>9.5),
        array("nome" => "Gabriel", "p1"=>10,"p2"=>5.5,"t"=>7),
        array("nome" => "José", "p1"=>8,"p2"=>4,"t"=>9),
        array("nome" => "Mateus", "p1"=>9,"p2"=>4,"t"=>4.5),
        array("nome" => "Antonio", "p1"=>7,"p2"=>6,"t"=>9.5),
    );

    echo "Pedindo para mostrar apenas o nome na posição zero da coluna um: <br>";
    //Nome da coluna 1 linha 0:
    echo "{$matriz2[0]['nome']}<br>";
    echo "<br>";

    //Mostrando com foreach:
    foreach($matriz2 as $vetor)
    {
        foreach($vetor as $dado)
        {
            echo "$dado<br>";
        }
    }

    echo "<br>";
    //Calculando as médias
    echo "Calculando as médias e mnostrando na tela: <br>";

?>
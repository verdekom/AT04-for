<?php

for ($i =1; $i <=5; $i++){
print "Texto $i: <input type= 'text' name = 'textos$i'> <br>";

}

print"<br><br><br>";

$equipamentos = ['mouse', 'teclado', 'fone de ouvido', 'monitor', 'controle', 'adaptador WI-FI', 'caixa de Som', 'SSD externo'];
 $cont = 1;
foreach ($equipamentos as $i){
   
    print "equipamento $cont: ". $i. '<br>';
    $cont++;
}

print"<br><br><br>";

$alunos = [
    'Joel' => 9,
    'Bruno' => 8,
    'Pedro' => 7,
    'Maria' => 5,
    'João' => 6,
    'Lucas' => 8,
    'Elias' => 9,
      ];

foreach ($alunos as $nome => $notas){

print 'Nome: '. $nome. ' Notas:'. $notas. '<br>'; 

}




?>
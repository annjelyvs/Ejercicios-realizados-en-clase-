<?php
  $edad = 20;

  if ($edad >= 18) {
      echo "Eres mayor de edad";
  } elseif ($edad >= 13) {
      echo "Eres adolescente";
  } else {
      echo "Eres menor de edad";
  }

  // Operador ternario
  $estado = ($edad >= 18) ? "Mayor" : "Menor";
  /*El operador ternario es una forma abreviada de escribir un if - else simple en una sola línea. 
  Sirve para asignar un valor a una variable dependiendo de una condición.
En el ejemplo, se evalúa si $edad es mayor o igual a 18. Si la condición es verdadera, 
$estado se asigna el valor "Mayor". Si la condición es falsa, $estado se asigna el valor "Menor".*/
?>
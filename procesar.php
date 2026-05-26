<?php
//Activamos el tipado para php 8x
declare(strict_types=1);
//Verifiquemos si los datos a traves del metodo POST
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Recibimos los datos del formulario
    //Recibimos el componente seleccionadoUtilixamos el operador ?? para asignar un valor por defecto
   $componenteRecibido=($_POST['componente'] ?? '');
   //Converimos el string a numero entero
   $cantidad = (int)($_POST['cantidad'] ?? 0);
   //Trabajamps con el checkbox
   $esInstitucional=isset($_POST['institucional']) ? true : false;
   //Estructuras de control funcion de php 8.x 'match' equivale a un switch pero mas moderno y con algunas mejoras
    $precioUnitario= match($componenteRecibido) {
     'procesador' => 350.50,
     'ram' => 85.00,
     'almacenamiento' => 120.25,
     default => 0
    };

    //Operadores y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //declaramos descuento
    $descuento=0.0;
    //estructura de control para aplicar la logica del negocio
    if($esInstitucional) {
        $descuento = $subtotal * 0.1; // 10% de descuento para institucional
    }
    //expresion final
    $totalPagar= $subtotal - $descuento;

}

?>
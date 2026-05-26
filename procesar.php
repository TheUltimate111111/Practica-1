<?php
    //1. Activamos tipado estrcito para php 8x
    declare(strict_types=1);
    //Vericamos si los datos llegan a traves del metodo post
    if($_SERVER['REQUEST_METHOD']=="POST"){
        //Recepcion (formulario) y conversion de tipos (casteo/parse)
        //utilizamos un operador ?? nukk si el dato no existe
        $componente_recibido = ($_POST['compenente'] ?? '');
        //convertimos el string a numero entero
        $cantidad=(int) ($_POST['cantidad']?? 0);
        //trabajamos con el checkbox
        $esinstitucional=isset($_POST['ínstitucional']) ? true : false ;
        
        //esctructuras de control match -> equivalente switch 

        $precio_unitario= match ($componente_recibido) {
            'procesdor' => 350 ,
            'ram '=>  85.00,
            'almacenamineto' => 120.25,
            default => 0.00,
        };

        //operadores y expresiones
        $subtotal= $precio_unitario * $cantidad;
        //declarmos el descuento
        $descuento =0.0;
        //estructura de control para aplicar la logica del negocio
        if ($esinstitucional) {
            $descuento=$subtotal *0.10;
        
        }
        //esprexion final
        $totalpagar = $subtotal - $descuento;

        
        
    }
?>
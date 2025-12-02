<?php

function reverse_string($reverse) {
    $reversed = '';
    $length = strlen($reverse);
    for ($i = $length - 1; $i >= 0; $i--) {
        $reversed .= $reverse[$i];
    }
    return $reversed;
}

echo reverse_string("train");

// le point apres le ($reversed) sert a prendre tout le mot
// def décrémenter = moyen abrégé de soustraire un de la valeur d'une variable.
// prendre le mot entier (.) dans $reverse puis a l'aide de strlen retourner
//la longeur de la chaine puis prendre la premiere lettre pour la mettre devant puis 
// 
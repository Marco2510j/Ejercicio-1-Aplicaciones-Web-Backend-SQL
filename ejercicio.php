<?php
function convertirNota($nota, $curso) {

    //El rango
    if ($nota >= 0 && $nota <= 100) {

        // Conversor
        if ($nota >= 90) {
            $letra = "A";
            $descripcion = "Excelente";
        } elseif ($nota >= 80) {
            $letra = "B";
            $descripcion = "Notable";
        } elseif ($nota >= 70) {
            $letra = "C";
            $descripcion = "Aprobado";
        } elseif ($nota >= 60) {
            $letra = "D";
            $descripcion = "Aprobado mínimo";
        } else {
            $letra = "F";
            $descripcion = "Reprobado";
        }

        //Resultado
        return "Curso: $curso | Nota: $nota = $letra ($descripcion)";

    } else {
        return "Error: nota inválida ($nota). Debe estar entre 0 y 100.";
    }
}

// Casos de prueba
echo convertirNota(95.5, "Matemáticas") . "<br>";
echo convertirNota(82.0, "Historia") . "<br>";
echo convertirNota(65.3, "Física") . "<br>";
echo convertirNota(45.0, "Química") . "<br>";
echo convertirNota(105.0, "Biología") . "<br>";
?>

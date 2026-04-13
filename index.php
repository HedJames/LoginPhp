<?php
/**
 * Redirección al front controller en public/
 * Si usas el document root en la raíz del proyecto, apunta a public/index.php
 */
header('Location: public/index.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''));
exit;
//Es una archivo de protección que evita que se acceda directamente a archivos sensibles 
//Esa línea redirige cualquier petición que llegue a la raíz del proyecto hacia la carpeta pública (public/index.php), conservando los parámetros de la URL (como ?action=...), y luego corta el script para que la redirección funcione correctamente.
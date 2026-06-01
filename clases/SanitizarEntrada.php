<?PHP
class SanitizarEntrada {

    
    // Sanitiza una cadena eliminando espacios y etiquetas HTML
    public static function limpiarCadena($cadena) {
        return trim(strip_tags($cadena));
    }

    // Sanitiza un email y elimina caracteres inválidos
    public static function limpiarEmail($email) {
        $e = filter_var($email, FILTER_SANITIZE_EMAIL);
        return trim($e);
    }

    // Sanitiza y devuelve un entero (0 si no es numérico)
    public static function limpiarEntero($valor) {
        $n = filter_var($valor, FILTER_SANITIZE_NUMBER_INT);
        return (int) $n;
    }

    // Limpia un nombre propio: quita etiquetas, espacios extras y permite letras, espacios y guiones
    public static function limpiarNombre($nombre) {
        $s = trim(strip_tags($nombre));
        // Permitir letras (incluye acentos), espacios y guiones
        $s = preg_replace('/[^\p{L}\s\-]/u', '', $s);
        // Normalizar espacios múltiples
        $s = preg_replace('/\s+/u', ' ', $s);
        return trim($s);
    }

   

}//SanitizarEntrada

//$nombre = "<b>Juan</b> ";
//$nombreLimpio = SanitizarEntrada::limpiarCadena($nombre);  
//echo "la salida es: ".$nombre."<br>";
?>
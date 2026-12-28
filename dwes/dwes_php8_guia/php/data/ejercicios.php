<?php
declare(strict_types=1);

$ejercicios = [
    [
        'group'     => 'u2',
        'num'       => '206',
        'titulo'    => 'Cálculo de edades y jubilación',
        'enunciado' => 'Tras leer la edad de una persona vía URL (206anyos.php?edad=33), muestra la edad y el año dentro de 10 años, hace 10 años y el año estimado de jubilación a los 67 años.',
        'nota'      => 'Usa (int) date("Y") para obtener el año actual como entero.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/206anyos.php', 'php'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '207',
        'titulo'    => 'Descomposición en billetes y monedas (sin condicionales)',
        'enunciado' => 'A partir de una cantidad de dinero (?cantidad=139), muestra su descomposición mínima en billetes (500, 200, 100, 50, 20, 10, 5) y monedas (2, 1) sin utilizar instrucciones condicionales.',
        'nota'      => 'Se resuelve con intdiv() para el cociente entero y % para el resto en cada denominación.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/207dinero.php', 'php'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '226',
        'titulo'    => 'Cuadrado hueco (solo bordes)',
        'enunciado' => 'Formulario HTML y script PHP que generan una tabla de filas × columnas donde únicamente las celdas del borde exterior contienen coordenadas y el interior queda vacío.',
        'nota'      => 'La condición de borde comprueba primera/última fila o primera/última columna.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/226formulario.html', 'html'],
            ['php/ejercicios/u2_fundamentos/226cuadrado.php', 'php'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '227',
        'titulo'    => 'Matriz en equis (solo diagonales)',
        'enunciado' => 'Formulario HTML y script PHP que rellenan exclusivamente las dos diagonales de una tabla cuadrada N × N.',
        'nota'      => 'Diagonal principal: $f === $c. Diagonal secundaria: $f + $c === $n + 1.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/227formulario.html', 'html'],
            ['php/ejercicios/u2_fundamentos/227equis.php', 'php'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '228',
        'titulo'    => 'Cuadrado de multiplicar (0 al 10)',
        'enunciado' => 'Genera una tabla pitagórica del 0 al 10 con encabezados diferenciados en filas y columnas.',
        'nota'      => 'Utiliza <thead> para encabezados de columna y <th> inicial en cada <tr> para filas.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/228cuadradoMultiplicar.php', 'html'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '237',
        'titulo'    => 'Gestionar personas (más alto y más bajo)',
        'enunciado' => 'Muestra en una tabla HTML un conjunto de personas con nombre, altura y email, destacando visualmente a la persona más alta y a la más baja.',
        'nota'      => 'Escapa siempre la salida con htmlspecialchars() y recorre el array una sola vez para localizar extremos.',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/237gestionarPersonas.php', 'php'],
        ],
    ],
    [
        'group'     => 'u2',
        'num'       => '238',
        'titulo'    => 'Tabla 6×9 de números aleatorios distintos',
        'enunciado' => 'Rellena una matriz de 6 filas por 9 columnas con números aleatorios únicos entre 100 y 999. Muestra la columna del máximo en azul, la fila del mínimo en verde y el resto en negro.',
        'nota'      => 'Usa un mapa $usados[$num] = true para evitar duplicados en tiempo constante O(1).',
        'archivos'  => [
            ['php/ejercicios/u2_fundamentos/238tablaDistintos.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '301',
        'titulo'    => 'Clase Empleado básica',
        'enunciado' => 'Crea Empleado con nombre, apellidos y sueldo encapsulados mediante getters/setters, más getNombreCompleto(): string y debePagarImpuestos(): bool (sueldo > 3333 €).',
        'nota'      => 'Respeta el orden de clase: declare(strict_types=1) -> propiedades -> getters/setters -> métodos.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/301Empleado.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '302',
        'titulo'    => 'Empleado con array de teléfonos',
        'enunciado' => 'Añade una propiedad privada con un array de teléfonos y los métodos anyadirTelefono(int), listarTelefonos(): string y vaciarTelefonos(): void.',
        'nota'      => 'implode(", ", $this->telefonos) formatea la lista separada por comas en una línea.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/302EmpleadoTelefonos.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '303',
        'titulo'    => 'Constructores: sintaxis PHP 7 vs promoción PHP 8',
        'enunciado' => 'Elimina los setters de nombre y apellidos para asignarlos por constructor. Si se recibe un tercer parámetro será el sueldo; si no, 1000 € por defecto. Compara PHP 7 y PHP 8.',
        'nota'      => 'Compara ambas versiones lado a lado para interiorizar la promoción de propiedades de PHP 8.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/303EmpleadoConstructor.php', 'php'],
            ['php/ejercicios/u3_poo/303EmpleadoConstructor8.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '304',
        'titulo'    => 'Constante de clase SUELDO_TOPE',
        'enunciado' => 'Añade la constante SUELDO_TOPE y úsala dentro de debePagarImpuestos().',
        'nota'      => 'Las constantes de clase se referencian mediante self::SUELDO_TOPE.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/304EmpleadoConstante.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '305',
        'titulo'    => 'Propiedad estática sueldoTope',
        'enunciado' => 'Sustituye la constante por una propiedad estática $sueldoTope editable mediante getter y setter estáticos.',
        'nota'      => 'Su valor se comparte entre todos los objetos Empleado.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/305EmpleadoSueldo.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '306',
        'titulo'    => 'Método estático toHtml(Empleado $emp)',
        'enunciado' => 'Añade getTelefonos() y devuelve un párrafo HTML con los datos del empleado y sus teléfonos en una lista ordenada <ol>.',
        'nota'      => 'Escapa el nombre completo con htmlspecialchars().',
        'archivos'  => [
            ['php/ejercicios/u3_poo/306EmpleadoStatic.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '307',
        'titulo'    => 'Herencia: Persona → Empleado',
        'enunciado' => 'Extrae nombre y apellidos a la clase padre Persona (protected) y deja salario y teléfonos en Empleado.',
        'nota'      => 'Llama a parent::__construct($nombre, $apellidos) desde la subclase.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/307Persona.php', 'php'],
            ['php/ejercicios/u3_poo/307Empleado.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '308',
        'titulo'    => 'Polimorfismo estático con instanceof',
        'enunciado' => 'Define toHtml(Persona $p) en Persona y sobrescríbelo en Empleado manteniendo exactamente la misma firma y comprobando $p instanceof Empleado.',
        'nota'      => 'PHP exige compatibilidad de firma en métodos heredados sobrescritos.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/308PersonaH.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '309',
        'titulo'    => 'Edad en Persona y condición compuesta de impuestos',
        'enunciado' => 'Añade el atributo edad en Persona. El empleado solo paga impuestos si tiene más de 21 años y además supera $sueldoTope.',
        'nota'      => 'Actualiza constructores, getters/setters y salidas HTML.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/309PersonaE.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '310',
        'titulo'    => 'Método mágico __toString()',
        'enunciado' => 'Añade __toString(): string en Persona y Empleado para obtener su representación HTML directamente usando $this.',
        'nota'      => 'Se invoca automáticamente al hacer echo $objeto.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/310PersonaS.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '311',
        'titulo'    => 'Clase abstracta Persona',
        'enunciado' => 'Convierte Persona en abstract class y declara toHtml(Persona $p): string como método estático abstracto.',
        'nota'      => 'No permite hacer new Persona(); obliga a toda subclase a implementar toHtml().',
        'archivos'  => [
            ['php/ejercicios/u3_poo/311PersonaA.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '312',
        'titulo'    => 'Jerarquía Persona → Trabajador → Empleado / Gerente',
        'enunciado' => 'Trabajador pasa a ser clase abstracta con $telefonos y método abstracto calcularSueldo(). Empleado multiplica horas × precio; Gerente suma salario + salario × edad / 100.',
        'nota'      => 'El método debePagarImpuestos() reutiliza calcularSueldo() polimórficamente.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/312Trabajador.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '313',
        'titulo'    => 'Clase Empresa y cálculo total de nóminas',
        'enunciado' => 'Crea Empresa con nombre, dirección, colección de Trabajador, anyadirTrabajador(), listarTrabajadoresHtml() y getCosteNominas().',
        'nota'      => 'getCosteNominas() suma $t->calcularSueldo() sin importar si es Empleado o Gerente.',
        'archivos'  => [
            ['php/ejercicios/u3_poo/313Empresa.php', 'php'],
        ],
    ],
    [
        'group'     => 'u3',
        'num'       => '314',
        'titulo'    => 'Interfaz JSerializable (JSON y serialize)',
        'enunciado' => 'Crea la interfaz JSerializable con toJSON(): string y toSerialize(): string e impleméntala en las clases no abstractas.',
        'nota'      => 'Recorremos $this dentro de la clase para incluir propiedades privadas en un mapa stdClass antes de json_encode().',
        'archivos'  => [
            ['php/ejercicios/u3_poo/314EmpresaI.php', 'php'],
        ],
    ],
    [
        'group'     => 'vc',
        'num'       => 'VC',
        'titulo'    => 'Estructura PSR-4, autoload y excepciones (334–337)',
        'enunciado' => 'Proyecto modular completo con namespace Dwes\\ProyectoVideoclub, excepciones personalizadas en Util/, propiedad pública $alquilado en Soporte, alquiler múltiple atómico (alquilarSocioProductos) y devolución individual/múltiple encadenable.',
        'nota'      => 'Ejecútalo directamente con: php php/ejercicios/videoclub/inicio.php',
        'archivos'  => [
            ['php/ejercicios/videoclub/autoload.php', 'php'],
            ['php/ejercicios/videoclub/app/Dwes/ProyectoVideoclub/Soporte.php', 'php'],
            ['php/ejercicios/videoclub/app/Dwes/ProyectoVideoclub/Cliente.php', 'php'],
            ['php/ejercicios/videoclub/app/Dwes/ProyectoVideoclub/Videoclub.php', 'php'],
            ['php/ejercicios/videoclub/inicio.php', 'php'],
        ],
    ],
    [
        'group'     => 'u4',
        'num'       => '401',
        'titulo'    => 'Contador persistente de visitas (Cookie)',
        'enunciado' => 'Ejemplo práctico: cuenta cuántas veces ha entrado un usuario mediante la cookie "visitas" y permite reiniciarla expirándola en el pasado.',
        'nota'      => 'Usa HttpOnly y SameSite=Lax; redirige tras borrar para que $_COOKIE refleje el cambio.',
        'archivos'  => [
            ['php/ejercicios/u4_sesiones_cookies/401contadorVisitas.php', 'php'],
        ],
    ],
    [
        'group'     => 'u4',
        'num'       => '402',
        'titulo'    => 'Preferencia de tema validada (Cookie)',
        'enunciado' => 'Ejemplo práctico: guarda el tema elegido en una cookie durante 7 días validando siempre contra una lista blanca en servidor.',
        'nota'      => 'Nunca uses directamente un valor de $_COOKIE en CSS o SQL sin validarlo antes.',
        'archivos'  => [
            ['php/ejercicios/u4_sesiones_cookies/402preferenciasTema.php', 'php'],
        ],
    ],
    [
        'group'     => 'u4',
        'num'       => '403',
        'titulo'    => 'Login, regeneración de ID y logout seguro (Sesión)',
        'enunciado' => 'Ejemplo práctico: autenticación usando password_verify(), session_regenerate_id(true) contra fijación de sesión y cierre completo en 3 pasos.',
        'nota'      => 'Prueba con usuario "alumno" y contraseña "secreto123".',
        'archivos'  => [
            ['php/ejercicios/u4_sesiones_cookies/403loginSesiones.php', 'php'],
        ],
    ],
    [
        'group'     => 'u4',
        'num'       => '404',
        'titulo'    => 'Carrito de compras en servidor ($_SESSION)',
        'enunciado' => 'Ejemplo práctico: almacena únicamente IDs y cantidades en $_SESSION; los precios se leen siempre desde el catálogo del servidor.',
        'nota'      => 'Así un usuario no puede alterar importes manipulando cookies en su navegador.',
        'archivos'  => [
            ['php/ejercicios/u4_sesiones_cookies/404carritoSesion.php', 'php'],
        ],
    ],
];

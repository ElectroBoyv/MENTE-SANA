<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


<form action="ProcesarFormulario.php" method="post">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud Mental Ayax</title>
    <link rel="stylesheet" href="Estilos.css">
</head>

<body>

    <header>
        <nav class="Navbar">

            <!-- Logo a la izquierda -->
            <a href="index.html" class="Logo">
                <img src="Logo2.png" alt="Logo de la empresa">
            </a>
           
            <div class="NombreEmpresa">
                <p>
                    <span class="NombrePrincipal">Mente Sana</span>
                    <span class="NombreMarca">AYAX </span>
                    <span class="NombreSubtitulo">Salud Mental</span>
                </p>
            </div>

            <!-- Enlaces a la derecha -->
            <ul class="Menu">
                <li><a href="index.html">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="Test.html">Test<br> Emocional</a></li>
                <li><a href="SaludFisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php" class="Activo">Ayuda</a></li>
                <li><a href="Sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>

<main>
    <section class="ContenidoAyuda">

        <!-- Imagen a la izquierda -->
        <div class="ImagenAyuda">
            <img src="AyudaImagen.jpg" alt="Imagen de ayuda">
        </div>

        <!-- Texto a la derecha -->
        <div class="TextoAyuda">
            <h1>No estás solo</h1>

            <h3>Pedir ayuda también es una forma
                de cuidarte.</h3>

            <p>
                Si te sientes triste, abrumado o con dificultades
                para manejar tus emociones. Para recibir ayuda
                puedes registrarte, y nos pondremos en contacto contigo.
            </p>
        </div>

        <!-- Formulario -->
      
<div class="FormularioAyuda">

    <form action="ProcesarFormulario.php" method="post">

        <div class="FilaCampo">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                placeholder="Escribe tu nombre" required>
        </div>

        <div class="FilaCampo">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad"
                min="14" max="20" value="17" required>
        </div>

        <div class="FilaCampo">
            <label for="carrera">Carrera Técnica:</label>
            <select id="carrera" name="carrera">
                <option value="Po">Programación 🖥️</option>
                <option value="Dgd">Diseño Gráfico Digital 🖌️</option>
                <option value="Do">Desarrollo Organizacional 🗃️</option>
                <option value="Ec">Electrónica 🔌</option>
                <option value="Mc">Mecatrónica 🤖</option>
                <option value="Smec">Soporte y Gestión de Tecnologías de la Información 🧑‍🔧</option>
            </select>
        </div>

        <div class="FilaCampo">
            <label for="correo">Correo Electrónico:</label>
            <input type="email" id="correo" name="correo"
                placeholder="Escribe tu correo electrónico" required>
        </div>

        <div class="FilaCampo">
            <label for="mensaje">Mensaje:</label>
            <textarea id="mensaje" name="mensaje" rows="3"
                placeholder="Escribe tus proyectadas" required></textarea>
        </div>
            <div class="Consentimiento">
            <input type="checkbox"
                   name="consentimiento"
                   id="consentimiento"
                   value="1"
                   required>

            <label for="consentimiento">
                Acepto el uso de mis datos para atender esta solicitud.
            </label>
        </div>
        
        <div class="FilaBoton">
            <button type="submit" class="BotonAyuda">
                Registrarse
            </button>
        </div>

    </form>
</div>

    </section>
</main>




<footer>
    <div class="FooterMarca">
        Mente Sana <span>AYAX · LOMS</span>
    </div>

    <p class="FooterFrase">
        Cuidar tu mente es parte de tu bienestar.
    </p>

    <div class="FooterLinea"></div>

    <p class="FooterCopy">
        © 2026 Mente Sana AYAX · LOMS
        · Todos los derechos reservados.
    </p>
</footer>
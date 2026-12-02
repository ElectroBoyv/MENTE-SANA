# Página Salud Mental

---

#### Viernes 01 de Diciembre 2026
###Creación de una carpeta nueva llamada **Mente Sana**


Dentro de Visual Studio Code se abrio esa misma carpeta y dentro se creó un archivo llamado index.html

```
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
                <li><a href="index.html" class="Activo">Inicio</a></li>
                <li><a href="Temas.html">Temas</a></li>
                <li><a href="Test.html">Test<br> Emocional</a></li>
                <li><a href="SaludFisica.html">Salud Física</a></li>
                <li><a href="Consejos.html">Consejos</a></li>
                <li><a href="Ayuda.php">Ayuda</a></li>
                <li><a href="Sobre.html">¿Quiénes Somos?</a></li>

            </ul>

        </nav>
    </header>


    <main>


        <section class="Contenido">
            <div class="Texto">
                <h1>Cuida tu mente</h1>
                <h3>
                    Bienvenido a Mente Sana Ayax<br>
                    Tu bienestar emocional también importa.
                </h3><br><br>
                <h2>¿Qué es la salud mental?</h2>

                <p>
                    La salud mental es un estado de bienestar en el que una
                    persona puede hacer frente a las demandas de la vida diaria,
                    trabajar de manera productiva y contribuir a su comunidad.
                    Implica el equilibrio emocional, la capacidad de manejar
                    el estrés, mantener relaciones saludables y tomar
                    decisiones informadas.
                </p>
            </div>

            <img src="ImagenPrincipal.png" alt="Imagen de salud mental">


        </section>

        <div class="ContenedorBoton">

            <button class="Boton" onclick="window.location.href='Temas.html'">Conocer Temas</button><br><br>

        </div>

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



</body>

</html>
```
<img width="1890" height="949" alt="image" src="https://github.com/user-attachments/assets/8cd3ae1d-f483-482e-ba31-3029f5b13d5b" />


###Creación del archivo Temas.html 
**En el cual se muestran varios temas**
<img width="1894" height="948" alt="image" src="https://github.com/user-attachments/assets/e13ff626-10af-426c-8b17-4c306b41bbe2" />


###Creación del archivo SaludFisica.


###Creación del archivo Calculadora.js .
**Da consejos sobre la salud fisica
Permite calcular el IMC**

<img width="1896" height="950" alt="image" src="https://github.com/user-attachments/assets/d6508d35-f957-4d77-b228-a76dd88dd3d0" />


###Creación del archivo Consejos.html 
**Muestra consejos**

<img width="1896" height="950" alt="image" src="https://github.com/user-attachments/assets/af8250c5-5952-4e48-bb7a-f91f08cef4ca" />


###Creación del archivo Ayuda.php
**Guarda registros**
###Creación de la base de datos
```
CREATE TABLE solicitudes_ayuda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad TINYINT UNSIGNED NOT NULL,
    carrera VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    mensaje VARCHAR(1000) NOT NULL,
    consentimiento TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SELECT @@hostname, @@port, CURRENT_USER();

select * from solicitudes_ayuda;
```

###Creación del archivo Test.html
**Formulario para un diagnóstico**
<img width="1084" height="543" alt="image" src="https://github.com/user-attachments/assets/41bcd346-dae9-4c47-b33f-a3f9f39a4b5b" />

###Creación del archivo Sobre.html
**Contiene información de quienes hicieron la página**
<img width="1897" height="956" alt="image" src="https://github.com/user-attachments/assets/fa47b9a1-3da4-408a-b258-27516d10ec80" />

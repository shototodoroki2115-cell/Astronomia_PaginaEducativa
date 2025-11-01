<?php
session_start(); // Inicia la sesión

// Ejemplo: si el usuario inició sesión en IniciarSesion.php, ahí se guarda $_SESSION['usuario']
// Así sabremos si está logueado o no.
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>PaginaEduc1</title>
  <style>
    body {
      background-color: #0b1d3f;
      color: #e0e0e0;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    /* ---- Encabezado con el botón de sesión ---- */
    header {
      background: rgba(0,0,0,0.2);
      display: flex;
      justify-content: flex-end; /* mantiene el botón a la derecha */
      align-items: center;
      padding: 15px 40px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 10;
    }


    .btn {
      border: 2px solid #fff;
      color: #fff;
      background: transparent;
      padding: 8px 16px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
      margin-left: 10px;
    }

    .btn:hover {
      background: #fff;
      color: #4b6cb7;
    }

    .logo {
    height: 30px; /* tamaño del logo */
  width: auto;
  position: absolute; /* lo mantiene a la izquierda */
  left: 30px; /* separa del borde */
  top: 8px; /* lo alinea con el header */
  box-shadow: none; /* sin sombra */
  filter: none; /* sin filtros ni efectos */
  border: none; /* sin borde */
  background: none; /* sin fondo */
    }

    h1 {
      color: #d9a0ff;
      text-align: center;
      margin-top: 100px; /* deja espacio para el header fijo */
    }

    p {
      text-align: justify;
      margin: 20px auto;
      max-width: 900px;
      line-height: 1.6;
    }

    img {
      width: 600px;
      max-width: 90%;
      height: auto;
      margin: 20px 0;
      border-radius: 8px;
      box-shadow: 2px 2px 8px rgba(0,0,0,0.5);
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

button {
      cursor: pointer; /* cambia cuando pasas por encima */
      padding: 12px 24px; /* tamaño del botón */
      background-color: #3a4a70; /* color  */
      color: #ffffff; /* texto blanco */
      border: 1px solid #5c6e91; /* borde un poco más claro */
      border-radius: 12px; /* bordes redondeados */
      box-shadow: 2px 2px 5px rgba(0,0,0,0.3); /* sombrita */
      font-size: 16px; /* tamaño del texto */
      margin: 20px 0; /* espacio alrededor del botón */
      transition: all 0.2s ease; /* para que el cambio del hover se vea suave */
    }

     /* Efecto hover cuando paso el mouse por encima del botón */
    button:hover {
      background-color: #5c6e91; /* Cambio leve al pasar el mouse */
        box-shadow: 3px 3px 7px rgba(0,0,0,0.4); /* sombra más fuerte */
    }


    /* ---- Botón centrado de índice ---- */
    .boton-indice {
      display: flex;
      justify-content: center; /* centra horizontalmente */
      align-items: center;
      margin-top: 30px;
    }

   
    h5 {
      text-align: left;
      margin-left: 20px;
    }

    
  </style>
</head>
<body>

  <header>

    <img src="logo.png" alt="Logo de la pagina web" class="logo">

     <?php if(isset($_SESSION['usuario'])): ?>
      <span style="margin-right:20px;">👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
      <a href="CerrarSesion.php" class="btn">Cerrar sesión</a>
    <?php else: ?>
      <a href="IniciarSesion.html" class="btn">Iniciar sesión</a>
    <?php endif; ?>
  </header>

	<!-- el título principal -->
	<center>
		<h1>LA ASTRONOMIA</h1><!--h1 es el tamaño de letra más grande para títuos-->
	</center>

	<p style="text-align: justify;"><!--Justifica el texto-->
		<p>La astronomía es la ciencia que se encarga del estudio de las estrellas, los planetas, las galaxias, las nebulosas, los asteroides, los cometas y otros fenómenos cósmicos. Busca comprender la formación y evolución de las estrellas y los planetas, conocer el origen del universo, estudiar la estructura y dinámica de las galaxias e investigar la naturaleza de los agujeros negros y la materia oscura que forman parte del espacio. </p>
		<p>Se trata de una de las ciencias más antiguas, y su práctica se remonta a la Antigüedad, pues los seres humanos han observado el cielo y los astros desde tiempos 	prehistóricos. Con el paso del tiempo y el avance de la tecnología, estas observaciones pudieron perfeccionarse, llegar a lugares más lejanos y volverse más precisas.</p>
		<p> Además, la astronomía también ha contribuido al desarrollo de tecnologías como los telescopios espaciales y los sistemas de posicionamiento global (GPS).</p>
	</p>

	<img src="astronomia.jpg" alt="Imagen de astronomía">

  <div class="boton-indice">
    <a href="PaginaEduc2.html"><button>ÍNDICE</button></a>
  </div>

  <h5><p align="left">Creado por: Technology towards the future</p></h5>

</body>
</html>
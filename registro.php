<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">	
		<title> &#127748 Registrarme</title>
		
		<!-- VÍNCULOS CSS -->
		<!-- Latest compiled and minified CSS -->
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
		<!-- Font Awesome -->
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
		<!-- Fuente Open Sans y Ubuntu -->
		<link href="https://fonts.googleapis.com/css?family=Open+Sans:300|Ubuntu" rel="stylesheet">
		<!-- bootstrap datepicker -->
		<link rel="stylesheet" href="css/plugins/bootstrap-datepicker.standalone.min.css">
		<!-- jdSlider -->
		<link rel="stylesheet" href="css/plugins/jquery.jdSlider.css">
		<!-- Pano -->
		<link rel="stylesheet" href="css/plugins/jquery.pano.css">
		<!-- fullCalendar -->
		<link rel="stylesheet" href="css/plugins/fullcalendar.min.css">
		<!-- Hoja de estilo personalizada -->
		<link rel="stylesheet" href="css/styles.css">
		<!-- VÍNCULOS JS -->
		<!-- jQuery library -->
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<!-- Popper JS -->
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
		<!-- Latest compiled JavaScript -->
		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>
		<!-- bootstrap datepicker -->
		<!-- https://bootstrap-datepicker.readthedocs.io/en/latest/ -->
		<script src="js/plugins/bootstrap-datepicker.min.js"></script>
		<!-- https://easings.net/es# -->
		<script src="js/plugins/jquery.easing.js"></script>
		<!-- https://markgoodyear.com/labs/scrollup/ -->
		<script src="js/plugins/scrollUP.js"></script>
		<!-- jdSlider -->
		<!-- https://www.jqueryscript.net/slider/Carousel-Slideshow-jdSlider.html -->
		<script src="js/plugins/jquery.jdSlider-latest.js"></script>
		<!-- Pano -->
		<!-- https://www.jqueryscript.net/other/360-Degree-Panoramic-Image-Viewer-with-jQuery-Pano.html -->
		<script src="js/plugins/jquery.pano.js"></script>
		<!-- fullCalendar -->
		<!-- https://momentjs.com/ -->
		<script src="js/plugins/moment.js"></script>
		<!-- https://fullcalendar.io/docs/background-events-demo -->	
		<script src="js/plugins/fullcalendar.min.js"></script>


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hubballi&family=Open+Sans:wght@300&family=PT+Serif&display=swap" rel="stylesheet">
  
  </head>
  

  <body class=bg-dark>


<!-- VENTANA MODAL REGISTRO -->
<div  id="modalRegistro">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header bg-info text-white">
						<h4 class="modal-title">Registarse</h4>

						<?php
                if (isset($_REQUEST['registro'])) {
                    session_start();
                    $email = $_REQUEST['email'] ?? '';
                    $nombre = $_REQUEST['nombre'] ?? '';
                    $pasword = $_REQUEST['pass'] ?? '';
                    $pasword = md5($pasword);
                    include_once "conexion.php";
                    $con = mysqli_connect($host, $user, $pass, $db);
                    $query = "INSERT into clientes (nombre,email,pass) values ('$nombre','$email','$pasword')";
                    $res = mysqli_query($con, $query);
                    if ($res) {
                    ?>
                        <div class="alert alert-success" role="alert">
                            <strong>Registro exitoso</strong> 
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="alert alert-danger" role="alert">
                            Error de registro
                        </div>
                <?php
                    }
                }
                ?>
						<button type="button" class="close text-white"  onclick="window.location.href = 'index.php'"  >&times;</button>
					</div>
					<div class="modal-body">
						<!-- INGRESO CON REDES SOCIALES -->					
						<div class="d-flex">
							<div class="px-2 flex-fill">
								<p class="p-2 bg-primary text-center text-white">
									<i class="fab fa-facebook"></i>
									Ingreso con Facebook
								</p>
							</div>
							<div class="px-2 flex-fill">
								<p class="p-2 bg-danger text-center text-white">
									<i class="fab fa-google"></i>
									Ingreso con Google
								</p>
							</div>
						</div>
						<!-- REGISTRO DIRECTO -->
						<hr class="mt-0">
						<form>
							<div class="input-group mb-3">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="far fa-user"></i>
									</span>
								</div>
								<input type="text" class="form-control" placeholder="Nombre" name="nombre">
							</div>
							<div class="input-group mb-3">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="far fa-envelope"></i>
									</span>
								</div>
								<input type="email" class="form-control" placeholder="Email" name="email">
							</div>
							<div class="input-group mb-3">
								<div class="input-group-prepend">
									<span class="input-group-text">
										<i class="fas fa-unlock-alt"></i>
									</span>
								</div>
								<input type="password" class="form-control" placeholder="Contraseña" name="pass">
							</div>
							<input type="submit" class="btn btn-dark btn-block" value="Registrarse" name="registro">
						</form>
					</div>
					<div class="modal-footer">
						
						¿Ya tienes una cuenta registrada? | 

						<strong>

							<a href="login.php" >
								Ingresar
							</a>

						</strong>





					</div>
				</div>
			</div>
		</div>






  <script src="js/script.js"></script>
  </body>

  </html>
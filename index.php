<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">	
		<title> &#127748 Sunse</title>
		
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
		<link rel="stylesheet" href="css/style.css">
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
  
      
 
  
  
  
  <body>

  <?php
include_once "conexion.php";
$con = mysqli_connect($host, $user, $pass, $db);
?>


    <!-- HEADER -->
		<header class="container-fluid p-0 bg-white">
			<div class="container p-0">
				<div class="grid-container py-2">
					<!-- LOGO -->
					<div class="grid-item">
						<a href="index.php">
							<img src="img/logos.jpg" class="img-fluid">
						</a>
					</div>
					<div class="grid-item d-none d-lg-block"></div>
					<!-- CAMPANA Y RESERVA -->
					<div class="grid-item d-none d-lg-block bloqueReservas">
						<div class="py-2 campana-y-reserva mostrarBloqueReservas" modo="abajo">
							<i class="fas fa-concierge-bell lead mx-2"></i>
							<i class="fas fa-caret-up lead mx-2 flechaReserva"></i>
						</div>
						<!-- FORMULARIO DE RESERVAS -->
						<div class="formReservas py-1 py-lg-2 px-4">
							<div class="form-group my-4">
								<select class="form-control form-control-lg">
									<option>Tipo de cabaña</option>
									<option>Suite</option>
									<option>Especial</option>
									<option>Standar</option>
								</select>
							</div>
							<div class="form-group my-4">
								<select class="form-control form-control-lg">
									<option>Temática de la cabaña</option>
									<option>Oriental</option>
									<option>Contemporánea</option>
									<option>Africana</option>
									<option>Clásica</option>
									<option>Retro</option>
								</select>
							</div>
							<div class="row">
								<div class="col-6 input-group input-group-lg pr-1">
									<input type="text" class="form-control datepicker entrada" placeholder="Entrada">
									<div class="input-group-append">
										<span class="input-group-text p-2">
											<i class="far fa-calendar-alt small text-gray-dark"></i>
										</span>
									</div>
								</div>
								<div class="col-6 input-group input-group-lg pl-1">
									<input type="text" class="form-control datepicker salida" placeholder="Salida">
									<div class="input-group-append">
										<span class="input-group-text p-2">
											<i class="far fa-calendar-alt small text-gray-dark"></i>
										</span>
									</div>
								</div>
							</div>
							<input type="button" class="btn btn-block btn-lg my-4 text-white"  onclick="window.location.href = 'reservas.php'" value="Ver disponibilidad">
						</div>
					</div>
					<!-- INGRESO DE USUARIOS -->
					<div class="grid-item d-none d-lg-block mt-2">
						
						
						<?php
                                if (isset($_SESSION['idCliente']) == false) {
                                ?>
                                <a href="login.php"><i class="fas fa-user"></i></a>
                                <?php
                                } else {
									?>
                        
                                    <a  href="index.php?" class="dropdown-item">
                                        <i class="fas fa-user text-dark mr-2"></i>Hola <?php echo $_SESSION['nombreCliente']; ?>
                                    </a>
                                    <form action="index.php" method="post">
                                        <button name="accion" class="btn btn-danger dropdown-item" type="submit" value="cerrar">
                                            <i class="fas fa-door-closed text-danger mr-2"></i>Cerrar sesion
                                        </button>
                                    </form>
                                    <?php
                                    }
                                    
									?>

                        <?php
                        $mensaje = $_REQUEST['mensaje'] ?? '';
                        if ($mensaje) {
                        ?>
                            <div class="alert alert-primary alert-dismissible fade show" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    <span class="sr-only">Close</span>
                                </button>
                                <?php echo $mensaje; ?>
                            </div>
                        <?php
                        }
                        ?> 
					</div>
					<!-- SELECCIÓN DE IDIOMA -->
					<div class="grid-item d-none d-lg-block mt-1 idiomas">	
						<span class="border border-info float-left p-1 bg-info text-white idiomaEs">HO</span>
						<span class="border border-info float-left p-1 bg-white text-dark idiomaEn">TEL</span>
					</div>
					<!-- MENÚ HAMBURGUESA -->
					<div class="grid-item mt-1 mt-sm-3 mt-md-4 mt-lg-2 botonMenu">
						<i class="fas fa-bars lead"></i>
					</div>
				</div>
			</div>
		</header>
		<!-- MENÚ -->
		<nav class="menu container-fluid p-0">
			<ul class="nav nav-justified py-2">
				<li class="nav-item">
					<a class="nav-link text-white" href="#planes">Planes</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#habitaciones">Cabañas</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#pueblo">Recorrido</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#restaurante">Comidas</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#fotografias">Fotografias</a>
				</li>
				<li class="nav-item">
					<ul class="my-2 py-1">
						<li>
							<a href="#" target="_blank">
								<i class="fab fa-facebook-f text-white float-left mx-2"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="fab fa-twitter text-white float-left mx-2"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="fab fa-youtube text-white float-left mx-2"></i>
							</a>
						</li>
						<li>
							<a href="#" target="_blank">
								<i class="fab fa-instagram text-white float-left mx-2"></i>
							</a>
						</li>
					</ul>	
				</li>
			</ul>
		</nav>
		<!-- MENÚ MÓVIL -->
		<div class="menuMovil">
			
			<div class="row">
				
				<div class="col-6">
					
					<a href="#modalIngreso" data-toggle="modal">
						<i class="fas fa-user lead ml-3 mt-4"></i>
					</a>

				</div>	

				<div class="col-6">
					
					<div class="float-right mr-3 mt-3 mr-sm-5 mt-sm-4">
						
						<span class="border border-info float-left p-1 bg-info text-white idiomaEs">HO</span>
						<span class="border border-info float-left p-1 bg-white text-dark idiomaEn">TEL</span>

					</div>	

				</div>	

			</div>

			<div class="formReservas py-1 py-lg-2 px-4">
							
				<div class="form-group my-4">
					<select class="form-control form-control-lg">
						<option>Tipo de cabaña</option>
						<option>Suite</option>
						<option>Especial</option>
						<option>Standar</option>
					</select>
				</div>

				<div class="form-group my-4">
					<select class="form-control form-control-lg">
						<option>Temática de la habitación</option>
						<option>Oriental</option>
						<option>Contemporánea</option>
						<option>Africana</option>
						<option>Clásica</option>
						<option>Retro</option>
					</select>
				</div>

				<div class="row">
					
					<div class="col-6 input-group input-group-lg pr-1">
					
						<input type="text" class="form-control datepicker entrada" placeholder="Entrada">

						<div class="input-group-append">
							
							<span class="input-group-text p-2">
								<i class="far fa-calendar-alt small text-gray-dark"></i>
							</span>
						
						</div>

					</div>

					<div class="col-6 input-group input-group-lg pl-1">
					
						<input type="text" class="form-control datepicker salida" placeholder="Salida">

						<div class="input-group-append">
							
							<span class="input-group-text p-2">
								<i class="far fa-calendar-alt small text-gray-dark"></i>
							</span>
						
						</div>

					</div>

				</div>

				<input type="button" class="btn btn-block btn-lg my-4 text-white"  onclick="window.location.href = 'reservas.php'" value="Ver disponibilidad">
				
			</div>

			<ul class="nav flex-column mt-4 pl-4 mb-5">
				
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#planesMovil">Planes</a>
				</li>

				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#habitaciones">Cabañas</a>
				</li>

				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#pueblo">Recorrido</a>
				</li>

				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#restaurante">Comidas</a>
				</li>

				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#contactenos">Contáctenos</a>
				</li>

			</ul>

		</div>
		<!-- BANNER -->
		<div class="banner container-fluid p-0">
			<div class="jd-slider fade-slider">
				<div class="slide-inner">
					<ul class="slide-area">
						<li>					
							<img src="img/banner1.webp" width="100%">
						</li>
						<li>              	
							<img src="img/banner2.jpg" width="100%">
						</li>
						<li>               	
							<img src="img/banner3.jpg" width="100%">
						</li>
						<li>               	
							<img src="img/banner4.jpg" width="100%">
						</li>
					</ul>
				</div>
				<div class="controller d-none">
					<a class="auto" href="#">
						<i class="fas fa-play fa-xs"></i>
						<i class="fas fa-pause fa-xs"></i>
					</a>
					<div class="indicate-area"></div>
				</div>
				<div class="verMas text-center bg-white rounded-circle d-none d-lg-block" vinculo="#planes">
					<i class="fas fa-chevron-down"></i>	
				</div>
			</div>
		</div>
		<!-- PLANES -->
		<div class="planes container-fluid bg-white p-0" id="planes">
			
			<div class="container p-0">
				
				<div class="grid-container">
					
					<div class="grid-item">
						
						<h1 class="text-center py-3 py-lg-5 tituloPlan" tituloPlan="BIENVENIDO">BIENVENIDO</h1>

						<p class="text-muted text-left px-4 descripcionPlan" descripcionPlan="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Iure deleniti quidem minus voluptatibus repellendus error, excepturi quam, iste vitae tenetur fugiat possimus in. In iure cum facilis, saepe, libero accusantium.">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Iure deleniti quidem minus voluptatibus repellendus error, excepturi quam, iste vitae tenetur fugiat possimus in. In iure cum facilis, saepe, libero accusantium.</p>

					</div>

					<div class="grid-item d-none d-lg-block" data-toggle="modal" data-target="#modalPlanes">
						
						<figure class="text-center">
							
							<h1 descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quas suscipit quis eligendi voluptatibus dolore libero quasi delectus odit impedit optio eius corporis cumque numquam aliquid repudiandae quisquam dolor explicabo, totam.">PLAN ROMÁNTICO</h1>

						</figure>

						<img src="img/romantico.jpg" class="img-fluid" width="100%">


					</div>

					<div class="grid-item d-none d-lg-block" data-toggle="modal" data-target="#modalPlanes">
						
						<figure class="text-center">
							
							<h1 descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Placeat dicta fugiat nihil amet officiis, atque molestiae velit, quod repudiandae asperiores illum accusantium ullam, necessitatibus excepturi inventore, mollitia est vitae impedit.">PLAN LUNA DE MIEL</h1>

						</figure>

						<img src="img/lunademiel.png" class="img-fluid" width="100%">


					</div>

					<div class="grid-item d-none d-lg-block" data-toggle="modal" data-target="#modalPlanes">
						
						<figure class="text-center">
							
							<h1 descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Deserunt blanditiis nulla expedita nostrum vero. Laborum repudiandae numquam mollitia earum natus ut delectus quas, iste unde doloribus suscipit qui, voluptate perspiciatis.">PLAN AVENTURA</h1>

						</figure>

						<img src="img/aventura.png" class="img-fluid" width="100%">

					</div>

					<div class="grid-item d-none d-lg-block" data-toggle="modal" data-target="#modalPlanes">
						
						<figure class="text-center">
							
							<h1 descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nam quibusdam magni atque provident, quaerat libero harum possimus. Illum iure magni voluptate, quos amet! Ipsam, sit, sapiente. Cumque est officiis in!">PLAN SPA</h1>

						</figure>

						<img src="img/spa.png" class="img-fluid" width="100%">

					</div>
					
				</div>

			</div>

		</div>
		<!-- HABITACIONES -->
		<div class="habitaciones container-fluid bg-light" id="habitaciones">
			<div class="container">
				<h1 class="pt-4 text-center">CABAÑAS</h1>
				<div class="row p-4 text-center">
					<div class="col-12 col-lg-4 pb-3 px-0 px-lg-3">
						<a href="habitaciones.php">
							<figure class="text-center">
								<img src="img/suite.jpg" class="img-fluid" >
								<p class="small py-4 mb-0">Lorem ipsum dolor sit amet</p>
								<h3 class="py-2 text-gray-dark mb-0">DESDE $300 USD</h3>
								<h5 class="py-2 text-gray-dark border">Ver detalles <i class="fas fa-chevron-right ml-2"></i></h5>
								<h1 class="text-white p-3 mx-auto w-50 lead" style="background:#5ca77e">SUITE</h1>
							</figure>
						</a>
					</div>
					<div class="col-12 col-lg-4 pb-3 px-0 px-lg-3">
						<a href="habitaciones.php">
							<figure class="text-center">
								<img src="img/especial.jpg" class="img-fluid" >
								<p class="small py-4 mb-0">Lorem ipsum dolor sit amet</p>
								<h3 class="py-2 text-gray-dark mb-0">DESDE $200 USD</h3>
								<h5 class="py-2 text-gray-dark border">Ver detalles <i class="fas fa-chevron-right ml-2"></i></h5>
								<h1 class="text-white p-3 mx-auto w-50 lead" style="background:#441d3a">ESPECIAL</h1>
							</figure>
						</a>
					</div>
					<div class="col-12 col-lg-4 pb-3 px-0 px-lg-3">
						<a href="habitaciones.php">
							<figure class="text-center">
								<img src="img/standar.jpg" class="img-fluid" >
								<p class="small py-4 mb-0">Lorem ipsum dolor sit amet</p>
								<h3 class="py-2 text-gray-dark mb-0">DESDE $150 USD</h3>
								<h5 class="py-2 text-gray-dark border">Ver detalles <i class="fas fa-chevron-right ml-2"></i></h5>
								<h1 class="text-white p-3 mx-auto w-50 lead" style="background:#9fa73d">STANDAR</h1>
							</figure>
						</a>
					</div>
				</div>
			</div>
		</div>
		<!-- PLANES MÓVIL -->
		<div class="d-block d-lg-none planesMovil jd-slider bg-white" id="planesMovil">

			<h1 class="text-center py-3">PLANES</h1>

			<div class="slide-inner">
				
				<ul class="slide-area">
					
					<li>
						
						<a href="#modalPlanes" data-toggle="modal" descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quas suscipit quis eligendi voluptatibus dolore libero quasi delectus odit impedit optio eius corporis cumque numquam aliquid repudiandae quisquam dolor explicabo, totam.">
							
							<img src="img/plan-romantico.png">
							<h6 class="py-2 text-center">ROMÁNTICO</h6>

						</a>

					</li>

					<li>
						
						<a href="#modalPlanes" data-toggle="modal" descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Placeat dicta fugiat nihil amet officiis, atque molestiae velit, quod repudiandae asperiores illum accusantium ullam, necessitatibus excepturi inventore, mollitia est vitae impedit.">
							<img src="img/luna-de-miel.png">
							<h6 class="py-2 text-center">LUNA DE MIEL</h6>
						</a>

					</li>

					<li>
						
						<a href="#modalPlanes" data-toggle="modal" descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Deserunt blanditiis nulla expedita nostrum vero. Laborum repudiandae numquam mollitia earum natus ut delectus quas, iste unde doloribus suscipit qui, voluptate perspiciatis.">
							<img src="img/plan-aventura.png">
							<h6 class="py-2 text-center">AVENTURA</h6>
						</a>

					</li>

					<li>
						
					<a href="#modalPlanes" data-toggle="modal" descripcion="Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nam quibusdam magni atque provident, quaerat libero harum possimus. Illum iure magni voluptate, quos amet! Ipsam, sit, sapiente. Cumque est officiis in!">
							<img src="img/spa.jpg">
							<h6 class="py-2 text-center">SPA</h6>
						</a>

					</li>


				</ul>

				<a class="prev" href="#">
					<i class="fas fa-angle-left text-muted"></i>
				</a>

				<a class="next" href="#">
					<i class="fas fa-angle-right text-muted"></i>
				</a>

			</div>

			<div class="controller">

				<div class="indicate-area"></div>

			</div>
					
		</div>
		<!-- RECORRIDO POR EL PUEBLO -->
		<div class="recorridoPueblo container-fluid bg-white pb-5" id="pueblo">
			<div class="container">
				<h1 class="pt-5 text-center">RECORRIDO </h1>	
					<div class="jd-slider slidePueblo">
						<div class="slide-inner">
							<ul class="slide-area">
								<li>
									<div class="grid-container pt-4 pb-1 pb-lg-3 px-0 px-lg-5">
										<div class="grid-item">
											<img src="img/recorrido1.jpg" class="img-fluid" width="100%">
										</div>
										<div class="grid-item">
											<h1 class="mt-4 mb-0 my-lg-2">LOREM IPSUM</h1>
											<p class="small p-3">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo velit quis iusto magnam cupiditate dolorum repudiandae tempore cum minus eos a iure, officiis, eius, consequuntur unde nulla, enim quibusdam beatae.</p>
										</div>
										<div class="grid-item d-none d-lg-block">
											<img src="img/recorrido2.jpg" class="img-fluid" width="100%">
										</div>
									</div>
								</li>
								<li>
									<div class="grid-container pt-4 pb-1 pb-lg-3 px-0 px-lg-5">
										<div class="grid-item">
											<img src="img/recorrido3.jpg" class="img-fluid" width="100%">
										</div>
										<div class="grid-item">
											<h1 class="mt-4 mb-0 my-lg-2">LOREM IPSUM</h1>
											<p class="small p-3">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo velit quis iusto magnam cupiditate dolorum repudiandae tempore cum minus eos a iure, officiis, eius, consequuntur unde nulla, enim quibusdam beatae.</p>
										</div>
										<div class="grid-item d-none d-lg-block">
											<img src="img/recorrido4.jpg" class="img-fluid" width="100%">
										</div>
									</div>
								</li>	
								<li>
									<div class="grid-container pt-4 pb-1 pb-lg-3 px-0 px-lg-5">
										<div class="grid-item">
											<img src="img/recorrido5.jpg" class="img-fluid" width="100%">
										</div>
										<div class="grid-item">
											<h1 class="mt-4 mb-0 my-lg-2">LOREM IPSUM</h1>
											<p class="small p-3">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo velit quis iusto magnam cupiditate dolorum repudiandae tempore cum minus eos a iure, officiis, eius, consequuntur unde nulla, enim quibusdam beatae.</p>
										</div>
										<div class="grid-item d-none d-lg-block">
											<img src="img/recorrido6.jpg" class="img-fluid" width="100%">
										</div>
									</div>
								</li>
							</ul>
						</div>
						<a class="d-none d-md-block prev" href="#">
							<i class="fas fa-angle-left fa-2x" style="color:#3E92BD"></i>
						</a>
						<a class="d-none d-md-block next" href="#">
							<i class="fas fa-angle-right fa-2x" style="color:#3E92BD"></i>
						</a>
						<div class="controller">
							<div class="indicate-area"></div>
						</div>
					</div>	
			</div>
		</div>
		<!-- RESTAURANTE -->
		<div class="fondoRestaurante container-fluid">
		</div>
		<div class="restaurante container-fluid pt-5" id="restaurante">
			<div class="container">
				<div class="grid-container">
					<div class="grid-item carta">
						<div class="row p-1 p-lg-5">
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida1.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>
							</div>
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida2.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>
							</div>
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida3.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>	
							</div>
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida4.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>			
							</div>
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida5.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>
							</div>
							<div class="col-6 col-md-4 text-center p-1">
								<img src="img/comida6.jpg" class="img-fluid w-50 rounded-circle">
								<p class="py-2">Lorem ipsum dolor sit amet consectetur</p>			
							</div>
							<div class="col-12 text-center d-block d-lg-none">
								<button class="btn btn-dark text-uppercase mb-5 volverCarta">Volver</button>
							</div>
						</div>
					</div>
					<div class="grid-item bloqueRestaurante">
						<h1 class="mt-4 my-lg-5">COMIDAS</h1>
						<p class="p-4 my-lg-5">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Explicabo beatae nemo, saepe iusto, voluptas fuga. Nesciunt tempora nobis quia, officia at corporis sint sunt saepe quod labore hic iusto totam.</p>
						<button class="btn btn-dark text-uppercase mb-5 verCarta">Ver la carta</button>
					</div>
				</div>		
			</div>
		</div>
		<div class=" container-fluid bg-white py-4">
		<!-- about us -->
  		<!-- menu -->
		<section class="featured_boks" id="Featured">
    
    <h1> Foto <span>grafias</span></h1>

    <div class="featured_book_box">


        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla1.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
               
                
            </div>               

        </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla2.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
               
            </div>               

        </div>


        <div class="featured_book_card" id="fotografias">

            <div class="featurde_book_img">
                <img src="img/isla3.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
                
            </div>               

        </div>
        
		<div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla4.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
              
            </div>               

        </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla5.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
                
            </div>               

        </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla6.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
              
            </div>               

        </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla7.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
               
            </div>               

        </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla8.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
               
            </div>               

        </div>
        <div class="featured_book_card">

          <div class="featurde_book_img">
              <img src="img/isla9.jpg">
          </div>

          <div class="featurde_book_tag">
              <h2>Real Plum Ice Cream</h2>
              <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
              <div class="categories"><i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-regular fa-star"></i></div>
              
          </div>               

      </div>
        <div class="featured_book_card">

            <div class="featurde_book_img">
                <img src="img/isla10.jpg">
            </div>

            <div class="featurde_book_tag">
                <h2>Real Plum Ice Cream</h2>
                <p class="writer">Camilo A.Carreño WEB DEVELOPER</p>
                <div class="categories"><i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star"></i></div>
               
					
            </div>               

        </div>
        <div class="featured_book_card">

          <div class="featurde_book_img">
              <img src="img/isla11.jpg">
          </div>

          <div class="featurde_book_tag">
              <h2>Real Plum Ice Cream</h2>
              <p class="writer">Camilo Aaaaaaaaa.Carreño WEB DEVELOPER</p>
              <div class="categories"><i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i>
                  <i class="fa-solid fa-star"></i></div>
             
          </div>               

      </div>

    </div>

</section>

</div>
		<!-- MAPA -->
		<div class="mapa container-fluid bg-white p-0">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253403.942665359!2d-73.24080012140331!3d7.075272908862748!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e683fb13b269a6b%3A0x80880267f96c17cd!2sALQUILAMOS%20CABA%C3%91AS%20CAMPESTRES%20Y%20APARTAMENTOS%20AMOBLADOS!5e0!3m2!1ses-419!2sco!4v1647480702532!5m2!1ses-419!2sco" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
			<div class=" p-4 info"> 
				<h3 class="mt-4"><strong>Visítanos</strong></h3>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
				<p>
				Apple inc.<br>
				Infinte Loop.<br>
				Cupertino, CA 95014<br>
				408-996-1010
				</p>
				<p class="pb-4">Email: info@apple.com<br>
				Tel: 1-800-676-2775</p>
			</div>	
		</div>
		<!-- FOOTER -->
		<footer class="container-fluid p-0">
			<div class="grid-container">
				<div class="grid-item d-none d-lg-block pt-2"></div>
				<div class="grid-item d-none d-lg-block pt-2">
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Placeat.</p>
				</div>
				<div class="grid-item pt-2">
					<ul class="py-1">
						<li>
							<a href="#" target="_blank"><i class="fab fa-facebook-f lead text-white float-left mx-3"></i></a>
						</li>
						<li>
							<a href="#" target="_blank"><i class="fab fa-twitter lead text-white float-left mx-3"></i></a>
						</li>
						<li>
							<a href="#" target="_blank"><i class="fab fa-youtube lead text-white float-left mx-3"></i></a>
						</li>
						<li>
							<a href="#" target="_blank"><i class="fab fa-instagram lead text-white float-left mx-3"></i></a>
						</li>	
					</ul>	
				</div>
			</div>
		</footer>
		<!-- REDES SOCIALES MÓVIL -->
		<ul class="redesMovil p-2 nav nav-justified">
			<li class="nav-item">
				<a href="#" target="_blank"><i class="fab fa-facebook-f lead text-white"></i></a>
			</li>
			<li class="nav-item">
				<a href="#" target="_blank"><i class="fab fa-twitter lead text-white"></i></a>
			</li>
			<li class="nav-item">
				<a href="#" target="_blank"><i class="fab fa-youtube lead text-white"></i></a>
			</li>
			<li class="nav-item">
				<a href="#" target="_blank"><i class="fab fa-instagram lead text-white"></i></a>
			</li>	
		</ul>	
		<!-- VENTANA MODAL PLANES -->
		<div class="modal" id="modalPlanes">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title"></h4>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>
					<div class="modal-body">
						<img src="" class="img-thumbnail">
						<p class="py-3"></p>
						<div class="text-center">
							<a href="habitaciones.php" class="btn btn-primary text-center">Separa tu habitación</a>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
					</div>
				</div> 	
			</div>
		</div>
		
		
		<script src="js/script.js"></script>
  </body>

  </html>
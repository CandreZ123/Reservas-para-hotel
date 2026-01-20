<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">	
		<title> &#127748 Cabañas</title>
		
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
		<link rel="stylesheet" href="css/habitaciones.css">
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

		<!--Fuente-->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Hubballi&family=Open+Sans:wght@300&family=PT+Serif&display=swap" rel="stylesheet">
  
	</head>
	<body>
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
					<a class="nav-link text-white" href="#habitaciones">Habitaciones</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#multimedia">Multimedia</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#pueblo">recorrido</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#testimonios">Testimonios</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white" href="#recorrido-virtual">Recorrido virtual</a>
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
			<ul class="nav flex-column mt-4 pl-4 mb-5">
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#planesMovil">Planes</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#habitaciones">Habitaciones</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#pueblo">Recorrido por el pueblo</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#restaurante">Restaurante</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-white my-2" href="#contactenos">Contáctenos</a>
				</li>
			</ul>
		</div>
		<!-- BANNER-INTERIOR -->
		<div class="bannerInterior container-fluid bg-white p-0 d-none d-lg-block">
			<figure>
				<img src="img/banner1.webp" class="img-fluid" width="100%">
			</figure>
		</div>
		<!-- INFO HABITACIÓN -->
		<div class="infoHabitacion container-fluid bg-white p-0 pb-5">
			<div class="container">
				<div class="row">
					<!-- BLOQUE IZQ -->					
					<div class="col-12 col-lg-8 colIzqHabitaciones p-0">
						<!-- CABECERA HABITACIONES -->						
						<div class="pt-4 cabeceraHabitacion">
							<a href="index.php" class="float-left lead text-white pt-1 px-3">
								<h5><i class="fas fa-chevron-left"></i> Regresar</h5>
							</a>
							<h2 class="float-right text-white px-3 categoria">SUITE</h2>
							<div class="clearfix"></div>
							<ul class="nav nav-justified mt-lg-4">	
								<li class="nav-item">
									<a class="nav-link text-white active" href="#">
										<i class="fas fa-chevron-right"></i> Oriental
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="#">Contemporánea</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="#">Africana</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="#">Clásica</a>
								</li>
								<li class="nav-item">
									<a class="nav-link text-white" href="#">Retro</a>
								</li>
							</ul>
						</div>
						<!-- MULTIMEDIA HABITACIONES -->
						<!-- SLIDE  -->
						<section class="jd-slider mb-3 my-lg-3 slideHabitaciones" id="habitaciones">
							<div class="slide-inner">
								<ul class="slide-area">
									<li>	
										<img src="img/oriental.jpg" class="img-fluid">
									</li>
									<li>	
										<img src="img/oriental.jpg" class="img-fluid">
									</li>
									<li>	
										<img src="img/oriental.jpg" class="img-fluid">
									</li>							
								</ul>
							</div>
								<a class="prev d-none d-lg-block" href="#">
									<i class="fas fa-angle-left fa-2x"></i>
								</a>
								<a class="next d-none d-lg-block" href="#">
									<i class="fas fa-angle-right fa-2x"></i>
								</a>
								<div class="controller d-block d-lg-none">

									<div class="indicate-area"></div>
								</div>
						</section>
						<!-- VIDEO  -->
						<section class="mb-3 my-lg-3 videoHabitaciones d-none" >
						<iframe width="100%" height="380" src="https://www.youtube.com/embed/JTu790_yyRc" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
						</section>
						<!-- 360 GRADOS -->
						<section class="mb-3 my-lg-3 360Habitaciones d-none" >
							<div id="myPano" class="pano">
								<div class="controls">
									<a href="#" class="left">&laquo;</a>
									<a href="#" class="right">&raquo;</a>
								</div>
							</div>		
						</section>
						<!-- DESCRIPCIÓN HABITACIONES -->
						<div class="descripcionHabitacion px-3" id="multimedia">
							<h1 class="colorTitulos float-left">ORIENTAL SUITE</h1>
							<div class="float-right pt-2">
								<button type="button" class="btn btn-default" vista="fotos"><i class="fas fa-camera"></i> Fotos</button>
								<button type="button" class="btn btn-default" vista="video"><i class="fab fa-youtube"></i> Video</button>
								<button type="button" class="btn btn-default" vista="360"><i class="fas fa-video"></i> 360°</button>
							</div>
							<div class="clearfix mb-4"></div>	
							<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cum sit, quia blanditiis fugiat nam libero possimus totam modi sint autem repellat fugit dicta est pariatur? Ut aut vel ad sapiente. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Beatae, reprehenderit! Deserunt laborum dolorum deleniti molestiae quae vitae animi ratione nihil, minus ut quibusdam incidunt voluptate eos sed id repudiandae ex.
							</p>	
							<p >Lorem ipsum dolor sit amet, consectetur adipisicing elit. Cum sit, quia blanditiis fugiat nam libero possimus totam modi sint autem repellat fugit dicta est pariatur? Ut aut vel ad sapiente. Lorem ipsum dolor sit amet, consectetur adipisicing elit. Beatae, reprehenderit! Deserunt laborum dolorum deleniti molestiae quae vitae animi ratione nihil, minus ut quibusdam incidunt voluptate eos sed id repudiandae ex.
							</p>
							<br>
							<h3>PLAN CONTINENTAL</h3>
							<p>(Precio x pareja 1 día 1 noche, incluye: desayuno)<br>
							Temporada Baja:$300 USD<br>
							Temporada Alta $350 USD</p>	
							<br>
							<h3>PLAN AMERICANO</h3>
							<p>(Precio x pareja 1 día 1 noche, incluye: cena, desayuno, almuerzo)<br>
							Temporada Baja:$380 USD<br>
							Temporada Alta $420 USD</p>
							<br>
							<p>Hora de entrada (Check in) 3:00 pm | Hora de salida (Check out) 1:00 pm</p>
							<div class="container">
								<div class="row py-2" style="background:#28013f">
									<div class="col-6 col-md-3 input-group pr-1">
										<input type="text" class="form-control datepicker entrada" placeholder="Entrada">
										<div class="input-group-append">
											<span class="input-group-text"><i class="far fa-calendar-alt small text-gray-dark"></i></span>
										</div>
									</div>
									<div class="col-6 col-md-3 input-group pl-1">
										<input type="text" class="form-control datepicker salida" placeholder="Salida">
										<div class="input-group-append">
											<span class="input-group-text"><i class="far fa-calendar-alt small text-gray-dark"></i></span>
										</div>
									</div>
									<div class="col-12 col-md-6 mt-2 mt-lg-0 input-group">
										<a href="reservas.php" class="w-100">
											<input type="button" class="btn btn-block btn-md text-white" value="Ver disponibilidad" style="background:black">	
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- BLOQUE DER -->
					<div class="col-12 col-lg-4 colDerHabitaciones">
						<h2 class="colorTitulos">SUITE INCLUYE:</h2>
						<ul>
							<li>
								<h5>
									<i class="fas fa-bed w-25 colorTitulos"></i> 
									<span class="text-dark small">cama 2 x 2</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-tv w-25 colorTitulos"></i> 
									<span class="text-dark small">TV de 42"</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-tint w-25 colorTitulos"></i> 
									<span class="text-dark small">Agua caliente</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-water w-25 colorTitulos"></i> 
									<span class="text-dark small">Jacuzzi</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-toilet w-25 colorTitulos"></i> 
									<span class="text-dark small">Baño privado</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-couch w-25 colorTitulos"></i>
									<span class="text-dark small"> Sofá</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="far fa-image w-25 colorTitulos"></i> 
									<span class="text-dark small">Balcón</span>
								</h5>
							</li>
							<li>
								<h5>
									<i class="fas fa-wifi w-25 colorTitulos"></i> 
									<span class="text-dark small">Servicio Wifi</span>
								</h5>
							</li>
						</ul>
						<!-- HABITACIONES -->
						<div class="habitaciones">
							<div class="container">
								<div class="row">
									<div class="col-12 pb-3 px-0 px-lg-3">
										<a href="habitaciones.php">
											<figure class="text-center">
												<img src="img/banner2.jpg" class="img-fluid" width="100%">
												<p class="small py-4 mb-0">Lorem ipsum dolor sit amet, consectetur</p>
												<h3 class="py-2 text-gray-dark mb-0">DESDE $200 USD</h3>
												<h5 class="py-2 text-gray-dark border">Ver detalles <i class="fas fa-chevron-right ml-2"></i></h5>
												<h1 class="text-white p-3 mx-auto w-50 lead" style="background:#197DB1">ESPECIAL</h1>
											</figure>
										</a>
									</div>
									<div class="col-12 pb-3 px-0 px-lg-3">
										<a href="habitaciones.php">
											<figure class="text-center">
												<img src="img/banner3.jpg" class="img-fluid" width="100%">
												<p class="small py-4 mb-0">Lorem ipsum dolor sit amet, consectetur</p>
												<h3 class="py-2 text-gray-dark mb-0">DESDE $150 USD</h3>
												<h5 class="py-2 text-gray-dark border">Ver detalles <i class="fas fa-chevron-right ml-2"></i></h5>
												<h1 class="text-white p-3 mx-auto w-50 lead" style="background:#2F7D84">STANDAR</h1>
											</figure>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- TESTIMONIOS -->
		<div class="testimonios container-fluid py-5 text-dark" id="testimonios">
			<div class="container mb-3">
				<h1 class="text-center py-5">TESTIMONIOS</h1>
				<div class="row">
					<div class="col-12 col-lg-3 text-center p-4">
						<img src="img/foto1.jpeg" class="img-fluid rounded-circle">
						<h4 class="py-4">Lorem ipsum dolor</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita eveniet veniam, ut praesentium alias aut suscipit sed cupiditate quam ab totam autem, doloremque quasi. Temporibus, dicta. Odit labore dolore deleniti.</p>
					</div>
					<div class="col-12 col-lg-3 text-center p-4">
						<img src="img/foto2.jpg" class="img-fluid rounded-circle">
						<h4 class="py-4">Lorem ipsum dolor</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita eveniet veniam, ut praesentium alias aut suscipit sed cupiditate quam ab totam autem, doloremque quasi. Temporibus, dicta. Odit labore dolore deleniti.</p>
					</div>
					<div class="col-12 col-lg-3 text-center p-4">
						<img src="img/foto3.jpg" class="img-fluid rounded-circle">
						<h4 class="py-4">Lorem ipsum dolor</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita eveniet veniam, ut praesentium alias aut suscipit sed cupiditate quam ab totam autem, doloremque quasi. Temporibus, dicta. Odit labore dolore deleniti.</p>
					</div>
					<div class="col-12 col-lg-3 text-center p-4">
						<img src="img/foto4.jpg" class="img-fluid rounded-circle">
						<h4 class="py-4">Lorem ipsum dolor</h4>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Expedita eveniet veniam, ut praesentium alias aut suscipit sed cupiditate quam ab totam autem, doloremque quasi. Temporibus, dicta. Odit labore dolore deleniti.</p>
					</div>
				</div>
				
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
							<i class="fas fa-angle-right fa-2x" style="color:#04795b"></i>
						</a>

						<div class="controller">
							<div class="indicate-area"></div>
						</div>

					</div>	
			
			</div>

		</div>
		
		<!-- RRECORRIDO VIRTUAL -->
		<div class="contactenos container-fluid bg-white py-4" id="recorrido-virtual">
			<div class="container text-center">
				<h1 class="py-sm-4">RECORRIDO VIRTUAL</h1>
				
        		
					<iframe src="https://storage.net-fs.com/hosting/6596264/4/?utm_source=thirdpartywebsite&utm_medium=email&utm_campaign=Tivoli_Marina_Vilamoura_Virtual_Tour&utm_term=corporatetivoli&utm_content=ThirdPartyWebsite" width="100%" height="700" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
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
							<a href="habitaciones.html" class="btn btn-primary text-center">Separa tu habitación</a>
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


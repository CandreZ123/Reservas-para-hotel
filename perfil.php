<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">	
		<title> &#127748 Perfil</title>
		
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
		<link rel="stylesheet" href="css/reservas.css">
		<link rel="stylesheet" href="css/perfil.css">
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

        <!--fuente-->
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
									<option>Premium</option>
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
					<a class="nav-link text-white" href="#contactenos">Contáctenos</a>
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
						<option>Tipo de Cabaña</option>
						<option>Premium</option>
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
		<!-- BANNER INTERIOR -->
		<div class="bannerInterior container-fluid bg-white p-0 d-none d-lg-block">
			<figure>
				<img src="img/banner1.webp" class="img-fluid" width="100%">
			</figure>
		</div>
		<!-- INFO PERFIL -->
		<div class="infoPerfil container-fluid bg-white p-0 pb-5 mb-5">
			<div class="container">
				<div class="row">
					<!-- BLOQUE IZQ -->					
					<div class="col-12 col-lg-3 colIzqPerfil p-0 px-lg-3">
						<div class="cabeceraPerfil pt-4">
							<a href="reservas.php" class="float-left lead text-white pt-1 px-3 mb-4">
								<h5><i class="fas fa-chevron-left"></i> Regresar</h5>
							</a>
							<div class="clearfix"></div>
							<h1 class="text-white p-2 pb-lg-5 text-center text-lg-left">MI PERFIL</h1>	
						</div>
						<!-- PERFIL -->
						<div class="descripcionPerfil">
							<figure class="text-center">
								<img src="img/usuario.jpg" class="img-fluid w-50">
							</figure>
							<div id="accordion">
								<div class="card">
									<div class="card-header">
										<a class="card-link" data-toggle="collapse" href="#collapseOne">
											MIS RESERVAS
										</a>
									</div>
									<div id="collapseOne" class="collapse show" data-parent="#accordion">
										<ul class="card-body p-0">
											<li class="px-2" style="background:#45014b"> 3 Por vencerse</li>
											<li class="px-2 text-white" style="background:#03503d"> 0 vencidas</li>
										</ul>
										<!-- TABLA RESERVAS MÓVIL -->
										<div class="d-lg-none d-flex py-2">
											<div class="p-2 flex-grow-1">
												<h5>Premium actual</h5>
												<h5 class="small text-gray-dark"> del 12.05.2022 al 17.07.2022 </h5>
											</div>
											<div class="p-2">
												<button type="button" class="btn btn-dark btn-sm text-white"><i class="fas fa-pencil-alt"></i></button>
												<button type="button" class="btn btn-warning btn-sm text-white"><i class="fas fa-eye"></i></button>
											</div>
										</div>
										<hr class="my-0">
										<div class="d-lg-none d-flex py-2">
											<div class="p-2 flex-grow-1">
												<h5>Premium actual</h5>
												<h5 class="small text-gray-dark">del 12.05.2022 al 17.07.2022</h5>
											</div>
											<div class="p-2">
												<button type="button" class="btn btn-dark btn-sm text-white"><i class="fas fa-pencil-alt"></i></button>
												<button type="button" class="btn btn-warning btn-sm text-white"><i class="fas fa-eye"></i></button>
											</div>
										</div>
									</div>
								</div>
								<div class="card">
									<div class="card-header">
										<a class="collapsed card-link" data-toggle="collapse" href="#collapseTwo">
											MIS DATOS
										</a>
									</div>
									<div id="collapseTwo" class="collapse" data-parent="#accordion">
										<div class="card-body p-0">
											<ul class="list-group">
												<li class="list-group-item small">Camilo Andres Carreño</li>
												<li class="list-group-item small">candrescarreno@uts.edu.co</li>
												<li class="list-group-item small">
													<button class="btn btn-dark btn-sm">Cambiar Contraseña</button>
												</li>
												<li class="list-group-item small">
													<button class="btn btn-primary btn-lg">Cambiar Imagen</button>
												</li>
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- BLOQUE DER -->
					<div class="col-12 col-lg-9 colDerPerfil">
						<div class="row">
							<div class="col-6 d-none d-lg-block">
								<h4 class="float-left">Hello Silvio</h4>
								<h4 class="float-right"> | <span class="colorTitulos">Salir</span></h4>
							</div>
							<div class="col-6 d-none d-lg-block"></div>
							<div class="col-12 mt-3">
								<table class="table table-striped">
								<thead>
								<tr>
									<th>#</th>
									<th>Cabaña</th>
									<th>Fecha de Ingreso</th>
									<th>Fecha de Salida</th>
									<th>Comentarios</th>
								</tr>
								</thead>
								<tbody>
								<tr>
									<td>1</td>
									<td>Premium actual</td>
									<td>15.08.2022</td>
									<td>06.02.2022</td>
									<td>
										<button type="button" class="btn btn-dark text-white"><i class="fas fa-pencil-alt"></i></button>
										<button type="button" class="btn btn-info text-white"><i class="fas fa-eye"></i></button>
									</td>
								</tr>
								<tr>
									<td>2</td>
									<td>Especial city season</td>
									<td>10.08.2022</td>
									<td>17.07.2022</td>
									<td>
										<button type="button" class="btn btn-dark text-white"><i class="fas fa-pencil-alt"></i></button>
										<button type="button" class="btn btn-info text-white"><i class="fas fa-eye"></i></button>
									</td>
								</tr>
								<tr>
									<td>3</td>
									<td>Suite Clásica</td>
									<td>12.05.2022</td>
									<td>07.09.2022</td>
									<td>	
										<button type="button" class="btn btn-dark text-white"><i class="fas fa-pencil-alt"></i></button>
										<button type="button" class="btn btn-info text-white"><i class="fas fa-eye"></i></button>
									</td>
								</tr>
								</tbody>
							</table>
							</div>
						</div>
					</div>
				</div>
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
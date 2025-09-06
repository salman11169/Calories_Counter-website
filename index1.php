<!DOCTYPE html>
<html lang="en">
	<!-- This Website Created By : Ardan Anjung Kusuma
	AI Final Project -->
<head>
	<title>Body Measurement</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images1/icons/fav.ico" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css1/util.css">
	<link rel="stylesheet" type="text/css" href="css1/main.css">
	<!--===============================================================================================-->
	<!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>

<?php
include 'header.php';
?>
	<div class="bg-contact100">
		<div class="container-contact100">
			<div class="wrap-contact100">
			<div class="contact100-pic js-tilt" data-tilt>
					<img src="images1/img-02.png" alt="IMG">
				</div>

				<form class="contact100-form validate-form" action="result.php" method="POST">
					<span class="contact100-form-title">
						قياس الجسم والسعرات الحرارية التي يحتاجها
					</span>
					<form action="result.php" method="POST">
					<div class="wrap-input100 validate-input" data-validate="Name is required">
						<input class="input100" type="text" name="name" placeholder="الأسم">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Valid email is required: ex@abc.xyz">
					<div class="radio">
						<label><input type="radio" name="gender" value="men" checked> رجل</label>
						</div>
						<div class="radio">
						<label><input type="radio" name="gender" value="women"> إمرأه</label>
						</div>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Height is required" min="100">
						<input class="input100" type="number" name="height" placeholder="الطول ب سم">
						<span class="focus-input100"></span>
					</div>

					<div class="wrap-input100 validate-input" data-validate="Weight is required">
						<input class="input100" type="number" name="weight" placeholder="الوزن بالكيلو">
						<span class="focus-input100"></span>
                    </div>
					<div class="wrap-input100 validate-input" data-validate="Age is required">
						<input class="input100" type="number" name="age" placeholder="العمر">
						<span class="focus-input100"></span>
					</div>

					
					<div class="container-contact100-form-btn">
					<button type="submit" class="btn btn-info" value="Kirim">عرض النتيجة</button>
					</div>
					</form>
				</form>
			</div>
		</div>
	</div>
<?php
include 'footer.php';
?>
<!--===============================================================================================-->
  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
<!--===============================================================================================-->

	<!--===============================================================================================-->
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/select2/select2.min.js"></script>
	<!--===============================================================================================-->
	<script src="vendor/tilt/tilt.jquery.min.js"></script>
	<script>
		$('.js-tilt').tilt({
			scale: 1.1
		})
	</script>
	<!--===============================================================================================-->
	<script src="js1/main.js"></script>

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-23581568-13"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag() { dataLayer.push(arguments); }
		gtag('js', new Date());

		gtag('config', 'UA-23581568-13');
	</script>

</body>

</html>
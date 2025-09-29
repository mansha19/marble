<?php
include_once 'dbconnect.php';

if(isset($_POST['submit']))
 {
 
 $fname=$_POST["fname"];
	 $lname=$_POST["lname"];
	 $mobile=$_POST["mobile"];
	 
	   $city=$_POST["city"];
	     $state=$_POST["state"];
	
	

	 
	 
	 $querry=$_POST["query"];
	  
	 $current_date = date('Y-m-d');
	
	 $query = "insert into enquiry(fname,lname,mobile,city,state,image,enqry,dateee)
	 values ('$fname','$lname','$mobile','$city','$state','$filename','$querry','$current_date')";
	 mysql_query($query);
	 
	
 
	 ?>
	 
	 
  
     <script>
alert("Enquiry has been submitted successfully!");
 		  window.location.href="contact-us.php";
 </script>




	<?php
	}
 
 ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Marble Supply In India</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.ico">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Custom Scrollbar -->
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <!-- Animation -->
    <link rel="stylesheet" href="css/animations.min.css">
    <!-- Icons -->
    <link rel="stylesheet" href="fonts/font-awesome/css/all.min.css">
    <link rel="stylesheet" href="css/ionicons.min.css">
    <link rel="stylesheet" href="fonts/themify-icons/themify-icons.css">
    <!-- Style -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive -->
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <!-- Loading -->
    <div id="pq-loading">
        <div id="pq-loading-center">
            <img src="images/Logo/logo.png" alt="Loading">
        </div>
    </div>
    <!-- Loading -->

  <?php include("header.php"); ?>
    <!-- Breadcrumb -->
    <div class="pq-breadcrumb">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <div class="pq-breadcrumb-title">
                            <h1>Contact Us</h1>
                        </div>
                        <div class="pq-breadcrumb-container">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="index.html"><i class="fas fa-home me-2"></i>Home</a>
                                </li>
                                <li class="breadcrumb-item active">Contact Us</li>
                            </ol>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb -->

    <!-- Contact Us -->
    <section class="contact-form pt-0 pb-xl-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 p-xl-0">
                    <div class="pq-contact-img" >
                        <img src="images/portfolio/1.jpg" style="margin-top:51px" alt="">
                    </div>
                </div>

                <div class="col-lg-6 mt-4 mt-lg-0 ps-xl-5">
                    <div class="pq-section-title pq-style-1 pq-mb-30">
                        <h5 class="pq-section-main-title">How Can We Help You ?</h5>
                        <p class="pq-section-description" style="filter: drop-shadow(0px 0px 0px gray);">Please feel free to get in touch using the form below. We’d love to hear for you.</p>
                    </div>
                    <div class="contact-form default-form">
<form  method="post"  enctype="multipart/form-data">
<div class="row clearfix">

<div class="form-group col-md-6 col-sm-6 col-xs-12">
<input type="text" id="fname" name="fname"  placeholder="First Name *" required>
</div>
<div class="form-group col-md-6 col-sm-6 col-xs-12">
<input type="text" id="lname" name="lname"  placeholder="Last Name *" required>
</div>
<div class="form-group col-md-6 col-sm-6 col-xs-12">
<input type="text" id="phone" name="mobile"  placeholder="Phone Number *" style="padding-left:20px" required>
</div>
<div class="form-group col-md-6 col-sm-6 col-xs-12">
<input type="text" id="city" name="city"  placeholder="City *" required>
</div>
<div class="form-group col-md-6 col-sm-6 col-xs-12">
<input type="text" name="state" id="state"  placeholder="State *" required>
</div>
	<!-- <div class="form-group col-md-6 col-sm-6 col-xs-12">
		<input type="file" name="file" id="file" class="form-control"> -->
<div class="form-group col-md-6 col-sm-6 col-xs-12">
<textarea id="message" rows="4" name="query"  placeholder="Query *" required></textarea>
</div>
<div class="form-group col-md-12 col-sm-12 col-xs-12">
<div class=text-center><input class="theme-btn btn-style-one" type="submit" name="submit" value="Submit Now"/></div>
</div>
</div>
</form>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Us Form -->
    <!-- Contact Us -->
    <section class="contact-us pb-xl-0" style="margin-top: -96px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="pq-section-title pq-style-1 pq-mb-30">
                        <span class="pq-section-sub-title">our contact</span>
                        <h5 class="pq-section-main-title">Get in touch with us</h5>
                        <p class="pq-section-description">Lorem Ipsum is simply dummy text of the printing &amp; typesetting industry. Contrary to popular belief, Lorem Ipsum is not simply random text.</p>
                    </div>
                    <div class="pq-icon-box pq-style-3">
                        <div class="pq-icon">
                            <i class="ion ion-ios-home"></i>
                        </div>
                        <div class="pq-icon-box-content">
                            <h6>Visit A Office</h6>
                            <p class="mb-0">4642 Roosevelt Wilson lane<br>long Beach, CA90802</p>
                        </div>
                    </div>
                    <div class="divider pq-my-15"></div>
                    <div class="pq-icon-box pq-style-3">
                        <div class="pq-icon">
                            <i class="ion ion-ios-telephone"></i>
                        </div>
                        <div class="pq-icon-box-content">
                            <h6>Contact-Us</h6>
                            <p class="mb-0">+ (567) 1234-567-8900<br>+ (567) 1234-567-8900</p>
                        </div>
                    </div>
                    <div class="divider pq-my-15"></div>
                    <div class="pq-icon-box pq-style-3">
                        <div class="pq-icon">
                            <i class="ion ion-ios-email"></i>
                        </div>
                        <div class="pq-icon-box-content">
                            <h6>Email-Us</h6>
                            <p class="mb-0">contact@demowebsite.com<br></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0 p-xl-0">
                    <div class="pq-map pq-me-330">
                        <iframe loading="lazy" src="https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&amp;t=m&amp;z=10&amp;output=embed&amp;iwloc=near" title="London Eye, London, United Kingdom" aria-label="London Eye, London, United Kingdom"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Us Form -->
<?php include("footer.php"); ?>

  <!-- Back To Top -->
	<div id="back-to-top" class="active">
        <a class="top" href="https://wa.me//9649999148/?text=Hello" target="_blank" style="animation:none;background-color: transparent;border: none;">         
<img src="images/whatsapp.webp" alt="WhatsApp Icon" id="whatsapp-icon" style="max-width:100%;"></a>
    </div>
    <!-- Back To Top -->

    <!-- Jquery -->
    <script src="js/jquery.min.js"></script>
    <!-- Bootstrap -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Owl Carousel -->
    <script src="js/owl.carousel.min.js"></script>
    <!-- Isotope -->
    <script src="js/isotope.pkgd.min.js"></script>
    <!-- Counter -->
    <script src="js/jquery.countTo.min.js"></script>
    <!-- Wow -->
    <script src="js/wow.min.js"></script>
    <!-- Magnefic Popup -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- Custom Scrollbar -->
    <script src="js/jquery.mCustomScrollbar.min.js"></script>
    <!-- Custom -->
    <script src="js/custom.js"></script>
</body>
</html>
<?php wp_head(); ?>

<!DOCTYPE HTML>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sogo Hotel by Colorlib.com</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <!-- <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=|Roboto+Sans:400,700|Playfair+Display:400,700">

    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/animate.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/aos.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/jquery.timepicker.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/fancybox.min.css">
    
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/fonts/ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/fonts/fontawesome/css/font-awesome.min.css">

   Theme Style --
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assents/css/style.css"> -->
  </head>
  <body>
    
    <header class="site-header js-site-header">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-6 col-lg-4 site-logo" data-aos="fade"><a href="index.html">Sogo Hotel</a></div>
          <div class="col-6 col-lg-8">


            <div class="site-menu-toggle js-site-menu-toggle"  data-aos="fade">
              <span></span>
              <span></span>
              <span></span>
            </div>
            <!-- END menu-toggle -->

            <div class="site-navbar js-site-navbar">
              <nav role="navigation">
                <div class="container">
                  <div class="row full-height align-items-center">
                    <div class="col-md-6 mx-auto">
                     <li class="active" style="list-style-type: none;"> 
                         <?php
                    wp_nav_menu(array('theme_location'=>'header-menu'));
                    ?>
                     </li>
                    
                    
                    </div>
                  </div>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </header>
    <!-- END head -->
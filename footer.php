<footer class="section footer-section">
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-3 mb-5">
            <ul class="list-unstyled link">
                <li class="active" style="list-style-type: none;"> 
                         <?php
                    wp_nav_menu(array('theme_location'=>'footer-menu'));
                    ?>
                     </li>
            </ul>
          </div>
          <div class="col-md-3 mb-5">
            <ul class="list-unstyled link">
               <li class="active" style="list-style-type: none;"> 
                         <?php
                    wp_nav_menu(array('theme_location'=>'footer-menu2'));
                    ?>
                     </li>
            </ul>
          </div>
          <div class="col-md-3 mb-5 pr-md-5 contact-info">
            <!-- <li>198 West 21th Street, <br> Suite 721 New York NY 10016</li> -->
            <p><span class="d-block"><span class="ion-ios-location h5 mr-3 text-primary"></span>Address:</span> <span> 198 West 21th Street, <br> Suite 721 New York NY 10016</span></p>
            <p><span class="d-block"><span class="ion-ios-telephone h5 mr-3 text-primary"></span>Phone:</span> <span> (+1) 435 3533</span></p>
            <p><span class="d-block"><span class="ion-ios-email h5 mr-3 text-primary"></span>Email:</span> <span> info@domain.com</span></p>
          </div>
          <div class="col-md-3 mb-5">
            <p>Sign up for our newsletter</p>
            <!-- <form action="#" class="footer-newsletter">
              <div class="form-group">
                <input type="email" class="form-control" placeholder="Email...">
                <button type="submit" class="btn"><span class="fa fa-paper-plane"></span></button>
              </div>
            </form> -->
            <?php echo do_shortcode('[contact-form-7 id="5f73b9a" title="Newsletter"]'); ?>

          </div>
        </div>
        <div class="row pt-5">
          <p class="col-md-6 text-left">
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
            Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" >Colorlib</a>
            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
          </p>
            
          <p class="col-md-6 text-right social">
            <a href="#"><span class="fa fa-tripadvisor"></span></a>
            <a href="#"><span class="fa fa-facebook"></span></a>
            <a href="#"><span class="fa fa-twitter"></span></a>
            <a href="#"><span class="fa fa-linkedin"></span></a>
            <a href="#"><span class="fa fa-vimeo"></span></a>
          </p>
        </div>
      </div>
    </footer>
    <?php wp_footer(); ?>

    
    <!-- <script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery-3.3.1.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/popper.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/bootstrap.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/owl.carousel.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery.stellar.min.js"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery.fancybox.min.js"></script>
    
    
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/aos.js"></script>
    
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/bootstrap-datepicker.js"></script> 
    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/jquery.timepicker.min.js"></script> 

    

    <script src="<?php echo get_template_directory_uri(); ?>/assents/js/main.js"></script> -->
  </body>
</html>
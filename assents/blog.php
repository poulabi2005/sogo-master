<?php
//Template Name:blog
?>
<?php
get_header();
?>

<!-- Breadcrumbs -->
    <!-- <div class="breadcrumbs overlay">
      <div class="container">
        <div class="bread-inner">
          <div class="row">
            <div class="col-12">
              <h2>Blog Single</h2>
              <ul class="bread-list">
                <li><a href="index.html">Home</a></li>
                <li><i class="icofont-simple-right"></i></li>
                <li class="active">Blog Single</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div> -->
    <!-- End Breadcrumbs -->

    <section class="site-hero overlay" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assents/images/hero_4.jpg)" data-stellar-background-ratio="0.5">
      <div class="container">
        <div class="row site-hero-inner justify-content-center align-items-center">
          <div class="col-md-10 text-center" data-aos="fade-up">
            <!-- <span class="custom-caption text-uppercase text-white d-block  mb-3">Rooms <span class="fa fa-star text-primary"></span>   Hotel</span>
            <h1 class="heading">A Best Place To Stay</h1> -->
              <h1 class="heading mb-3">Rooms</h1>
            <ul class="custom-breadcrumbs mb-4">
              <li><a href="index.html">Home</a></li>
              <li>&bullet;</li>
              <li>Rooms</li>
            </ul>
          </div>
        </div>
      </div>

      <a class="mouse smoothscroll" href="#next">
        <div class="mouse-icon">
          <span class="mouse-wheel"></span>
        </div>
      </a>
    </section>
    <section class="section bg-light pb-0">
  <div class="container">
    <div class="row check-availabilty" id="next">
      <div class="block-32" data-aos="fade-up" data-aos-offset="-200">
 <?php echo do_shortcode('[contact-form-7 id="dd22617" title="Availability"]'); ?>
        

      </div>
    </div>
  </div>
</section>
  
    <!-- Start Blog Area -->
    <section class="blog section" id="blog">
      <div class="container">
        <!-- <div class="row">
          <div class="col-lg-12">
            <div class="section-title">
              <h2>Keep up with Our Most Recent Medical News.</h2>
       
              
            </div>
          </div>
        </div> -->


        <div class="row">

          <?php

          $args = array(
            'post_type' => 'rooms',
            'posts_per_page' => 6,
           'order' => 'ASC',
          );

          $the_query = new WP_Query($args);

          if($the_query -> have_posts()) :
            while ($the_query->have_posts()): $the_query->the_post();
          ?>

          <div class="col-lg-4 col-md-6 col-12">
            <!-- Single Blog -->
            <div class="single-news">
              <div class="news-head">
                <?php if (has_post_thumbnail()) : ?>
                  <a href="<?php the_permalink();?>">
                    <?php the_post_thumbnail('medium', array('alt' => get_the_title()));?>
                  </a>
                  <?php else: ?>
                <img src="<?php echo get_template_directory_uri();?>/assents/img/blog1.jpg" alt="#">
              <?php endif; ?>
              </div>
              <div class="news-body">
                <div class="news-content">
                  <div class="date"> <?php echo get_the_date('d M,Y'); ?> </div>
                  
                 <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

                  <p class="text">Lorem ipsum dolor a sit ameti, consectetur adipisicing elit, sed do eiusmod tempor incididunt sed do incididunt sed.</p>
                </div>
              </div>
            </div>
            <!-- End Single Blog -->
          </div>





        <?php endwhile;
      else:
        echo '<p> No posts found.</p>';
       endif;
       wp_reset_postdata();
       ?> 

        </div>
      </div>
    </section>
    <!-- End Blog Area -->

       
    

    
<!-- offers -->
  <section class="section bg-light">
  <div class="container">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-md-7">
            <h2 class="heading" data-aos="fade">Great Offers</h2>
            <p data-aos="fade">Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts. Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
          </div>
        </div>

        
<?php
$offers = new WP_Query([
  'post_type' => 'offers',
  'posts_per_page' => -1
]);

while($offers->have_posts()): $offers->the_post();

$price = get_field('price');
$bg = get_field('background_image');
$bg_url = is_array($bg) ? $bg['url'] : $bg;
?>

<div class="site-block-half d-block d-lg-flex bg-white">
  <a href="<?php the_permalink(); ?>" 
     class="image d-block bg-image-2" 
     style="background-image:url('<?php echo esc_url($bg_url); ?>')">
  </a>

  <div class="text">
    <span class="d-block mb-4">
      <span class="display-4 text-primary"><?php echo esc_html($price); ?></span>
      <span class="text-uppercase letter-spacing-2">/ per night</span>
    </span>

    <h2 class="mb-4"><?php the_title(); ?></h2>

    <p><?php the_field('short_description'); ?></p>

    <p><a href="http://localhost/poulabi/booking/" class="btn btn-primary text-white">Book Now</a></p>
  </div>
</div>

<?php endwhile; wp_reset_postdata(); ?>
</div>
  </section>


  <section class="section bg-image overlay" style="background-image: url('<?php echo get_template_directory_uri();?>/assents/images/hero_4.jpg');">
      <div class="container" >
        <div class="row align-items-center">
          <div class="col-12 col-md-6 text-center mb-4 mb-md-0 text-md-left" data-aos="fade-up">
            <h2 class="text-white font-weight-bold">A Best Place To Stay. Reserve Now!</h2>
          </div>
          <div class="col-12 col-md-6 text-center text-md-right" data-aos="fade-up" data-aos-delay="200">
            <a href="http://localhost/poulabi/reservation/" class="btn btn-outline-white-primary py-3 text-white px-5">Reserve Now</a>
          </div>
        </div>
      </div>
    </section>

<?php
get_footer();
?>

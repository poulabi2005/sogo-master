<?php
//Template Name:events
?>
<?php
get_header();
?>

    <section class="site-hero overlay" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assents/images/hero_4.jpg)" data-stellar-background-ratio="0.5">
      <div class="container">
        <div class="row site-hero-inner justify-content-center align-items-center">
          <div class="col-md-10 text-center" data-aos="fade-up">
            <!-- <span class="custom-caption text-uppercase text-white d-block  mb-3">Rooms <span class="fa fa-star text-primary"></span>   Hotel</span>
            <h1 class="heading">A Best Place To Stay</h1> -->
              <h1 class="heading mb-3">Events</h1>
            <ul class="custom-breadcrumbs mb-4">
              <li><a href="index.html">Home</a></li>
              <li>&bullet;</li>
              <li>Events</li>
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
<section class="section blog-post-entry bg-light" id="next">
  <div class="container">

    <div class="row">
      <?php
      $blog = new WP_Query([
        'post_type'      => 'events',
        'posts_per_page' => 6,
      ]);

      while($blog->have_posts()): $blog->the_post();
      ?>

        <div class="col-lg-4 col-md-6 col-sm-6 col-12 post mb-5" data-aos="fade-up">

          <div class="media media-custom d-block mb-4 h-100">

            <a href="<?php the_permalink(); ?>" class="mb-4 d-block">
              <?php if (has_post_thumbnail()) {
                the_post_thumbnail('large', ['class' => 'img-fluid']);
              } ?>
            </a>

            <div class="media-body">

              <span class="meta-post">
                <?php echo get_the_date(); ?>
              </span>

              <h2 class="mt-0 mb-3">
                <a href="<?php the_permalink(); ?>">
                  <?php the_title(); ?>
                </a>
              </h2>

              <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>

            </div>

          </div>

        </div>

      <?php endwhile; wp_reset_postdata(); ?>
    </div>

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
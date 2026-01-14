<?php get_header(); ?>

<div class="container my-5">

  <?php while ( have_posts() ) : the_post(); 
    $price = get_field('price'); 
  ?>

    <div class="row">
      
      <div class="col-md-6 mb-4">
        <?php the_post_thumbnail('large', ['class' => 'img-fluid rounded']); ?>
      </div>

      <div class="col-md-6">
        <h1><?php the_title(); ?></h1>

        <p class="text-uppercase letter-spacing-1 font-weight-bold">
          Price:  <?php echo get_field ('rate'); ?>/ per night
        </p>

        <div class="mb-4">
          <?php the_content(); ?>
        </div>

        <a href="http://localhost/poulabi/booking/" class="btn btn-primary">
          Book This Room
        </a>
      </div>

    </div>

  <?php endwhile; ?>

</div>





<?php get_footer(); ?>




<?php
get_header();
?>

<!-- Breadcrumbs -->
    <div class="breadcrumbs overlay">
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
    </div>
    <!-- End Breadcrumbs -->
  
    <!-- Start Blog Area -->
    <section class="blog section" id="blog">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="section-title">
              <h2>Keep up with Our Most Recent Medical News.</h2>
              <!-- <img src="<?php echo get_template_directory_uri();?>/assents/img/section-img.png" alt="#"> -->
              
            </div>
          </div>
        </div>


        <div class="row">

          <?php

          $args = array(
            'post_type' => 'post',
            'posts_per_page' => -1,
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
                <img src="<?php echo get_template_directory_uri();?>/assents/img/blog1.jpg" alt="#"> -->
              <?php endif; ?>
              </div>
              <div class="news-body">
                <div class="news-content">
                  <div class="date"> <?php echo get_the_date('d M,Y'); ?> </div>
                  
                  <h2><a href="blog-single.html"><?php the_title()?></a></h2>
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

        
<?php
get_footer();
?>

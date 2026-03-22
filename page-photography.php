<?php
/**
 * Template Name:  Photography
 */
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Nisarg
 */

get_header(); ?>
	<div class="container">
		<div class="row">
			<div id="primary" class="col-md-12 content-area">
				<main id="main" class="site-main" role="main">

					<?php while ( have_posts() ) : the_post(); ?>

						<?php get_template_part( 'template-parts/content', 'page' ); ?>


					<?php endwhile; // End of the loop. ?>




				</main><!-- #main -->
			</div><!-- #primary -->

		</div> <!--.row-->

      <?php echo do_shortcode('[metaslider id="2382"]'); ?>
	  
    
	</div><!--.container-->
	<?php get_footer(); ?>

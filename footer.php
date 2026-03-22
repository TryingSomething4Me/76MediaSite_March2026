<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package Nisarg
 */
?>
	</div><!-- #content -->
	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="site-info">
			
			<div class="top-bar-socials">
				<?php echo esc_html( '&copy; '.date( 'Y' ) ); ?>
							<span class="sep"> | </span>
								<a style="color:#2d3e41" href=" <?php echo esc_url( __( 'https://76media.co.za', 'nisarg' ) ); ?>" >
									76  Media </a>
							<span class="sep"> | </span>
							<?php
							$nisarg_theme_url_str = '<a style="color:#2d3e41" href="'.esc_url( 'https://wordpress.org/themes/nisarg/' ).'" rel="designer">Nisarg</a>';
							/* translators: 1: Nisarg theme URL. */
				
							?>
          
			<a href="https://www.facebook.com/share/19f5juBW2d/?mibextid=wwXIfr"
					style="color:#2d3e41"
					target="_blank">
			<i class="fa-brands fa-facebook-f"></i>
			</a>

			<a href="https://www.instagram.com/76_media?igsh=bTdrdnZteGg4YTB5&amp;utm_source=qr" 
					style="color:black"
					target="_blank">
			<i class="fa-brands fa-instagram"></i>
			</a>

			<a href="https://www.linkedin.com/company/76-media-agency"
					style="color:black"
					target="_blank">
			<i class="fa-brands fa-linkedin"></i>
			</a>

				</div>
			</div><!-- .site-info -->
			</footer><!-- #colophon -->
		</div><!-- #page -->


		<?php wp_footer(); ?>
</body>
</html>

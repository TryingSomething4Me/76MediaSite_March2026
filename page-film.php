<?php
/**
 * Template Name:  Film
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

   <div class="video-container">
                <iframe id="vimeo-player" 
                    src="https://player.vimeo.com/video/1034882443"
                    frameborder="0"
                    allow="autoplay; fullscreen" 
                    allowfullscreen></iframe>
            </div>
  <br/>
            <div class="thumbnail-container">
          

       
               <img class="thumbnail video-thumbnail" 
                    data-id="1059119443" 
                    src="<?php echo get_template_directory_uri()?>/images/video/Mandela.JPG"
                    alt="Mandela" />


                <img class="thumbnail video-thumbnail" 
                    data-id="952859340" 
                    src="<?php echo get_template_directory_uri()?>/images/video/76mediaReel.JPG"
                    alt="76media Reel" />


                <img class="thumbnail video-thumbnail" 
                    data-id="1034882443" 
                    src="<?php echo get_template_directory_uri()?>/images/video/MandelaLecture.JPG"
                    alt="Mandela Lecture" />


                <img class="thumbnail video-thumbnail" 
                      data-id="952594836" 
                      src="<?php echo get_template_directory_uri()?>/images/video/MobilizeTheDocumentary.JPG"
                      alt="Mobilize The Documentary" />

                      
                <img class="thumbnail video-thumbnail" 
                      data-id="1039907945" 
                      src="<?php echo get_template_directory_uri()?>/images/video/COTTrailerWithVO.JPG"
                      alt="COT Trailer  With  VO" />
                                
              
                <img class="thumbnail video-thumbnail" 
                      data-id="1039909976" 
                      src="<?php echo get_template_directory_uri()?>/images/video/PiusLangaLecture.JPG"
                      alt="Pius Langa Lecture" />

                <img class="thumbnail video-thumbnail" 
                      data-id="1039908831" 
                      src="<?php echo get_template_directory_uri()?>/images/video/MyVoteCounts.JPG"
                      alt="My Vote Counts" />


          </div>
      


				</main><!-- #main -->
			</div><!-- #primary -->

		</div> <!--.row-->
	</div><!--.container-->
	<?php get_footer(); ?>

<script>

//const iframe = document.querySelector('.elementor-widget-container .elementor-video-iframe');

// Select the iframe
const vimeoPlayer = document.getElementById('vimeo-player');


document.addEventListener('DOMContentLoaded', function () {
    const thumbnails = document.querySelectorAll('.thumbnail');

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function () {

            const videoId = this.getAttribute('data-id');
            // Set the Vimeo embed URL
            const vimeoUrl = `https://player.vimeo.com/video/${videoId}`;

                
            // Update the iframe src to load the video
            vimeoPlayer.setAttribute('src', vimeoUrl);

            // Update the iframe's src attribute
           //-webkit-scrollbar iframe.src = `https://player.vimeo.com/video/${videoId}?autoplay=1&color&autopause=0&loop=0&muted=0&title=1&portrait=1&byline=1#t=`;
    

        });
    });
});

</script>

<script src="https://player.vimeo.com/api/player.js"></script>

<script type="text/javascript">

   jQuery(document).ready(function($) {




    const scrollContainer = document.querySelector('.thumbnail-container');
    let scrollInterval;

    function startAutoScroll() {
      scrollInterval = setInterval(() => {
        if (scrollContainer.scrollLeft + scrollContainer.clientWidth >= scrollContainer.scrollWidth) {
          scrollContainer.scrollLeft = 0; // Reset to the start
        } else {
          scrollContainer.scrollBy({ left: 2, behavior: 'smooth' });
        }
      }, 200);
    }



        // Function to stop auto-scrolling
        function stopAutoScroll() {
          clearInterval(scrollInterval);
        }

        // Start auto-scrolling initially
       startAutoScroll();


        if (scrollContainer) {
          startAutoScroll();
          scrollContainer.addEventListener('mouseover', stopAutoScroll);
          scrollContainer.addEventListener('mouseout', startAutoScroll);
        }


  });

</script>

<style>
.video-container {
    position: relative;
    width: 100%;
    padding-top: 56.25%; /* 16:9 Aspect Ratio */
    overflow: hidden;
}

.video-container iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
}

 
  /* Large video player at the top */
  .main-video {
    flex: 1;
    width: 100%;
    height: auto;
    margin-bottom: 5px;
    background-color: #000;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  /* Scrolling video thumbnails */
  .thumbnail-container {
    width: 100%;
    display: flex;
    overflow-x: auto;
    gap: 2px;
  }

  .thumbnail {
    flex: 0 0 auto;
    width: 200px;
    height: 125px;
    background-color: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    cursor: pointer;
  }

  /* Hide scrollbar in the container */
  .thumbnail-container::-webkit-scrollbar {
    display: none;
  }
</style>
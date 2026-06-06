<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
?>
    <!-- footer -->
    <footer id="footer">
    
    <!--
        <div class="container-inner">
            <div class="footer-top">
                <div class="footer-logo">
				<?php 
				//bcaindiatemplatetwo_the_custom_logo(); 
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					$image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
					if(!empty($image)){
					  ?>
						<a href="<?php echo home_url(); ?>">
							<img src="<?php echo $image[0]; ?>" alt="logo">
						</a>
					  <?php
					}
				?>
				</div>
				<?php if ( has_nav_menu( 'footer' ) ) : ?>
					<div class="footer-links" aria-label="<?php esc_attr_e( 'Footer Menu Links Menu'); ?>">
								<?php
									wp_nav_menu(
										array(
											'theme_location' => 'footer',
											'menu_class'     => 'footer-menu',
											'depth'          => 1,
											'link_before'    => '<span class="screen-reader-text">',
											'link_after'     => '</span>',
										)
									);
								?>
					</div>
				<?php endif; ?>
            </div>
			
			<?php 
			$page_id = get_the_ID(); 
			$taxonomy = 'filter'; 
			$terms = wp_get_post_terms($page_id, $taxonomy);		
			if (has_term('', $taxonomy, $page_id)) {
				foreach ($terms as $term) {
					if($term->slug=="colleges" || $term->slug=="admission" || $term->slug=="placements"){
						get_template_part( 'template-parts/most_viewed_colleges' );
					}
				}
			}elseif( get_post_type(get_the_ID())=='specialization' ){
				
				get_template_part( 'template-parts/most_viewed_colleges' );
			}
			?>
        </div>
        -->
        
		<div class="footer-bottom-bg">
				<div class="container-inner">
					<div class="footer-bottom">
						<div class="footer-left">
						<?php if ( is_active_sidebar( 'footer_1' ) ) : ?>
							<?php dynamic_sidebar( 'footer_1' ); ?>
						<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
    </footer>
	
	<!-- lead form popup -->
  
        <div class="lead-form-popup">        
            <div class="lead-form-overlay"></div>
            <!-- form fields popup -->
            <div class="lead-form-inner">
                <span class="close-lead-form">&times;</span>
                <div class="lead-form-left">
                    <img src="<?php echo get_bloginfo('template_url'); ?>/images/lead-form-img.svg" width="230" height="187" alt="lead form" />
                    <div class="lead-form-left-text">Want to pursue BCA and improve your career options ? We can help you !!</div>
                </div>
                <div class="lead-form-right">
                    <div class="head-lead-form">Share your contact Details and we will connect with you ASAP!</div>
                    
						<?php echo do_shortcode('[contact-form-7 id="480" title="Enquiry Form"]'); ?>
					
                </div>
            </div>
			
            <!-- Thanks message popup -->
            <div class="lead-thanks-wrap">
                <span class="close-lead-form">&times;</span>
                <div class="tick-markl-icon"><img src="<?php echo bloginfo("template_url"); ?>/images/tick-mark-icon.svg"  alt="tick mark icon" width="86" height="86"></div>
               <div class="lead-messege-block" id="ld_ms_block"></div>
            </div>
			<!-->
			
			
        </div>

    <!-- lead form popup -->
	
	
	
	<?php wp_footer(); ?>
	
	
	
<script type="text/javascript">

    function setActive() {
        alink = document.getElementById('menu-main-menu').getElementsByTagName('a');
        for (i = 0; i < alink.length; i++) {
            if (document.location.href.indexOf(alink[i].href) >= 0) {
               //alert(alink[i]);
               alink[i].className = 'active';
                
            }
        }
        
    }	
	window.onload = function(){
        setActive(); 
    }   
	
	
	
	


</script>	
	
	
</body>
</html>
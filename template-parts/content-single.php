<?php
/**
 * The template part for displaying single posts
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
?>

  <section class="container-inner listing-top mb-15 blogs">
		<div class="city-filter-page clg-detail">

				<?php 

					the_title( '<h1>', '</h1>' ); // Page title

					if ( '' !== get_the_author_meta( 'nickname' ) ) {
						
						printf( __( '<div class="mb-15"><i>Written By: <strong> %s  </strong>on %s </i></div>', 'twentysixteen' ), get_the_author(), get_post_modified_time('F d, Y') );

					}

					if(has_post_thumbnail()) {                    
					    $image_src = wp_get_attachment_image_src( get_post_thumbnail_id(),'large' );
					     echo '<img class="mt-15 mb-15" src="' . $image_src[0]  . '" width="100%"  alt="' . get_the_title() . '"/>';
					} 

					the_content(); // page content
					
					
					// get all related tags
					$posttags = get_the_tags();
					if ($posttags) {
						
					  printf('<div class="filter-chips pt-15">');	
					  foreach($posttags as $tag) {
						
						echo '<span><a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a></span>';
						
					  }
					  printf('</div>');
					  
					}
				
					/*
						if ( is_singular( 'attachment' ) ) {
							// Parent post navigation.
							the_post_navigation(
								array(
									'prev_text' => _x( '<span class="meta-nav">Published in</span><span class="post-title">%title</span>', 'Parent post link', 'bcaindiatemplatetwo' ),
								)
							);
						} elseif ( is_singular( 'post' ) ) {
							// Previous/next post navigation.
							the_post_navigation(
								array(
									'next_text' => '<span class="meta-nav" aria-hidden="true">' . __( 'Next', 'bcaindiatemplatetwo' ) . '</span> ' .
										
										'<span class="screen-reader-text">' . __( 'Next post:', 'bcaindiatemplatetwo' ) . '</span> ' .
										'<span class="post-title">%title</span>',
									'prev_text' => '<span class="meta-nav" aria-hidden="true">' . __( 'Previous', 'bcaindiatemplatetwo' ) . '</span> ' .
									
										'<span class="screen-reader-text">' . __( 'Previous post:', 'bcaindiatemplatetwo' ) . '</span> ' .
										'<span class="post-title">%title</span>',
								)
							);
						}
					*/

				?>
			
		</div>		
	</section>	
 	

			<?php
			// recent posts by rand:
				$args = array(
						'post_type' => 'post',
						'post_status' => 'publish',
						'posts_per_page' => 20, 
						'orderby' => 'rand',
						'order' => 'ASC',
						'post__not_in' => array( get_the_ID() )
					);
				   
					$query = new WP_Query($args);
					$totalPosts = $query->found_posts;

				if($totalPosts > 0){
				?>
			    <section class="white-block mb-15 container-inner latest-update-block clg-detail">
			        <h2>Related Posts:</h2>
			        <div class="other-cities-colleges-wrap view-data">
			            <div class="explore-courses-block">
			                <ul>
							<?php
								if ($query->have_posts()) :
									while ($query->have_posts()) : $query->the_post();
										?>
										<li>
											<a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a>
										</li>
										<?php
									endwhile;
								endif;		
								wp_reset_postdata();
							?>
			                </ul>
			            </div>
			        </div>
			    </section>
			    <?php
			    	}
			    ?>


	
	<?php get_template_part( 'template-parts/breadcrums' ); ?>
 
   <!-- fixed ctas -->
    <section class="fixed-cta-block">
       <a href="javascript:;"  class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
 
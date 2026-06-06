<?php
/**
 * The template part for displaying single posts
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
?>


				<?php
				
					$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
					$posts_per_page=10;
					$post_type = 'post';
				
					$args = array(
							'post_type' => $post_type,
							'post_status' => 'publish',
							'posts_per_page' => $posts_per_page, 
							'orderby' => 'ID',
							'order' => 'DESC',
							'paged' => $paged
						  );
						  
					$posts = new WP_Query($args);
					$totalPosts = $posts->found_posts;
						
					
				?>

				<div class="applied-filter-wrap">
                    <div class="filter-btn"><button type="button"><img src="<?php echo get_bloginfo('template_url'); ?>/images/filter-icon.svg" alt="filter" width="10" height="13">Filter</button></div>    
                </div>


				<?php

						  
				if ($posts->have_posts()) :
					while ($posts->have_posts()) : $posts->the_post();	

						$max_length = 300;
						$croppedContent = substr(strip_tags(get_the_content()), 0, $max_length);
						if (strlen(strip_tags(get_the_content())) > $max_length) {
							$croppedContent .= ' [...] ';
						}

						if(has_post_thumbnail()) {                    
					   		 $image_src = wp_get_attachment_image_src( get_post_thumbnail_id(),'thumbnail' );
					   
						} 


						?>
						<!-- card start here -->
						<div class="college-card">
							<div class="card-logo"><img src="<?php echo $image_src[0]; ?>" alt="<?php echo get_the_title(); ?>" width="42" height="42"></div>
							<div class="card-body">
								<div class="card-head"><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?> →</a></div>
								<div class="card-detail">
									<div class="card-detail-text">
										
										<p><a href="<?php echo get_the_permalink(); ?>"><?php echo $croppedContent; ?></a></p>
									</div>
								   
								</div>
							</div>
						</div>
						<!-- card end -->
					<?php		
						endwhile;
					?>
						<div class="pagination-block">
							<?php custom_numeric_pagination($posts); ?>
						</div>
					<?php
					else :
						
					?>
							<div class="lisiting-card-head">
								<p>No posts found!</p>
							</div> 
					<?php
					endif;
											
				wp_reset_postdata();		
				?>
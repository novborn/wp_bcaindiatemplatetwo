<div class="footer-detail-page">
					<div class="footer-detail-head">Most Viewed Colleges</div>
					<div class="footer-accord-content">
						<ul>
							<?php
							$args = array(
								'post_type' => 'page', // Change this to your custom post type if needed
								'post_status' => 'publish',
								'posts_per_page' => 5, 
								'orderby' => 'rand',
								'order' => 'ASC',
								'tax_query' => array(
									array(
										'taxonomy' => 'filter', // Replace with your custom taxonomy name
										'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
										'terms'    => 'colleges', // Replace with the term slug you want to filter by
									),
								),
							);
						
							$posts = new WP_Query($args);
							if ($posts->have_posts()) :
								while ($posts->have_posts()) : $posts->the_post();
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
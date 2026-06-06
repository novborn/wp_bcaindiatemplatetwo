    <!-- listing state -->
    <section class="container-inner">
        <div class="listing-bottom">
            <h1>State Wise Colleges</h1>
			<?php
				$posts_per_page = get_post_per_page(); // Number of posts per page
				$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
				
				$post_type='statepage';
				 $args = array(
					'post_type' => $post_type,
					'post_status' => 'publish',
					'posts_per_page' => $posts_per_page, 
					'orderby' => 'title',
					'order' => 'ASC',		
					'paged' => $paged,
				);
			
			$posts = new WP_Query($args);
				if ($posts->have_posts()) :
				?><ul><?php 
					while ($posts->have_posts()) : $posts->the_post();
					?>
					<li>
						<a href="<?php echo get_the_permalink(); ?>" title="<?php echo get_the_title(); ?>">
							<span><img src="<?php echo get_bloginfo('template_url'); ?>/images/circle-arrow.svg" alt="arrow" width="13" height="13" /></span>
							<span><?php echo get_the_title(); ?></span>
						</a>
					</li>
					<?php
					endwhile;
				?>
				</ul>
				<div class="pagination-block">
					<?php custom_numeric_pagination($posts); ?>
				</div>
				<?php
				else :
					echo 'No posts found';
				endif;
							
				wp_reset_postdata();
						
			?>	
           
		   
            
        </div>        
    </section>
    
	
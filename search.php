<?php
/**
 * The template for displaying search results pages
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
 
get_header(); 

?>

<!--<section class="container-inner listing-top">
	<h1>Top BCA Colleges in Chandigarh 2023</h1>
	<p>Welcome to the realm of management education in Chandigarh, a city where academic excellence converges with professional aspirations. Chandigarh's landscape is adorned with top-notch BCA colleges that serve as crucibles of innovation, leadership, and business acumen. <br><br>Here's a glimpse of the leading BCA colleges in Chandigarh, renowned for their exceptional rankings: </p>
</section>-->
	
<?php

global $query_string;
parse_str($query_string, $query_params);
$query_slug = $query_params['s'];
$query_slug = urldecode($query_slug);
$query_slug = str_replace('+', ' ', $query_slug);
$query_slug = str_replace('-', ' ', $query_slug);
    

					if( !empty(get_state_name()) ){
		
						$state_name = get_state_name();
						$state_name = ", ".$state_name;
						
					}else{
						
						$state_name ='';
						
					}
	
					$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
					$posts_per_page=10;
					
					$post_type = 'page';
				
						$tax_queries = array(
								array(
									'taxonomy' => 'filter',
									'field' => 'slug',
									'terms' => 'colleges',
								),
						);
					
							$meta_query = array(
									  'relation' => 'OR',
									 array(
											  'key' => 'meta_title',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'meta_description',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
					
									array(
											  'key' => 'overview_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'overview_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'college_address',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									array(
											  'key' => 'admission_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									 array(
											  'key' => 'admission_dates',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									
									  array(
											  'key' => 'admission_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ), 
									  array(
											  'key' => 'course_introduction',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									   array(
											  'key' => 'course_faqs',
											  'value' => $query_slug,
											  'type'  => 'CHAR',
											  'compare' => 'LIKE',
									  ),
									  
								 );
				
					//'tax_query' => $tax_queries,
					$args = array(
							'post_type' => array('page', 'specialization'),
							'post_status' => 'publish',
							'posts_per_page' => $posts_per_page, 
							'orderby' => 'ID',
							'order' => 'ASC',
							'paged' => $paged,
							'meta_query' => $meta_query
						  );

				
						
						$posts = new WP_Query($args);
						$totalPosts = $posts->found_posts;
						$college = ($totalPosts==1) ? 'College' : 'Colleges'; 
						
						global $logo_base_url;
?>
    <!-- filter block start from here -->
    <section class="college-lisiting container-inner">
          
		   <h2 class="filter-head" style="margin-bottom: 20px;"><?php echo sprintf("Search results for: <em>%s</em>",esc_html($query_slug)); ?></h2>
		  
		  	<?php
				
				
				if ($posts->have_posts()) :
					while ($posts->have_posts()) : $posts->the_post();
												
																		
					if(!empty(get_post_meta(get_the_ID(), 'overview_introduction', true)) ){
						
						$introduction = get_post_meta(get_the_ID(), 'overview_introduction', true);
					
						
					}elseif( !empty(get_post_meta(get_the_ID(), 'admission_introduction', true)) ){
						
						$introduction = get_post_meta(get_the_ID(), 'admission_introduction', true);

						
					}elseif( !empty(get_post_meta(get_the_ID(), 'placement_introduction', true)) ){
						
						$introduction = get_post_meta(get_the_ID(), 'placement_introduction', true);
						
						
					}elseif( !empty(get_post_meta(get_the_ID(), 'course_introduction', true)) ){
						
						$introduction = get_post_meta(get_the_ID(), 'course_introduction', true);
						
					}
					
					
					$max_length = 300;
					$croppedContent = substr(strip_tags($introduction), 0, $max_length);
					if (strlen(strip_tags($introduction)) > $max_length) {
						$croppedContent .= ' [...] ';
					}
					

					?>	  
					<div class="lisiting-card-head search_list">
						<a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?> →</a>
						<p><?php echo $croppedContent; ?></p>
						
						
					</div> 		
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
								<p>No records found!</p>
							</div> 
						<?php
						endif;
											
					wp_reset_postdata();		
					?>
		  
    </section>

   <!-- fixed ctas -->
    <section class="fixed-cta-block">
       <a href="javascript:;" class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
  <?php //get_template_part( 'template-parts/breadcrums' ); ?> 


<?php get_footer(); ?>
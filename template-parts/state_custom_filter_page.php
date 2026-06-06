<?php
/**
 * The template part for displaying state listing page
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */
 

    $post_type="page";
	
	$term = get_term_by_post_slug( $post->post_name, 'in' );
	$term_name = str_replace("-", " ", urldecode($term));
	
	$stateObj = get_term_by( 'slug', $term, 'state' ); // Get Current stateObj
	
	if( !empty(get_state_name()) ){
		
		$state_name = get_state_name();
		$state_name = ", ".$state_name;
		
	}else{
		
		$state_name ='';
		
	}
	
					$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
					$posts_per_page=10;
					
					$current_post_type = get_post_type( get_the_ID() );
					
					if( get_post_type( get_the_ID() ) =='statepage'){
						$taxonomy="state";
					}
					
					 $tax_queries = array(
							'relation' => 'AND', // Use 'AND' for posts matching both taxonomies
							array(
								'taxonomy' => $taxonomy,
								'field' => 'slug',
								'terms' => $term
							),
							array(
								'taxonomy' => 'filter',
								'field' => 'slug',
								'terms' => 'colleges',
							),
						);
					
					 $tax_queries2 = array(
									array(
										'taxonomy' => 'filter',
										'field' => 'slug',
										'terms' => 'colleges',
								),
							);
						
						$args = array(
							'post_type' =>  $post_type,
							'post_status' => 'publish',
							'posts_per_page' => $posts_per_page, 
							'orderby' => 'ID',
							'order' => 'ASC',
							'paged' => $paged,
							'tax_query' => $tax_queries
										
						);
						

						$posts = new WP_Query($args);
						$totalPosts = $posts->found_posts;
						$college = ($totalPosts==1) ? 'College' : 'Colleges'; 
						
						
					   $term_obj = get_term_by( 'slug', $term, 'state' );
					   
					   if (isset($term_obj->name)){
					   
							$term_name = $term_obj->name;
							
					   }else{
						   
						   $term_name = ucwords($term_name);

					   }
					   
					   
					   
					   
					    // Clear All redirection
						$statesListing = "states";
						$countryListing = strtolower(webPrefix()). "-colleges-in-india";
					   
						if (the_slug_exists($countryListing,$post_type)){
							
							$clearAll = home_url("/").$countryListing;
								
						}else{
						   
						    $clearAll = home_url("/").$statesListing;
						   
						}
						
						if($totalPosts==0){
							echo("<script>location.href = '".$clearAll."'</script>");
						}	
					   
?>

 <!-- filter block start from here -->
    <section class="filter-wrap-outer container-inner">
        <h2 class="filter-head"><?php echo sprintf( "List of %u BCA %s in %s",$totalPosts,$college,$term_name ); ?></h2>
        <div class="filter-wrap-inner">
            <!-- left filter options -->
            <div class="filter-overlay"></div>
            <aside class="filter-left">
                <div class="filters-heading-left white-block" id="ct_fltr_head">Filters <span class="close-filter">&times;</span></div>
                
				<form id="ajax-search-form">
				
					<div id="block-left-inner">
				 
						<!-- state block start here -->
						<div class="filter-accord-block white-block" id="fl_state"></div>
						
						 <!-- city block start here -->
						<div class="filter-accord-block white-block" id="fl_city"></div>
						
						<!-- Study Mode block start here -->
						<div class="filter-accord-block white-block" id="fl_study_mode"></div>
						
						<!-- Institute Type block start here -->
						<div class="filter-accord-block white-block" id="fl_ins_type"></div>
						
					</div>
					
					
					<input type="hidden" id="current_term" value="<?php echo $stateObj->slug; ?>">
					<input type="hidden" id="current_state_term_id" value="<?php echo $stateObj->term_id; ?>">
					<input type="hidden" id="max_num_pages" value="<?php echo $posts->max_num_pages; ?>">
					<button class="apply-filter" id="mob_submit">Apply Filters</button>
					
				</form>
				
				
            </aside>
            <!-- right listing -->
            <aside class="filter-cards">
              <div class="applied-filter-wrap">
                    <div class="applied-text">Applied Filters:</div>
                    <div class="filter-btn"><button type="button"><img src="<?php echo get_bloginfo('template_url'); ?>/images/filter-icon.svg" alt="filter" width="10" height="13">Filter <span id="filter_count" style="width: 16px; height: 16px;">1</span></button></div>
                    <div class="filter-chips city-filter">
					<span><a href="<?php echo $clearAll; ?>"><?php echo $term_name; ?><span class="close-chips">&times;</span></a></span>
                    </div>                    
                    <div class="clear-all"><a href="<?php echo $clearAll; ?>">Clear All</a></div>                 
                </div>
				
	
				<?php
				global $logo_base_url;
				if ($posts->have_posts()) :
					while ($posts->have_posts()) : $posts->the_post();
												
					$page_slug = get_post_field( 'post_name', get_the_ID());
					
					$admission_slug = $page_slug."-admission";
					$admission_title = get_the_title()."&nbsp;Admission";
					$admission_url = home_url("/").$page_slug."-admission";
					
					$placements_title = get_the_title()."&nbsp;Placements";
					$placements_url = home_url("/").$page_slug."-placements";

					$courses_slug = $page_slug."-courses";
					$courses_title = get_the_title()."&nbsp;Courses";
					$courses_url = home_url("/").$page_slug."-courses";	
					
					
					

					$cityArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
					if( count($cityArray) > 0 ){
						$city = implode(',', $cityArray);
					
					}else{
					
						$city="";
						
					}
							
								
					$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
					if( count($stateArray) > 0 ){
							
						$state_name = "( ". implode(', ', $stateArray) ." )";
							
					}else{
						
						$state_name = "";
						
					}				
								
		
					$instype = implode(', ', wp_get_post_terms(get_the_ID(), 'instype',  array("fields" => "names")) );
																	
					if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
						$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
					}else{
						$logo_url = get_dummy_logo();
													
					}
						
					$college_name = get_post_meta(get_the_ID(), 'college_name', true);
					if( !empty($college_name) ){
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
					}else{

						$college_name = substr(strtolower(get_the_title()), 0, strpos(strtolower(get_the_title()), "bca"));
					}

					$approved_by = get_post_meta(get_the_ID(), 'approved_by', true);
					$ranking = get_post_meta(get_the_ID(), 'ranking', true);

					?>
																						
					<!-- card start here -->
					<div class="college-card">
						<div class="card-logo"><img src="<?php echo $logo_url; ?>" alt="<?php echo sprintf("%s",ucwords($college_name)); ?>" width="42" height="42"></div>
						<div class="card-body">
								<div class="card-head">
									<a href="<?php echo get_the_permalink(get_the_ID()); ?>">
										<h3 class="card_h3"><?php echo sprintf("%s",ucwords($college_name)); ?></h3>
									</a>
								</div>
								<div class="card-detail">
								
									<?php if(!empty($city)) : ?>
									<div class="card-detail-text">
										<span><img src="<?php echo get_bloginfo('template_url'); ?>/images/location-icon-blue.svg" alt="location" width="15" height="16"/></span>
										<span><?php echo $city; ?>&nbsp;<?php echo $state_name; ?></span>
									</div>
									 <?php endif; ?>
								
								
									<?php if( !empty($approved_by) ): ?>
									<div class="card-detail-text">
										<span>Approved by: </span><span><?php echo $approved_by; ?></span>
									</div>
									<?php endif; ?>
									
									<?php if( !empty($instype) ): ?>
									<div class="card-detail-text">
										<span>Type: </span><span><?php echo $instype; ?></span>
									</div>
									<?php endif; ?>
									
									<?php if( !empty($ranking) ): ?>
									<div class="card-detail-text">
										<span>NIRF Ranking: </span><span><?php echo $ranking; ?></span>
									</div>
									<?php endif; ?>
									
								</div>
									
							
							
							<?php
							if (the_slug_exists($courses_slug,'course')){	
								?>
								<a title="<?php echo $courses_title; ?>" href="<?php echo $courses_url; ?>" class="fee-structure">Courses</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<?php
							}
							
							if (the_slug_exists($admission_slug,$post_type)){
								?>
								<a title="<?php echo $admission_title; ?>" href="<?php echo $admission_url; ?>" class="fee-structure">Admission</a>
								<?php
							}
							
							?>
							
							
							
							</div>
							<div class="card-buttons">
								<button type="button" class="primary-button apply-now-btn">Apply Now</button>					
							</div>
					</div>								
					<?php					
						
						endwhile;
						else :
							echo 'No Colleges found';
						endif;
											
					wp_reset_postdata();		
					?>
					
					
				<button class="secondary-button" id="load-more-button">Load More</button>
				
            </aside>
        </div>       
    </section>
	
	
 <?php   if( !empty( get_post_meta(get_the_ID(), 'state_page_faqs', true) ) ){  ?>

   <!-- bca faqs -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail" id="city_page_faqs">
        <h2>FAQs</h2>
        <div class="faqs-wrap view-data">
		
		<?php
		
		$jsonData =  get_post_meta(get_the_ID(), 'state_page_faqs', true);

		$array = json_decode(trim($jsonData), true);
		
		//echo "<pre>";
		//print_r($array);
		//echo "</pre>";
		
			if (!empty($array)) {
				foreach ($array as $faq) {
					?>
					<div class="accord-head"><?php echo esc_html($faq['question']); ?></div>
					<div class="accord-content"><?php echo esc_html($faq['answer']); ?></div>
					<?php	
				}
			}


			?>
		</div>
       <!-- <div class="show-less show-less-button"><span>Show More</span></div>-->
    </section>

<?php }  ?>
	
	
	
	
	
	
	
    <!-- other cities colleges -->
    <section class="white-block mb-15 container-inner latest-update-block clg-detail">
        <h2>BCA Colleges in Top States of <?php echo get_country_name(); ?></h2>
        <div class="other-cities-colleges-wrap view-data">
            <div class="explore-courses-block">
                <ul>
				<?php
					 $state_args = array(
						'post_type' => 'statepage',
						'post_status' => 'publish',
						'posts_per_page' => 30, 
						'orderby' => 'rand',
						'order' => 'ASC'
					);
						   
					$state_posts = new WP_Query($state_args);
							
					if ($state_posts->have_posts()) :
						while ($state_posts->have_posts()) : $state_posts->the_post();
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

	
   <!-- fixed ctas -->
    <section class="fixed-cta-block">
        <a href="javascript:;" class="secondary-button apply-now-btn">Know More</a>
        <a href="javascript:;" class="primary-button apply-now-btn">Apply Now</a>
    </section>
   
  <?php get_template_part( 'template-parts/breadcrums' ); ?>
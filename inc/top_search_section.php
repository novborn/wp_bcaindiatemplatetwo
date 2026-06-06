<?php
// show top_search_section on click search icon
function top_search_section() {
	
	if( isset($_POST['searchForm']) ){
		
		$args = array(
				'post_type' => 'page', // Change this to your custom post type if needed
				'post_status' => 'publish',
				'posts_per_page' => 12, 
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
						
				$query = new WP_Query($args);
				
					if ($query->have_posts()) :
						while ($query->have_posts()) : $query->the_post();
								
						$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							if($college_name){
								$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							}else{
								$college_name = get_the_title();
							}
										
							?><a href="<?php echo get_the_permalink(); ?>"><?php echo $college_name; ?></a><?php
									
						endwhile;
					endif;
				
		
	}
	
	wp_reset_postdata();
	die();		
}

add_action('wp_ajax_top_search_section', 'top_search_section');
add_action('wp_ajax_nopriv_top_search_section', 'top_search_section');



// add custom js in footer
function top_search_section_hook_inFooter() {
  
	 ?>
	<script type="text/javascript">

		jQuery(document).ready(function($) {
				
			$(".search-icon").on("click",function(){
				
		
				$(".search-block-outer").fadeIn();
				
				$("#search_head").html("What are you looking for?");
				$("#close_search").html("&times;");
				$("#block_head").html("Trending Search");
				
				$("html").addClass("overflow");
				$(".search-block-inner").addClass("show-search-block");
				
				
				$.ajax({
					type: 'POST',
					url: $wp_ur, // Use WordPress AJAX URL
					data: {
						action: 'top_search_section',
						searchForm: "open",
					},
					success: function(response) {
						
						$("#treding_list").html(response);
						
					}
					
					
				});
				
			});
			
		
			$('#search_section').on('click', '.close-search, .search-back', function() {
			
				$(".search-block-outer").fadeOut();
				$("html").removeClass("overflow");
				$(".search-block-inner").removeClass("show-search-block");
				
			});


				
		});	
	</script>
	 <?php
	  
	  
}
add_action ( 'wp_footer', 'top_search_section_hook_inFooter', 900);
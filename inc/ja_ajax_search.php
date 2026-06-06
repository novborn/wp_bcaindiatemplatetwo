<?php
/**
 * Live autocomplete search feature.
 *
 * @since 1.0.0
 */
function search_site() {
	
				$query_slug = stripslashes( $_POST['search'] );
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
					//'nopaging'      => true,
					
					$args = array(
							'post_type' => array('page', 'specialization'),
							'posts_per_page' => 50,
							'post_status' => 'publish',
							'order' => 'DESC',
							'orderby' => 'rand',
							'meta_query' => $meta_query
						  );



			$results = new WP_Query( $args );

			$items = array();

			if ( !empty( $results->posts ) ) {
				foreach ( $results->posts as $result ) {
					
					 $post_id = $result->ID;
					 $permalink = get_permalink($post_id);
					
					//$items[] = $result->post_title;
					
					$items[] = '<a href="'.$permalink.'" title="'.$result->post_title.'">'.$result->post_title.'</a>';
					
					
					
				}
			}
			

			wp_send_json_success( $items );
	
	
}
add_action( 'wp_ajax_search_site',        'search_site' );
add_action( 'wp_ajax_nopriv_search_site', 'search_site' );
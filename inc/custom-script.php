
<?php
/**
 * Custom script
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package WordPress
 * @subpackage BCA_CLD
 * @since BCA CLD 1.0

 */



// change post type = post slug structure like test.com/post_slug to test.com/blog/post_slug
function custom_post_permalink_structure( $permalink, $post, $leavename ) {
    // If it's a post type 'post'
    if ( $post->post_type == 'post' ) {
        // Change the permalink structure
        $permalink = home_url( '/blog/' . $post->post_name . '/' );
    }
    return $permalink;
}
add_filter( 'post_link', 'custom_post_permalink_structure', 10, 3 );

function custom_post_rewrite_rules( $rules ) {
    $new_rules = array(
        'blog/([^/]+)/?$' => 'index.php?post_type=post&name=$matches[1]'
    );
    return $new_rules + $rules;
}
add_filter( 'rewrite_rules_array', 'custom_post_rewrite_rules' );




// remove robots tag from all directory pages
// Add a filter to remove the Yoast SEO robots tag and the max-image-preview meta tag
function custom_remove_yoast_seo_robots_tag( $robots ) {
    // Check if it's the specific page where you want to remove the tags
	
   if ( is_page_template('template-colleges.php') || is_page_template('template-admission.php') || is_page_template('template-courses.php') || is_page_template('template-specializations.php') ) { 
        // Return an empty array to remove all directives from the robots tag
        return [];
    }

    // Return the original robots tag for other pages
    return $robots;
}
add_filter( 'wpseo_robots', 'custom_remove_yoast_seo_robots_tag' );

// Add a filter to remove the max-image-preview meta tag
function custom_remove_max_image_preview_meta_tag() {
    // Check if it's the specific page where you want to remove the tag
    if ( is_page_template('template-colleges.php') || is_page_template('template-admission.php') || is_page_template('template-placements.php') || is_page_template('template-specializations.php') ) { 
        // Remove the max-image-preview meta tag
		remove_filter('wp_robots', 'wp_robots_max_image_preview_large');
    }
}

add_action( 'wp_head', 'custom_remove_max_image_preview_meta_tag', 1 );






//Name Validaiton for mobile Titile or Full Name
add_filter( 'wpcf7_validate_text*', 'custom_text_validation_filter', 50, 2 );

function custom_text_validation_filter( $result, $tag ) {
	
	
	if ( 'your-name' == $tag->name ) {
		
		$your_name = isset( $_POST['your-name'] ) ? trim( $_POST['your-name'] ) : '';

		if (preg_match('/[0-9]/', $your_name)) {
			$result->invalidate( $tag, "Please enter your name." );
		}
	}
	
	
	
	  if ( 'your-mobile' == $tag->name ) {
		$your_mobile = isset( $_POST['your-mobile'] ) ? trim( $_POST['your-mobile'] ) : '';
		if (!preg_match('/[0-9]/', $your_mobile)) {
			$result->invalidate( $tag, "Please enter your mobile number." );
		}
		
		if( strlen( $your_mobile ) != 10 ) {
			$result->invalidate( $tag, "Please enter 10 digit mobile number." );
		}
	   
		if( !preg_match( '/^[6-9][0-9]{9}$/', $your_mobile ) ) {
			$result->invalidate( $tag, "Please enter correct mobile number." );
		}
	   
	   
	  }
  
  
 return $result;
}



// Custome Canonical, next and prev link tags
function next_prev_link_tag() {
	
				// remove orderby from canonical links
				function modify_canonical_url($url) {
					if (false !== strpos($url, '?orderby=')) {
						$url = remove_query_arg('orderby', $url);
					}
					return esc_url($url);
				}
			
	
				// Start pagination count = OVERVIEW = ADMISSION = PLACEMENTS = COURSES = SPECIALIZATIONS PAGES
				global $wpdb;
				
				$alphabetOrder = array();
				foreach (range('A', 'Z') as $alphabet){
					$alphabetOrder[]=$alphabet;
				}  
						
				$orderby = (isset($_GET['orderby'])) ? $_GET['orderby'] : 'ASC';
				$page =(get_query_var('paged')) ? get_query_var('paged') : 1;  // Current page number
			
				$first_char = $orderby;
				$postids = $wpdb->get_col($wpdb->prepare("
				SELECT      ID
				FROM        $wpdb->posts
				WHERE       SUBSTR($wpdb->posts.post_title,1,1) = %s
				ORDER BY    $wpdb->posts.post_title",$first_char));
						
				if (in_array(strtoupper($orderby), $alphabetOrder)){
					
					if ( !empty($postids) ) {
						$postids = $postids;
					}else{
						$postids = array('22222222222');
					}

					$order = $orderby;
				
	
				}else{
									
					$order = 'ASC';
					$postids = array();
									
				}
				// End get pagination count = OVERVIEW = ADMISSION = PLACEMENTS = COURSES = SPECIALIZATIONS PAGES
				
				
				
				
		// Set post_type, taxonomies, filter by template page.		
			if( is_page_template('template-colleges.php' ) ){	
				
				$postType = 'page';
				$taxonomy = 'filter';
				$terms = 'colleges';
				
			}elseif( is_page_template('template-admission.php' ) ){	

				$postType = 'page';
				$taxonomy = 'filter';
				$terms = 'admission';


			}elseif( is_page_template('template-placements.php' ) ){	

				$postType = 'page';
				$taxonomy = 'filter';
				$terms = 'placements';

			}elseif( is_page_template('template-courses.php' ) ){	
			
				$postType = 'course';
				$taxonomy = '';
				$terms = '';

			}elseif( is_page_template('template-specializations.php' ) ){
	
				$postType = 'specialization';
				$taxonomy = '';
				$terms = '';


			}elseif( is_page_template('template-city.php' ) ){
	
				$postType = 'city';
				$taxonomy = '';
				$terms = '';

			}elseif( is_page_template('template-state.php' ) ){
	
				$postType = 'statepage';
				$taxonomy = '';
				$terms = '';

			}else{
				
				$postType = 'page';
				$taxonomy = '';
				$terms = '';
			}
				
						
	// generate canonical tag - colleges - admission - placements
	if ( is_page_template('template-colleges.php') || is_page_template('template-admission.php') || is_page_template('template-placements.php') ) { 
		
				$args = array(
							'post__in' => $postids,
							'post_type' => $postType, // Change this to your custom post type if needed
							'post_status' => 'publish',
							'posts_per_page' =>get_post_per_page(),
							'orderby' => 'title',
							'order' => $order,
							'paged' => $page,
							'tax_query' => array(
								array(
									'taxonomy' => $taxonomy, // Replace with your custom taxonomy name
									'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
									'terms'    => $terms, // Replace with the term slug you want to filter by
								),
							),
						);
		
		$posts = new WP_Query($args);
		$total_page_no = $posts->max_num_pages;
		
   		if( $page == 1 &&  $total_page_no == 1){
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				
		}elseif( $page == 1 &&  $page < $total_page_no){	
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
			
   		}elseif( $page < $total_page_no ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
		
		}elseif( $page == $total_page_no && $total_page_no > 1 ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
					
		}else{
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
		}
		
		 				
   }elseif( is_page_template('template-specializations.php') ){
	   
		
		$args = array(
				'post__in' => $postids,
				'post_type' => $postType,
				'post_status' => 'publish',
				'orderby' => 'title',
				'order' => $order,
				'posts_per_page' => get_post_per_page(),
				'paged' => $page,
			);
			
			
		$posts = new WP_Query($args);
		$total_page_no = $posts->max_num_pages;
		
		if( $page == 1 &&  $total_page_no == 1){
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				
		}elseif( $page == 1 &&  $page < $total_page_no){	
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
			
   		}elseif( $page < $total_page_no ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
		
		}elseif( $page == $total_page_no && $total_page_no > 1 ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
					
		}else{
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
		}
   
   
   }elseif( is_page_template('template-courses.php') ){
	   
		
		$args = array(
				'post__in' => $postids,
				'post_type' => $postType,
				'post_status' => 'publish',
				'orderby' => 'title',
				'order' => $order,
				'posts_per_page' => get_post_per_page(),
				'paged' => $page,
			);
			
			
		$posts = new WP_Query($args);
		$total_page_no = $posts->max_num_pages;
		
		
		if( $page == 1 &&  $total_page_no == 1){
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				
		}elseif( $page == 1 &&  $page < $total_page_no){	
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
			
   		}elseif( $page < $total_page_no ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
		
		}elseif( $page == $total_page_no && $total_page_no > 1 ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
					
		}else{
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
		}
   
   

   }elseif( is_page_template('template-city.php') ){
	   
		$args = array(
				'post__in' => $postids,
				'post_type' => $postType,
				'post_status' => 'publish',
				'orderby' => 'title',
				'order' => $order,
				'posts_per_page' => get_post_per_page(),
				'paged' => $page,
			);
			
			
		$posts = new WP_Query($args);
		$total_page_no = $posts->max_num_pages;
				
		if( $page == 1 &&  $total_page_no == 1){
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				
		}elseif( $page == 1 &&  $page < $total_page_no){	
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
			
   		}elseif( $page < $total_page_no ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
		
		}elseif( $page == $total_page_no && $total_page_no > 1 ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
					
		}else{
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
		}
   
   

   }elseif( is_page_template('template-state.php') ){
	   
		$args = array(
				'post__in' => $postids,
				'post_type' => $postType,
				'post_status' => 'publish',
				'orderby' => 'title',
				'order' => $order,
				'posts_per_page' => get_post_per_page(),
				'paged' => $page,
			);
			
			
		$posts = new WP_Query($args);
		$total_page_no = $posts->max_num_pages;
				
		if( $page == 1 &&  $total_page_no == 1){
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				
		}elseif( $page == 1 &&  $page < $total_page_no){	
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
			
   		}elseif( $page < $total_page_no ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
				echo '<link rel="next" href="' . modify_canonical_url( get_pagenum_link($page + 1) ) . '">' . "\n";
		
		}elseif( $page == $total_page_no && $total_page_no > 1 ){

   				echo '<link rel="prev" href="' . modify_canonical_url( get_pagenum_link($page - 1) ) . '">' . "\n";
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
					
		}else{
			
				echo '<link rel="canonical" href="' . modify_canonical_url( get_pagenum_link($page) ) . '">' . "\n";
		}
   
   

   }else{
	   
	   echo '<link rel="canonical" href="' . get_permalink(  get_the_ID()  ) . '">' . "\n";
   }
   
   
   
   
}

add_action( 'wp_head', 'next_prev_link_tag', 1 );





// Disable Canonical for - ALL pages
function remove_canonical() {
    add_filter( 'wpseo_canonical', '__return_false');
}
add_action('wp', 'remove_canonical', -19999);




class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        // Get the title and URL of the menu item
        $title = $item->title;
        $url = $item->url;
        // Get the anchor title (You can customize this logic according to your needs)
        $anchor_title = $title; // Change this to your desired anchor title

        // Add the anchor title to the anchor tag
        $output .= '<li>';
        $output .= '<a href="' . esc_url( $url ) . '" title="' . esc_attr( $anchor_title ) . '">' . esc_html( $title ) . '</a>';
    }
}



function redirect_archive_to_404() {
    if (is_archive()) {
        global $wp_query;
        $wp_query->set_404();
        status_header(404);
        get_template_part(404);
        exit();
    }
}
//add_action('template_redirect', 'redirect_archive_to_404');





final class My_Remove_Post_Type_Slugs {

    /**
     * Define our $types variable.
     */
    protected $types = [];

    /**
     * Constructor.
     */
    public function __construct() {

        // CHANGE THIS ARRAY
        $this->types = [
            'city' => 'city',
			'course'=> 'course',
			'statepage'=> 'statepage',
			'specialization' => 'specialization'
        ];

        add_filter( 'post_type_link', [ $this, 'post_type_link' ], 10, 3 );
        add_action( 'pre_get_posts', [ $this, 'parse_request' ] );
        add_action( 'template_redirect', [ $this, 'template_redirect' ] );
    }

    /**
     * Remove the post type name from the post type link.
     */
    public function post_type_link( $post_link, $post, $leavename ) {
        $post_type = $post->post_type;

        if ( ! array_key_exists( $post_type, $this->types ) || 'publish' !== $post->post_status ) {
            return $post_link;
        }

        $post_link = str_replace( '/' . $this->types[$post_type] . '/', '/', $post_link );

        return $post_link;
    }

    /**
     * Trick WordPress to allow our post types to render without a custom slug.
     */
    public function parse_request( $query ) {
        if ( ! $query->is_main_query() ) {
            return;
        }

        // Only noop our very specific rewrite rule match.
        if ( 2 != count( $query->query ) || ! isset( $query->query['page'] ) ) {
            return;
        }

        // 'name' will be set if post permalinks are just post_name, otherwise the page rule will match.
        if ( ! empty( $query->query['name'] ) ) {
            $array = [ 'post', 'page' ];
            $array = array_merge( $array, array_keys( $this->types ) );
            $query->set( 'post_type', $array );
        }
    }

    /**
     * Redirect the old URL's with the slugs.
     */
    public function template_redirect() {
        if ( is_admin() || is_preview() || ! is_singular( array_keys( $this->types ) ) ) {
            return;
        }
        $post_permalink = trailingslashit( get_permalink() );
        $current_url    = trailingslashit( $this->get_current_url() );
        $post_slug      = get_post_field( 'post_name', get_post() );
        if ( ( $post_permalink && $current_url )
            && ( $post_permalink !== $current_url )
            && ( false !== strpos( $post_permalink, $post_slug ) && false !== strpos( $current_url, $post_slug ) )
        ) {
            wp_safe_redirect( $post_permalink, 301 );
            exit;
        }
    }

    /**
     * Get the current URL helper method.
     */
    protected function get_current_url() {
        global $wp;
        if ( $wp ) {
            return home_url( add_query_arg( [], $wp->request ) );
        }
    }

}
new My_Remove_Post_Type_Slugs;






// search page
function custom_rewrite_rules() {
	add_rewrite_tag(
        '%query_slug%',
        '([^/]+)'
    );
    add_rewrite_rule(
        '^search/([^/]+)/?',
        'index.php?pagename=search&query_slug=$matches[1]',
        'top'
    );
}
add_action('init', 'custom_rewrite_rules');






// slug exists 
function the_slug_exists($post_name, $post_type) {
    global $wpdb;
    if($wpdb->get_row("SELECT post_name FROM {$wpdb->posts} WHERE post_name = '" . $post_name . "' AND post_type = '" . $post_type . "'", 'ARRAY_A')) {
        return true;
    } else {
        return false;
    }
}


// get post type taxonomies
function get_terms_by_post_type($taxonomy, $post_type) {
						//
		global $wpdb;
		
		$query = $wpdb->prepare(
			"SELECT t4.*, t3.term_taxonomy_id, t3.description, COUNT(DISTINCT t2.ID) as `count`
			FROM {$wpdb->term_relationships} AS t1
			LEFT JOIN {$wpdb->posts} AS t2 ON t1.object_id = t2.ID AND t2.post_type = %s
			INNER JOIN {$wpdb->term_taxonomy} AS t3 ON t1.term_taxonomy_id = t3.term_taxonomy_id
			INNER JOIN {$wpdb->terms} AS t4 ON t3.term_id = t4.term_id
			WHERE t3.taxonomy = %s AND t2.post_status='publish'
			GROUP BY t3.term_taxonomy_id ORDER BY t4.slug ASC;",
			$post_type, $taxonomy
		);

		$results = $wpdb->get_results($query);

						//
		return $results;
						
}



// get_term_by_post_slug
function get_term_by_post_slug( $post_name, $prefix ){
	$slug_text=strtolower(str_replace('-', ' ', $post_name));
	$prefix = $prefix;
	$index = strpos($slug_text, $prefix) + strlen($prefix);
	$term_slug = substr($slug_text, $index);
	return sanitize_title($term_slug);
}



// get_term_by_post_slug
function get_term_by_state_name( $term ){
	
	if( isset($term) ){
	
		global $wpdb;
	 	$db_table_name =  $wpdb->prefix. 'states_cities';
		$sql = "SELECT * FROM ". $db_table_name. " WHERE city_slug='" .$term. "'";
		$results = $wpdb->get_results($sql);
		
		if( count($results) > 0){
			
			foreach( $results as $result){
			
				$stateObj = get_term_by( 'slug', $result->state_slug, 'state' );
			
			}
			
			
		}else{
			
				$stateObj = new stdClass(); 
				$stateObj->name = ''; 
				$stateObj->slug = ''; 
			
		}
		
		
	}	
		
	return $stateObj;
}






// pagination function for all post type
function bootstrap_pagination($custom_query) {
    $total_pages = $custom_query->max_num_pages;
    $big = 999999999; // Need an unlikely integer

    echo paginate_links(array(
        'base'    => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format'  => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total'   => $total_pages,
    ));
}


function custom_numeric_pagination($custom_query){
    $total_pages = $custom_query->max_num_pages;
    $big = 999999999;
    $listString = paginate_links(array(
        'base' => str_replace($big, '%#%', get_pagenum_link($big)),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $total_pages,
		'mid_size' => 3,
		'end_size' => 1,
        'prev_text'    => __('← '),
        'next_text'    => __('→'),
        'type'  => 'list',

    ));
    
    $listString = str_replace("<ul class='page-numbers'>", '<ul class="pagination">', $listString);
    $listString = str_replace('page-numbers', 'page-link', $listString);
    $listString = str_replace('<li>', '<li class="page-item">', $listString);
    $listString = str_replace(
        '<li class="page-item"><span aria-current="page" class="page-link current">',
        '<li class="page-item active"><span aria-current="page" class="page-link">',
        $listString
    );


    echo $listString;

}



/**
 * Update post meta for rest_insert_CUSTOM_POST_TYPE.
 *
 * @see https://developer.wordpress.org/reference/hooks/rest_insert_this-post_type/
 * @see https://developer.wordpress.org/reference/functions/update_post_meta/
 */
function post_meta_update_page( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $metas = $request->get_param( 'meta' );
    if ( is_array( $metas ) ) {
        foreach ( $metas as $meta_name => $meta_value ) {
            update_post_meta( $post->ID, $meta_name, $meta_value );
        }
    }
}
add_action( 'rest_insert_page', 'post_meta_update_page', 10, 3 );

function post_meta_update_city( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $metas = $request->get_param( 'meta' );
    if ( is_array( $metas ) ) {
        foreach ( $metas as $meta_name => $meta_value ) {
            update_post_meta( $post->ID, $meta_name, $meta_value );
        }
    }
}
add_action( 'rest_insert_city', 'post_meta_update_city', 10, 3 );

function post_meta_update_specialization( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $metas = $request->get_param( 'meta' );
    if ( is_array( $metas ) ) {
        foreach ( $metas as $meta_name => $meta_value ) {
            update_post_meta( $post->ID, $meta_name, $meta_value );
        }
    }
}
add_action( 'rest_insert_specialization', 'post_meta_update_specialization', 10, 3 );


function post_meta_update_course( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $metas = $request->get_param( 'meta' );
    if ( is_array( $metas ) ) {
        foreach ( $metas as $meta_name => $meta_value ) {
            update_post_meta( $post->ID, $meta_name, $meta_value );
        }
    }
}
add_action( 'rest_insert_course', 'post_meta_update_course', 10, 3 );



function post_meta_update_statepage( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $metas = $request->get_param( 'meta' );
    if ( is_array( $metas ) ) {
        foreach ( $metas as $meta_name => $meta_value ) {
            update_post_meta( $post->ID, $meta_name, $meta_value );
        }
    }
}
add_action( 'rest_insert_statepage', 'post_meta_update_statepage', 10, 3 );






//Assign custom taxonomy to post with REST API
function action_rest_insert_page( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $params = $request->get_json_params();
    if(array_key_exists("terms", $params)) {
        foreach($params["terms"] as $taxonomy => $terms) {
            wp_set_post_terms($post->ID, $terms, $taxonomy);
        }
    }
}

add_action("rest_insert_page", "action_rest_insert_page", 10, 3);
add_action('rest_after_insert_page', 'action_rest_insert_page', 10, 3);




//Assign custom taxonomy to specialization with REST API
function action_rest_insert_specialization( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $params = $request->get_json_params();
    if(array_key_exists("terms", $params)) {
        foreach($params["terms"] as $taxonomy => $terms) {
            wp_set_post_terms($post->ID, $terms, $taxonomy);
        }
    }
}

add_action("rest_insert_specialization", "action_rest_insert_specialization", 10, 3);
add_action('rest_after_insert_specialization', 'action_rest_insert_specialization', 10, 3);


//Assign custom taxonomy to course with REST API
function action_rest_insert_course( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $params = $request->get_json_params();
    if(array_key_exists("terms", $params)) {
        foreach($params["terms"] as $taxonomy => $terms) {
            wp_set_post_terms($post->ID, $terms, $taxonomy);
        }
    }
}

add_action("rest_insert_course", "action_rest_insert_course", 10, 3);
add_action('rest_after_insert_course', 'action_rest_insert_course', 10, 3);


//Assign custom taxonomy to statepage with REST API
function action_rest_insert_statepage( \WP_Post $post, \WP_REST_Request $request, bool $creating ): void {
    $params = $request->get_json_params();
    if(array_key_exists("terms", $params)) {
        foreach($params["terms"] as $taxonomy => $terms) {
            wp_set_post_terms($post->ID, $terms, $taxonomy);
        }
    }
}

add_action("rest_insert_statepage", "action_rest_insert_statepage", 10, 3);
add_action('rest_after_insert_statepage', 'action_rest_insert_statepage', 10, 3);







function get_breadcrumb() {
	
	if (is_front_page() || is_home()) {
		//
	} elseif ( is_single() ) {
		
		
		if( get_post_type(get_the_ID())=='post' ){
			?>
			<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
			<li><a href="<?php echo home_url("/blog"); ?>">Blog</a></li>
			<li><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></li>
			<?php 	

		}

		if( get_post_type(get_the_ID())=='specialization' ){
		
				$cat_slug = "Specialization";
					
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					if (preg_match('/(.*?)-in-/', $current_slug, $matches)) {
						$page_slug = $matches[1];	
					}
					
					$overview_page = get_page_by_path($page_slug);
					
					if(!empty($overview_page->post_name)){
					
						$overview_url= home_url("/").$overview_page->post_name;
						
					}else{
						
						$overview_url= '';
					}
					
					if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
						$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							
					}else{
						
						$college_name = get_post_meta($overview_page->ID, 'college_name', true);
						
					}
					
					
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
					
					
						// overview page title
						if( !empty($college_popular_name) ){
							
							$overview_page_title = $college_popular_name." BCA";
							
						}elseif(!empty($college_name)){
							
							$overview_page_title = $college_name." BCA";
							
						}else{
							
							$overview_page_title = get_the_title();;
							
						}
					
					
					
					
					if (preg_match('/-in-(.*)$/', $current_slug, $matches2)) {
						$specialization = $matches2[1];
						$specialization = "BCA&nbsp;in&nbsp;".ucwords(str_replace('-', ' ', $specialization));
					}else{
						
						$specialization = "";
					}
					
					
					
					
					
				
			?>
			<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
			<li><a href="<?php echo $overview_url; ?>"><?php echo $overview_page_title; ?></a></li>
			<li><?php echo $specialization; ?></li>
			<?php 	
		
		
		}
		
		
		
		// Courses breadcrumb
		if( get_post_type(get_the_ID())=='course' ){
		
				$cat_slug = "course";
					
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					$page_slug= preg_replace('/-courses/', '', $current_slug);
				
					$overview_page = get_page_by_path($page_slug);
					
					if($overview_page->post_name){
					
						$overview_url= home_url("/").$overview_page->post_name;
						
					}else{
						
						$overview_url= "#";
					}
					
					if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true)." BCA";
											
					}elseif(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
											
							$college_popular_name = get_post_meta(get_the_ID(), 'college_name', true)." BCA";
											
					}else{				
							
							$college_popular_name = get_the_title();
											
					}
					
					if( !empty($overview_page->ID) ){
					
					
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "slugs"));
						if( count($locationArray) == 1 ){
							
							$get_city = implode(',', $locationArray);
							
							$cities_page_url = home_url("/")."bca-colleges-in-".$get_city;
							$cities_page_title = "BCA Colleges in&nbsp;".ucfirst($get_city);
							
						}else{
							$get_city ="";
							$cities_page_url = "#";
							$cities_page_title = '';
						}
						
						
					}else{
						
						$get_city ="";
						$cities_page_url = "#";
						$cities_page_title = "";
						
					}
					
					
					
					
				
			?>
			<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
			<li><a href="<?php echo $cities_page_url; ?>"><?php echo $cities_page_title; ?></a></li>
			<li><a href="<?php echo $overview_url; ?>"><?php echo $college_popular_name; ?></a></li>
			<li>Courses</li>
			<?php 	
		
		
		}
		
		
		//city listing page	// Courses breadcrumb
		if( get_post_type(get_the_ID())=='city' ){
		
			?>
			<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
			<li><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></li>
			<?php 	
		
		}
		
		
		
		//statepage listing page	// statepage breadcrumb
		if( get_post_type(get_the_ID())=='statepage' ){
		
			?>
			<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
			<li><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></li>
			<?php 	
		
		}
		
		
    } elseif (is_page()) {

		$page_id = get_the_ID(); 
		$taxonomy = 'filter'; 
		$terms = wp_get_post_terms($page_id, $taxonomy);		
		if (has_term('', $taxonomy, $page_id)) {
			foreach ($terms as $term) {

				//echo $term->slug."</br>";

				if($term->slug=="colleges"){
					
						$cat_slug = "Overview";
						
						$page_slug = get_post_field( 'post_name', get_the_ID());
						$overview_page = get_page_by_path($page_slug);	
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
								
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							
						}else{
							
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
								
						}
					
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						// overview page title
						if( !empty($college_popular_name) ){
							
							$overview_page_title = $college_popular_name." BCA";
							
						}elseif(!empty($college_name)){
							
							$overview_page_title = $college_name." BCA";
							
						}else{
							
							$overview_page_title = get_the_title();;
							
						}
						
						
						
					
					
					if( !empty($overview_page->ID) ){
					
						$overview_url= home_url("/").$overview_page->post_name;
					
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "slugs"));
						
						if( count($locationArray) == 1 ){
							
							$get_city = implode(',', $locationArray);
							$cities_page_url = home_url("/")."bca-colleges-in-".$get_city;
							$cities_page_title = "BCA Colleges in&nbsp;".ucfirst($get_city);
							
						}else{
							$get_city ="";
							$cities_page_url ="";
							$cities_page_title = "";
						}
						
						
					}else{
						
						$get_city ="";
						$cities_page_url ="";
						$cities_page_title = "";
						$overview_url= '#';
						
					}
					
					
					
					
					?>
					<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
					<li><a href="<?php echo $cities_page_url; ?>"><?php echo $cities_page_title; ?></a></li>
					<li><?php echo $overview_page_title; ?></li>
					
					<?php 	
					
					
					
				}elseif($term->slug=="admission"){
				
					$cat_slug = "Admission";
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					if (preg_match('/(.*?)-admission/', $current_slug, $matches)) {
						$page_slug = $matches[1];	
					}
					
					$overview_page = get_page_by_path($page_slug);	
					$admission_url =  get_permalink();
					
					if( !empty($overview_page->post_name) ){
						
						$overview_url= home_url("/").$overview_page->post_name;
						$placements_url = home_url("/").$page_slug."-placements";
						
					}else{
						
						$overview_url= '#';
						$placements_url = '#';
						
					}
					
			
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
						
						}else{
							
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
							
						}
						
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						
						// overview page title
						if( !empty($college_popular_name) ){
							
							$overview_page_title = $college_popular_name." BCA";
							
						}elseif(!empty($college_name)){
							
							$overview_page_title = $college_name." BCA";
							
						}else{
							
							$overview_page_title = get_the_title();;
							
						}
						
						
						
						if( !empty($overview_page->ID) ){
						
						
							$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "slugs"));
							if( count($locationArray) == 1 ){
								
								$get_city = implode(',', $locationArray);
								
								$cities_page_url = home_url("/")."bca-colleges-in-".$get_city;
								$cities_page_title = "BCA Colleges in&nbsp;".ucfirst($get_city);
								
							}else{
								$get_city ="";
								$cities_page_url ="";
								$cities_page_title = "";
							}
							
							
						}else{
							
							$get_city ="";
							$cities_page_url ="";
							$cities_page_title = "";
							
						}
						
				
					?>
					<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
					<li><a href="<?php echo $cities_page_url; ?>"><?php echo $cities_page_title; ?></a></li>
					<li><a href="<?php echo $overview_url; ?>"><?php echo $overview_page_title; ?></a></li>
					<li><?php echo $cat_slug; ?></li>
					<?php 
				
				
				}elseif($term->slug=="placements"){
				
				
					$cat_slug = "Placements";
				
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					if (preg_match('/(.*?)-placements/', $current_slug, $matches)) {
						$page_slug = $matches[1];	
					}
					
					$overview_page = get_page_by_path($page_slug);	
					$placements_url =  get_permalink();
					
					if( !empty($overview_page->post_name) ){
						
						$overview_url= home_url("/").$overview_page->post_name;
						$admission_url = home_url("/").$page_slug."-admission";	
						
					}else{
						$overview_url= '#';
						$admission_url = '#';
					}
					
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							
							
						}else{
							
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
							
						}
						
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						
						// overview page title
						if( !empty($college_popular_name) ){
							
							$overview_page_title = $college_popular_name." BCA";
							
						}elseif( !empty($college_name) ){
							
							$overview_page_title = $college_name." BCA";
							
						}else{
							
							$overview_page_title = get_the_title();;
							
						}
						
						
						if( !empty($overview_page->ID) ){
						
						
							$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "slugs"));
							if( count($locationArray) == 1 ){
								
								$get_city = implode(',', $locationArray);
								
								$cities_page_url = home_url("/")."bca-colleges-in-".$get_city;
								$cities_page_title = "BCA Colleges in&nbsp;".ucfirst($get_city);
								
							}else{
								$get_city ="";
								$cities_page_url ="";
								$cities_page_title = "";
							}
							
							
						}else{
							
							$get_city ="";
							$cities_page_url ="";
							$cities_page_title = "";
						}	
				
					?>
					<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
					<li><a href="<?php echo $cities_page_url; ?>"><?php echo $cities_page_title; ?></a></li>
					<li><a href="<?php echo $overview_url; ?>"><?php echo $overview_page_title; ?></a></li>
					<li><?php echo $cat_slug; ?></li>
					<?php 
				
				
				}	
			}
			
		}else{
			
			?>
                <li><a href="<?php echo home_url(); ?>"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
                <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
			<?php
			
			
		}
		
		
		
		
		
    } elseif (is_search()) {
		
		?>
		<li><a href="<?php echo home_url(); ?>" rel="nofollow"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
        <li>&nbsp;&nbsp;Search Results for... <em><?php the_search_query(); ?></em></li>
		<?php 
		
		
    }
	
	
		if( is_category() || is_tag() ){
			$category = get_queried_object();
			?>
                <li><a href="<?php echo home_url(); ?>"><img src="<?php echo get_bloginfo('template_url'); ?>/images/home-icon.svg" alt="home" width="14" height="15"/></a></li>
                <li><a href="<?php home_url( $category->slug ); ?>"><?php echo $category->name; ?></a></li>
			<?php
		}
		
		
		
	
	
	
}
add_action('get_custom_breadcrumb','get_breadcrumb');




add_filter('get_the_archive_title', 'my_get_the_archive_title' );
function my_get_the_archive_title( $title ) {
    if ( is_category() ) {
        $title = single_cat_title( '', false );
    } elseif ( is_tag() ) {
        $title = single_tag_title( '', false );
    } elseif ( is_author() ) {
        $title = '<span class="vcard">' . get_the_author() . '</span>' ;
    }

    return $title;
}




















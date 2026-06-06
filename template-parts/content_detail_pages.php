<?php

global $logo_base_url;
$last_updated_date = get_post_modified_time('F d, Y g:i A'); 

$cat_slug ="";
$overview_active ="";
$admission_active ="";
$placements_active ="";
$courses_active ="";
$overview_page="";
$overview_url= '';
$admission_url = '';
$placements_url = '';
$courses_url =  '';
$college_name ="";
$college_name_slug ="";
$college_popular_name ="";
$h1_title ="";
$logo_url ="";
$rating ="";
$estd_in_date ="";
$estd_in="";
$ranking ="";
$accreditation ="";
$alt_title="";
$get_college_name="";
$page_slug = "";
	
	if( !empty(get_state_name()) ){
		
		$state_name = get_state_name();
		$state_name = ", ".$state_name;
		
	}else{
		
		$state_name ='';
		
		
	}


$page_id = get_the_ID(); 
$taxonomy = 'filter'; 
	$terms = wp_get_post_terms($page_id, $taxonomy);		
	if (has_term('', $taxonomy, $page_id)) {
		foreach ($terms as $term) {		
		
			//colleges, admission, placements
			if($term->slug=="colleges"){
				
				$cat_slug = "colleges";
				
				$overview_active ="active";
				$admission_active ="";
				$placements_active ="";
				$courses_active = "";
				
				$overview_url= get_permalink();
				$overview_url_title = get_the_title();
					
					
				$page_slug = get_post_field( 'post_name', get_the_ID());	
				
				//check overview pages exists or not
				$overview_page = get_page_by_path($page_slug);	
				if( !empty($overview_page) ){
					
					$admission_url = home_url("/").$page_slug."-admission";	
					$placements_url = home_url("/").$page_slug."-placements";
					$courses_url = home_url("/").$page_slug."-courses";
					
					$admission_url_title = get_the_title()."&nbsp;Admission";	
					$placements_url_title = get_the_title()."&nbsp;Placements";
					$courses_url_title = get_the_title()."&nbsp;Courses";
					
					
				}else{
					
					$admission_url = '#';	
					$placements_url = '#';	
					$courses_url = '#';					
					
					$admission_url_title = '';	
					$placements_url_title = '';	
					$courses_url_title = '';
					
					
					$overview_page_id = get_the_ID();
					
				}	
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
							
						}else{
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
						}
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'h1_title', true) )){
							$h1_title = get_post_meta(get_the_ID(), 'h1_title', true);
						}else{
							$h1_title = get_post_meta($overview_page->ID, 'h1_title', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
							
							$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
						
						}elseif(!empty( get_post_meta($overview_page->ID, 'university_logo_url', true) )){

							$logo_url = $logo_base_url.get_post_meta($overview_page->ID, 'university_logo_url', true);
							
						}else{
							
							$logo_url = get_dummy_logo();
							
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'rating', true) )){
							$rating = get_post_meta(get_the_ID(), 'rating', true);
						}else{
							$rating = get_post_meta($overview_page->ID, 'rating', true);
						}

						if(!empty( get_post_meta(get_the_ID(), 'estd_in', true) )){
                            $estd_in_date = get_post_meta(get_the_ID(), 'estd_in', true);
                        }else{
                            $estd_in_date = get_post_meta($overview_page->ID, 'estd_in', true);
                        }
                        
                         if( !empty($estd_in_date) ){
							
							$startDate = new DateTime($estd_in_date);
							$estd_in = $startDate->format('Y');
							
						}else{
							
							$estd_in='';
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'ranking', true) )){
							$ranking = get_post_meta(get_the_ID(), 'ranking', true);
						}else{
							$ranking = get_post_meta($overview_page->ID, 'ranking', true);
						}
						
						
						if(!empty( get_post_meta(get_the_ID(), 'accreditation', true) )){
							$accreditation = get_post_meta(get_the_ID(), 'accreditation', true);
						}else{
							$accreditation = get_post_meta($overview_page->ID, 'accreditation', true);
						}
						
						
						
						
						
						
						
						$locationArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
						if( count($locationArray) > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						
						$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}	
				
				
						
			}elseif($term->slug=="admission"){
			
					$cat_slug = "admission";
					
					$overview_active ="";
					$admission_active ="active";
					$placements_active ="";
					$courses_active = "";
					
					$admission_url =  get_permalink();
					$admission_url_title = get_the_title();
					
					
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					if (preg_match('/(.*?)-admission/', $current_slug, $matches)) {
						$page_slug = $matches[1];	
					}
					
					
					//check overview pages exists or not
					$overview_page = get_page_by_path($page_slug);	
					if( !empty($overview_page) ){
						
						$overview_url = home_url("/").$overview_page->post_name;
						$placements_url = home_url("/").$overview_page->post_name."-placements";
						$courses_url = home_url("/").$overview_page->post_name."-courses";
						
						$overview_url_title = $overview_page->post_title;
						$placements_url_title = $overview_page->post_title."&nbsp;Placements";
						$courses_url_title = $overview_page->post_title."&nbsp;Courses";
					
					
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "names"));
						if( count($locationArray) > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						
						
						$stateArray = wp_get_post_terms($overview_page->ID, 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
					
					
					}else{
						
						$overview_url = '#';
						$placements_url = '#';
						$courses_url = '#';
						
						$overview_url_title = '';
						$placements_url_title = '';
						$courses_url_title = '';
						
						
						$locationArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
						if( count($locationArray) > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
						
					}

				
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
							
						}else{
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
						}
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
			
						if(!empty( get_post_meta(get_the_ID(), 'h1_title', true) )){
							$h1_title = get_post_meta(get_the_ID(), 'h1_title', true);
						}else{
							$h1_title = get_post_meta($overview_page->ID, 'h1_title', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
							
							$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
						
						}elseif(!empty( get_post_meta($overview_page->ID, 'university_logo_url', true) )){

							$logo_url = $logo_base_url.get_post_meta($overview_page->ID, 'university_logo_url', true);
							
						}else{
							
							$logo_url = get_dummy_logo();
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'rating', true) )){
							$rating = get_post_meta(get_the_ID(), 'rating', true);
						}else{
							$rating = get_post_meta($overview_page->ID, 'rating', true);
						}
						if(!empty( get_post_meta(get_the_ID(), 'estd_in', true) )){
                            $estd_in_date = get_post_meta(get_the_ID(), 'estd_in', true);
                        }else{
                            $estd_in_date = get_post_meta($overview_page->ID, 'estd_in', true);
                        }
                        
                         if( !empty($estd_in_date) ){
							
							$startDate = new DateTime($estd_in_date);
							$estd_in = $startDate->format('Y');
							
						}else{
							
							$estd_in='';
						}

						
						if(!empty( get_post_meta(get_the_ID(), 'ranking', true) )){
							$ranking = get_post_meta(get_the_ID(), 'ranking', true);
						}else{
							$ranking = get_post_meta($overview_page->ID, 'ranking', true);
						}
						
						
						if(!empty( get_post_meta(get_the_ID(), 'accreditation', true) )){
							$accreditation = get_post_meta(get_the_ID(), 'accreditation', true);
						}else{
							$accreditation = get_post_meta($overview_page->ID, 'accreditation', true);
						}
						
						
						
						
						
					 	
			}elseif( $term->slug=="placements" ){
		
					$cat_slug = "placements";
					
					$overview_active ="";
					$admission_active ="";
					$placements_active ="active";
					$courses_active = "";
					
					$placements_url =  get_permalink();
					$placements_url_title = get_the_title();
					
					$current_slug = get_post_field( 'post_name', get_the_ID());
					
					if (preg_match('/(.*?)-placements/', $current_slug, $matches)) {
						$page_slug = $matches[1];	
					}
					
					//check overview pages exists or not
					$overview_page = get_page_by_path($page_slug);	
					if( !empty($overview_page) ){	
					
						$overview_url= home_url("/").$overview_page->post_name;
						$admission_url = home_url("/").$overview_page->post_name."-admission";	
						$courses_url = home_url("/").$overview_page->post_name."-courses";
						
						$overview_url_title = $overview_page->post_title;
						$admission_url_title = $overview_page->post_title."&nbsp;Admission";	
						$courses_url_title = $overview_page->post_title."&nbsp;Courses";	
						
						
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "names"));
						if( count($locationArray) > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						$stateArray = wp_get_post_terms($overview_page->ID, 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
						
					}else{
						
						$overview_url = '#';
						$admission_url = '#';
						$courses_url = '#';
						
						$overview_url_title = '';
						$admission_url_title = '';	
						$courses_url_title = '';	
						
						$locationArray = wp_get_post_terms(get_the_ID(), 'location',  array("fields" => "names"));
						if( count($locationArray) > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						
						$stateArray = wp_get_post_terms(get_the_ID(), 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
						
						
						
					}
					
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
							
						}else{
							$college_name = get_post_meta($overview_page->ID, 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
						}
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
			
						if(!empty( get_post_meta(get_the_ID(), 'h1_title', true) )){
							$h1_title = get_post_meta(get_the_ID(), 'h1_title', true);
						}else{
							$h1_title = get_post_meta($overview_page->ID, 'h1_title', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
							
							$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
						
						}elseif(!empty( get_post_meta($overview_page->ID, 'university_logo_url', true) )){

							$logo_url = $logo_base_url.get_post_meta($overview_page->ID, 'university_logo_url', true);
							
						}else{
							
							$logo_url = get_dummy_logo();
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'rating', true) )){
							$rating = get_post_meta(get_the_ID(), 'rating', true);
						}else{
							$rating = get_post_meta($overview_page->ID, 'rating', true);
						}
						if(!empty( get_post_meta(get_the_ID(), 'estd_in', true) )){
                            $estd_in_date = get_post_meta(get_the_ID(), 'estd_in', true);
                        }else{
                            $estd_in_date = get_post_meta($overview_page->ID, 'estd_in', true);
                        }
                        
                         if( !empty($estd_in_date) ){
							
							$startDate = new DateTime($estd_in_date);
							$estd_in = $startDate->format('Y');
							
						}else{
							
							$estd_in='';
						}

						
						if(!empty( get_post_meta(get_the_ID(), 'ranking', true) )){
							$ranking = get_post_meta(get_the_ID(), 'ranking', true);
						}else{
							$ranking = get_post_meta($overview_page->ID, 'ranking', true);
						}
						
						
						if(!empty( get_post_meta(get_the_ID(), 'accreditation', true) )){
							$accreditation = get_post_meta(get_the_ID(), 'accreditation', true);
						}else{
							$accreditation = get_post_meta($overview_page->ID, 'accreditation', true);
						}
						
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "names"));
						if( count($locationArray) == 1 ){
							
							$get_city = implode(',', $locationArray);
						
						}else{
						
							$get_city="";
						
						}		
					 	
		
		
			}
		
		}

	}
	
	
	

		// if post type specialization 
		
			if( get_post_type(get_the_ID())=='specialization' ){
				
				
					$cat_slug = "specialization";
				
					$overview_active = "";
					$courses_active = "";
					$admission_active = "";
					$placements_active = "";
				
				
					$instituteArr = wp_get_post_terms(get_the_ID(), 'institute',  array("fields" => "slugs"));
					$page_term_slug = $instituteArr[0]."-bca";
				
					//check overview pages exists or not
					$overview_page = get_page_by_path($page_term_slug);	
					
					
					
					if( !empty($overview_page) ){
						
						$overview = $overview_page->post_name;
						$overview_title = $overview_page->post_title;
						$page_slug = $overview_page->post_name;
						
					}else{
						
						$current_slug = get_post_field( 'post_name', get_the_ID());
						if (preg_match('/(.*?)-in-/', $current_slug, $matches)) {
							$page_slug = $matches[1];	
						}
						
						$overview_page = get_page_by_path($page_slug);	
						if( !empty($overview_pag) ){	
							
							$overview = $overview_page->post_name;
							$overview_title = $overview_page->post_title;
							
						}else{
							
							$overview = '';
							$overview_title = '';
							
						}	
					}
					
				
					//Create menu link
					if( !empty($overview) ){
						
						$overview_url= home_url("/").$overview;
						$admission_url = home_url("/").$overview."-admission";	
						$placements_url =  home_url("/").$overview."-placements";
						$courses_url =  home_url("/").$overview."-courses";
						
					}else{
						
						$overview_url= '';
						$admission_url = '';
						$placements_url = '';
						$courses_url = '';
					}
					
					
					//Create menu name
					if( !empty($overview_title) ){
						
						$overview_url_title = $overview_title;
						$admission_url_title = $overview_title."&nbsp;Admission";	
						$placements_url_title = $overview_title."&nbsp;Placements";
						$courses_url_title = $overview_title."&nbsp;Courses";
						
					}else{
						
						$overview_url_title= '';
						$admission_url_title = '';
						$placements_url_title = '';
						$courses_url_title = '';
						
					}
					
					
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
							
						}
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						
			
						if(!empty( get_post_meta(get_the_ID(), 'h1_title', true) )){
							$h1_title = get_post_meta(get_the_ID(), 'h1_title', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
							
							$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
						
						}else{
							
							$logo_url = get_dummy_logo();
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'rating', true) )){
							$rating = get_post_meta(get_the_ID(), 'rating', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'estd_in', true) )){
                            $estd_in_date = get_post_meta(get_the_ID(), 'estd_in', true);
                        }else{
                            $estd_in_date = get_post_meta($overview_page->ID, 'estd_in', true);
                        }
                        
                         if( !empty($estd_in_date) ){
							
							$startDate = new DateTime($estd_in_date);
							$estd_in = $startDate->format('Y');
							
						}else{
							
							$estd_in='';
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'ranking', true) )){
							$ranking = get_post_meta(get_the_ID(), 'ranking', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'accreditation', true) )){
							$accreditation = get_post_meta(get_the_ID(), 'accreditation', true);
						}
						
					   
					   $locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "names"));
						if( count($locationArray)  > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						
						$stateArray = wp_get_post_terms($overview_page->ID, 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
					
		
		
		
			}
	
	
	
		// if post type course 
		
			if( get_post_type(get_the_ID())=='course' ){
				
				
					$cat_slug = "course";
				
					$overview_active ="";
					$admission_active ="";
					$placements_active ="";
					$courses_active = "active";
				
					$instituteArr = wp_get_post_terms(get_the_ID(), 'institute',  array("fields" => "slugs"));
					$page_term_slug = $instituteArr[0]."-bca";
				
					//check overview pages exists or not
					$overview_page = get_page_by_path($page_term_slug);	
					if( !empty($overview_page) ){
						
						$overview = $overview_page->post_name;
						$overview_title = $overview_page->post_title;
						$page_slug = $overview_page->post_name;
						
					}else{
						
						$current_slug = get_post_field( 'post_name', get_the_ID());
						
						$page_slug = preg_replace('/-courses/', '', $current_slug);
						
						$overview_page = get_page_by_path($page_slug);	
						if( !empty($overview_pag) ){	
							
							$overview = $overview_page->post_name;
							$overview_title = $overview_page->post_title;
							
						}else{
							
							$overview = '';
							$overview_title = '';
							
						}	
					}
					
				
					//Create menu link
					if( !empty($overview) ){
						
						$overview_url= home_url("/").$overview;
						$admission_url = home_url("/").$overview."-admission";	
						$placements_url =  home_url("/").$overview."-placements";
						$courses_url =  home_url("/").$overview."-courses";
						
					}else{
						
						$overview_url= '';
						$admission_url = '';
						$placements_url = '';
						$courses_url =  '';
						
					}
					
					
					//Create menu name
					if( !empty($overview_title) ){
						
						$overview_url_title = $overview_title;
						$admission_url_title = $overview_title."&nbsp;Admission";	
						$placements_url_title = $overview_title."&nbsp;Placements";
						$courses_url_title = $overview_title."&nbsp;Courses";
						
					}else{
						
						$overview_url_title= '';
						$admission_url_title = '';
						$placements_url_title = '';
						$courses_url_title = '';
						
					}
					
					
					
						if(!empty(get_post_meta(get_the_ID(), 'college_name', true))){
							
							$college_name = get_post_meta(get_the_ID(), 'college_name', true);
							$college_name_slug = sanitize_title($college_name);
							
						}
						
						if(!empty(get_post_meta(get_the_ID(), 'college_popular_name', true))){
							
							$college_popular_name = get_post_meta(get_the_ID(), 'college_popular_name', true);
							
						}else{
							$college_popular_name = get_post_meta($overview_page->ID, 'college_popular_name', true);
							
						}
						
						
			
						if(!empty( get_post_meta(get_the_ID(), 'h1_title', true) )){
							$h1_title = get_post_meta(get_the_ID(), 'h1_title', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'university_logo_url', true) )){
							
							$logo_url = $logo_base_url.get_post_meta(get_the_ID(), 'university_logo_url', true);
						
						}else{
							
							$logo_url = get_dummy_logo();
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'rating', true) )){
							$rating = get_post_meta(get_the_ID(), 'rating', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'estd_in', true) )){
                            $estd_in_date = get_post_meta(get_the_ID(), 'estd_in', true);
                        }else{
                            $estd_in_date = get_post_meta($overview_page->ID, 'estd_in', true);
                        }
                        
                        if( !empty($estd_in_date) ){
							
							$startDate = new DateTime($estd_in_date);
							$estd_in = $startDate->format('Y');
							
						}else{
							
							$estd_in='';
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'ranking', true) )){
							$ranking = get_post_meta(get_the_ID(), 'ranking', true);
						}
						
						if(!empty( get_post_meta(get_the_ID(), 'accreditation', true) )){
							$accreditation = get_post_meta(get_the_ID(), 'accreditation', true);
						}
						
					   
					
						$locationArray = wp_get_post_terms($overview_page->ID, 'location',  array("fields" => "names"));
						if( count($locationArray)  > 0 ){
							
							$get_city = implode(", ", $locationArray);
						
						}else{
						
							$get_city="";
						
						}	
						
						$stateArray = wp_get_post_terms($overview_page->ID, 'state',  array("fields" => "names"));
						if( count($stateArray) > 0 ){
							
							$state_name = "( ". implode(', ', $stateArray) ." )";
							
						}else{
						
							$state_name="";
						
						}
		
		
			}
			

// for detail page top section logo alt title
	if( !empty($college_popular_name) ){
		$get_college_name = $college_popular_name; 
	}else if( !empty($college_name) ){
		$get_college_name = $college_name;
	}else{
		$get_college_name = get_the_title();
	}
	
	// Alt Tag title etc. 
	switch ($cat_slug) {
	  case "specialization":
		$alt_title = get_the_title();
		break;	
	  case "course":
		$alt_title = $get_college_name." BCA Courses";
		break;	
	  case "placements":
		$alt_title = $get_college_name." BCA Placements";
		break;
	  case "admission":
		$alt_title = $get_college_name." BCA Admission";
		break;
	  default:
		$alt_title = $get_college_name." BCA";
	}
	
?>

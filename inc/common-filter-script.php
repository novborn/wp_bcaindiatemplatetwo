<?php

//find Similar First WordStates
function findSimilarFirstWordStates($array1, $array2) {
		$similarStates = array();
		foreach ($array1 as $state1) {
			$firstWord1 = strtolower(explode(' ', $state1)[0]); // Extract and lowercase the first word of each state in array1
			foreach ($array2 as $state2) {
			$firstWord2 = strtolower(explode(' ', $state2)[0]); // Extract and lowercase the first word of each state in array2
				if ($firstWord1 === $firstWord2) { // If the first words match
					$similarStates[] = $state1; // Add the state from array1 to the list of similar states
					break; // Break the inner loop to avoid duplicate entries
				}
			}
		}
	return $similarStates;
}
			
			
			
 // Get All Cities by State Slug
 function getstatewiseCities($currentState){
	 
	global $wpdb;
	$resultsArr = array();
	
	$db_table_name =  $wpdb->prefix. 'states_cities';
	$sql = "SELECT * FROM ". $db_table_name. " WHERE state_slug='" .$currentState. "'";
	$results = $wpdb->get_results($sql);
	$resultsArr[] = $results;
	 
	$allcityArr = array();
	foreach ($resultsArr as $innerArray) {
		foreach ($innerArray as $obj) {

			$allcityArr[] = $obj->city_slug;
			
		}
	}
	 
	return $allcityArr;
 }


	//Clear Redirection
	function clearAll(){
		$countryListing = strtolower(webPrefix()). "-colleges-in-india";		   
		if (the_slug_exists($countryListing,'page')){
								
			$clearAll = home_url("/").$countryListing;
									
		}
		
		return $clearAll;
	}
	
	
	//Clear redirectbystate
	function redirectbystate($state_term){
		$stateListing = strtolower(webPrefix()). "-colleges-in-" .$state_term;		   
		if (the_slug_exists($stateListing,'state')){
								
			$stateListing = home_url("/").$stateListing;
									
		}
		
		return $stateListing;
	}
	


	// Filter H1 Title for multiple search page
function generateCollegeList($states, $cities, $studymode, $instype, $total) {
		
		
		$stateArray = array();
		foreach ($states as $stateItem) {
			$stateItem = ucwords(str_replace('-', ' ', $stateItem));
			
			if( $stateItem=='Delhi / Ncr'){
				$stateItem ='Delhi / NCR';
			}else{
				$stateItem = $stateItem;
			}
			
			$stateArray[] = $stateItem;
		}
		
		$citiesArray = array();
		foreach ($cities as $citiesItem) {
			$citiesItem = ucwords(str_replace('-', ' ', $citiesItem)); 
			$citiesArray[] = $citiesItem;
		}
		
		
		$state_city_merge = array_merge($stateArray,$citiesArray);
		
		$foundCities = array_map('ucwords', $state_city_merge);
		$foundStudymode = array_map('ucwords', $studymode);
		$foundInstype = array_map('ucwords', $instype);


		$stateCount = count($stateArray);
		$citiesCount = count($foundCities);
		$studymodeCount = count($foundStudymode);
		$instypeCount = count($foundInstype);
		
			
					if ($citiesCount === 1) {
						
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(' ',$foundCities);
					
					} elseif ($citiesCount === 2) {
						
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(' and ', $foundCities);
					
					} elseif ($citiesCount > 2) {
					
						$lastCity = array_pop($foundCities);
						return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . implode(', ', $foundCities) . " and " . $lastCity;
					
					} else {
					
							if ($studymodeCount > 0 OR $instypeCount > 0 ) {
								return "List of " . $total . " " . implode(', ', $foundInstype) . " Colleges " . implode(', ', $foundStudymode) . " in " . "India";
							} else {
								return "List of " . $total. " BCA Colleges in India";
							}
					
					}
					
						
					
		
			return "List of " . $total. " BCA Colleges in India";		
		}
			
		




		  function findSimilarFirstWordCities($array1, $array2) {
				$similarStates = array();
				foreach ($array1 as $state1) {
					$firstWord1 = strtolower(explode(' ', $state1)[0]); // Extract and lowercase the first word of each state in array1
					foreach ($array2 as $state2) {
						$firstWord2 = strtolower(explode(' ', $state2)[0]); // Extract and lowercase the first word of each state in array2
						if ($firstWord1 === $firstWord2) { // If the first words match
							$similarStates[] = $state1; // Add the state from array1 to the list of similar states
							break; // Break the inner loop to avoid duplicate entries
						}
					}
				}
				return $similarStates;
			}




function study_mode_filter(){
	
	$post_type = "page";
	$current_term = isset($_POST['current_term']) ? $_POST['current_term'] : array();

	$studymodes = get_terms_by_post_type('studymode', $post_type);
								
	if(count($studymodes) > 0){
			?>
		
			
				<div class="filter-accord-heading" id="sm_title">Study Mode</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="studymode" placeholder="Study Mode" />
                            <div class="checkbox-block studymode-checkboxes">
								<ul>
								<?php
							
										foreach ($studymodes as $studymode) {
											?>
											
												<li>
													<label class="checkbox" for="<?php echo $studymode->name; ?>">
														<input type="checkbox" class="checkbox"  name="studymode[]" value="<?php echo $studymode->slug; ?>" id="<?php echo $studymode->name; ?>">
														<span class="checkmark"></span>
														<?php echo $studymode->name; ?>
													</label>	
												</li>	
											<?php
										}
										
										
								?>
								</ul>
                            </div>
                        </div> 
			

	<?php
	}

	wp_reset_postdata();
    die();
}

add_action('wp_ajax_study_mode_filter', 'study_mode_filter');
add_action('wp_ajax_nopriv_study_mode_filter', 'study_mode_filter');









function ins_type_filter(){
	
	$post_type = "page";
	$instypes = get_terms_by_post_type('instype', $post_type);
			if(count($instypes) > 0){

			?>
			
				<div class="filter-accord-heading" id="ins_title">Institute Type</div>
                        <div class="filter-accord-content">
                            <input type="text" class="search-input" id="instype" placeholder="Institute type" />
                             <div class="checkbox-block instype-checkboxes">
								<ul>
										<?php foreach ($instypes as $instype) { ?>
												<li>
													<label class="checkbox" for="<?php echo $instype->name; ?>">
														<input type="checkbox" class="checkbox"  name="instype[]" value="<?php echo $instype->slug; ?>" id="<?php echo $instype->name; ?>">
														<span class="checkmark"></span>
														<?php echo $instype->name; ?>
													</label>	
												</li>
											<?php } ?>
								
								
								</ul>
                            </div>
                        </div>
						
			<?php
			
			}

	wp_reset_postdata();
    die();
}

add_action('wp_ajax_ins_type_filter', 'ins_type_filter');
add_action('wp_ajax_nopriv_ins_type_filter', 'ins_type_filter');




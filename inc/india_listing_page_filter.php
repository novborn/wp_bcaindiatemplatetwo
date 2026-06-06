<?php
// for cities listing filter
function cities_filter_bystate_for_india_listing(){
	
		
	$states = isset($_POST['current_state_term']) ? $_POST['current_state_term'] : array();
	$city = isset($_POST['current_city_term']) ? $_POST['current_city_term'] : array();
	
	
	$resultsArr = array();
	foreach ($states as $currentState) {
		
		global $wpdb;
	 	$db_table_name =  $wpdb->prefix. 'states_cities';
		$sql = "SELECT * FROM ". $db_table_name. " WHERE state_slug='" .$currentState. "'";
		$results = $wpdb->get_results($sql);
		$resultsArr[] = $results;
		
	}
	
	
	
	// Initialize an empty array to store state slugs
	$cities = array();
	foreach ($resultsArr as $innerArray) {
		foreach ($innerArray as $obj) {

			$cities[] = $obj->city_slug;
			
		}
	}
	
	   
	   
	  ?> 
	    <div class="filter-accord-heading" id="city_title">City</div>
           <div class="filter-accord-content">
				<input type="text" class="search-input" id="location" placeholder="City Name" />
				<div class="checkbox-block location-checkboxes">
				<ul>
				<?php
				
				
					$locationArr = get_terms_by_post_type('location', 'page');
			
					if(count($locationArr) > 0){
						
						$city_term=array();	
						foreach ($locationArr as $citydbList) {
							$city_term[]=$citydbList->slug;
							
						}
					
					}
				
					$city_by_state = findSimilarFirstWordStates($city_term, $cities);
				
					
					//echo "<pre>"; print_r($inputArray);
					
					
					if(count($city_by_state) > 0){
											
						foreach ($city_by_state as $city_terms) {
						?>						
						<li>
							<label class="checkbox" for="<?php echo $city_terms; ?>">
							<input type="radio" class="checkbox"  <?php echo ($city_terms === $city[0]) ? "checked" : ""; ?> data-ref="location"  name="location[]" value="<?php echo $city_terms; ?>" id="<?php echo $city_terms; ?>">
							<span class="checkmark"></span>
							<?php echo ucwords(str_replace('-', ' ', $city_terms)); ?>
							</label>	
						</li>	
						<?php
						}					
					}
					
					
					
				
					
				?>
				</ul>
               </div>
            </div> 
	    </div>
	   <?php
	   
	   

   wp_reset_postdata();
    die();
}

add_action('wp_ajax_cities_filter_bystate_for_india_listing', 'cities_filter_bystate_for_india_listing');
add_action('wp_ajax_nopriv_cities_filter_bystate_for_india_listing', 'cities_filter_bystate_for_india_listing');






// for state listing filter
function state_for_india_listing_page() {
	
	$states = isset($_POST['state_filter']) ? $_POST['state_filter'] : array();

	  ?> 
	   <div class="filter-accord-heading" id="state_title">State</div>
           <div class="filter-accord-content">
				 <input type="text" class="search-input" id="state_name" placeholder="State Name" />
				 <div class="checkbox-block state-checkboxes">
				<ul>
								<?php
			

										$stateArr = get_terms_by_post_type('state', 'page');

											if(count($stateArr) > 0) {
											    foreach ($stateArr as $state) {
											?>
											        <li>
											            <label class="checkbox" for="<?php echo $state->name; ?>">
											                <input type="radio" class="checkbox" <?php echo ($state->slug === $states[0]) ? "checked" : ""; ?> data-ref="state_name"  name="state_name" value="<?php echo $state->slug; ?>" id="<?php echo $state->name; ?>">
											                <span class="checkmark"></span>
											                <?php echo $state->name; ?>
											            </label>	
											        </li>	
											<?php
											    }
											}

				
					
							?>
				</ul>
               </div>
            </div> 
	    </div>
	   <?php
	   
	wp_reset_postdata();
    die();
}

add_action('wp_ajax_state_for_india_listing_page', 'state_for_india_listing_page');
add_action('wp_ajax_nopriv_state_for_india_listing_page', 'state_for_india_listing_page');



// cities for india listing page
function cities_for_india_listing_page(){
	
	  ?> 
	    <div class="filter-accord-heading" id="city_title">City</div>
           <div class="filter-accord-content">
				<input type="text" class="search-input" id="location" placeholder="City Name" />
				<div class="checkbox-block location-checkboxes">
				<ul>
				<?php
				
					$locationArr = get_terms_by_post_type('location', 'page');
			
					//echo "<pre>"; print_r($locationArr);
					
						if(count($locationArr) > 0){
											
							foreach ($locationArr as $city_terms) {
							?>						
							<li>
								<label class="checkbox" for="<?php echo $city_terms->slug; ?>">
								<input type="radio" class="checkbox"  data-ref="location"  name="location[]" value="<?php echo $city_terms->slug; ?>" id="<?php echo $city_terms->slug; ?>">
								<span class="checkmark"></span>
								<?php echo $city_terms->name; ?>
								</label>	
							</li>	
							<?php
							}	
					
						}
					
				?>
				</ul>
               </div>
            </div> 
	    </div>
	   <?php
	   

   wp_reset_postdata();
    die();
}

add_action('wp_ajax_cities_for_india_listing_page', 'cities_for_india_listing_page');
add_action('wp_ajax_nopriv_cities_for_india_listing_page', 'cities_for_india_listing_page');



// add custom js in footer
function india_listing_page_hook_inFooter() {
   
	if(is_page_template( 'template-custom-search-india.php' ) ){	
	
	
	
		?>
	<script type="text/javascript">

		jQuery(document).ready(function($) {

			
			//========================= display ajax filter on page load start ================================//
		
		
					const stateFilter = $('#fl_state');
					const cityFilter = $('#fl_city');
					const studymodeFilter = $('#fl_study_mode');
					const instypeFilter = $('#fl_ins_type');
							
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'state_for_india_listing_page',
								state_filter: 'india',
							},
							success: function(response) {
									
								stateFilter.html(response);
								
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
					
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'cities_for_india_listing_page',
								cities_filter: 'india',
							},
							success: function(response) {
									
								cityFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'study_mode_filter',
								study_mode_filter: 'india',
							},
							success: function(response) {
									
								studymodeFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
						
						
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'ins_type_filter',
								ins_type_filter: 'india',
							},
							success: function(response) {
									
								instypeFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}
									
						});
						
	//========================= display ajax filter on page load close ================================//	
			
			
			
				// Redirect state listing pages
				const prefix = "<?php echo strtolower(webPrefix()); ?>";
				const filterLeft = $('.filter-wrap-inner .filter-left');
				
				let urlArr = [];
				let currentSlug = '';
				
				$('#ajax-search-form').on('change','.state-checkboxes input[type="radio"]', function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let state_slug = '';

					$('#ajax-search-form .state-checkboxes input[type="radio"]').each(function() {
						if ($(this).is(":checked")) {
							state_slug += "-" + $(this).val();
						}
					});

					if (filterLeft.hasClass('show-filter')) {
						
						currentSlug = prefix + '-colleges' + '-in' + state_slug;
						urlArr.push(currentSlug);
						
						get_state_wise_cities($(this).val());
						
					} else {
						currentSlug = prefix + '-colleges' + '-in' + state_slug;
						window.location.href = "<?php echo home_url(); ?>/" + currentSlug;
					}
					
					
					
				});
				
				
				
				// Redirect cities listing pages
				$('#ajax-search-form').on('change','.location-checkboxes input[type="radio"]', function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let city_slug = '';

					$('#ajax-search-form .location-checkboxes input[type="radio"]').each(function() {
						if ($(this).is(":checked")) {
							city_slug += "-" + $(this).val();
						}
					});

					if (filterLeft.hasClass('show-filter')) {
						
						currentSlug = prefix + '-colleges' + '-in' + city_slug;
						urlArr.push(currentSlug);
						
						//alert("city checkbox " + currentSlug);
						
					} else {
						currentSlug = prefix + '-colleges' + '-in' + city_slug;
						window.location.href = "<?php echo home_url(); ?>/" + currentSlug;
					}

					
				});
				
				
				
				const $instypeCheckbox = $('.instype-checkboxes input[type="checkbox"]');
				const $studymodeCheckbox = $('.studymode-checkboxes input[type="checkbox"]');
				
				$("#ajax-search-form").on("change",$instypeCheckbox.add($studymodeCheckbox),function(event) {
					event.stopPropagation(); // Prevent event bubbling

					let ins_type = '';
					let studymode = '';
				
					$('#ajax-search-form .instype-checkboxes input[type="checkbox"]').each(function() {
						if ($(this).is(":checked")) {
							ins_type += "-" + $(this).val();
						}
					});

					$('#ajax-search-form .studymode-checkboxes input[type="checkbox"]').each(function() {
						if ($(this).is(":checked")) {
							studymode += "-" + $(this).val();
						}
					});

					const instype_count = $('.instype-checkboxes .checkbox:checked').length;
					const studymode_count = $('.studymode-checkboxes .checkbox:checked').length;

					if (studymode_count > 0 || instype_count > 0) {
						
						currentSlug = '/search/' + prefix + ins_type + '-colleges' + studymode
					} else {
						currentSlug = '/search/' + prefix + ins_type + '-colleges' + studymode
					}
					
					
					if (filterLeft.hasClass('show-filter')) {
						//console.log('The elements in show-filter have the class "show-filter"');
						
						urlArr.push( currentSlug );
						
					} else {
						window.location.href = "<?php echo home_url('/'); ?>" + currentSlug;
					}


					
					
				});


			
			
			// Get statewise cities on click checkbox - mobile screen
				function get_state_wise_cities(stateSlug){
					
					if (stateSlug !== '' && stateSlug !== null && stateSlug !== undefined) {
						
						let stateslugArr = stateSlug.split(',');
						
						$.ajax({
							type: 'POST',
							url: $wp_ur, // Use WordPress AJAX URL
							data: {
								action: 'cities_filter_bystate_for_india_listing',
								current_state_term: stateslugArr,
							},
							success: function(response) {
								
								cityFilter.html(response);
									
							},	
							error: function(xhr, status, error) {
								console.error('Error:', error);
							}	
									
						});
						
					}
			
				}
			
			
			
			
			
			//filter for mobile screen
			jQuery("#mob_submit").click(function(e){
					
				e.preventDefault();
									
				var urlArrr = urlArr[urlArr.length - 1];
				
				//alert(urlArrr);
				
				window.location.href = "<?php echo home_url('/'); ?>" + urlArrr;
							
												
			});	



			


//========Move variable initialization inside the document ready function============//
			var currentPage = 1;
			var maxPages = $("#max_num_pages").val();  // Total number of pages
			
			// Submit handler for form submission
			$('.filter-cards').on('submit', '#ajax_current_filter', function(e) {
				e.preventDefault();

				var $wp_ur = '<?php echo home_url('/wp-admin/admin-ajax.php'); ?>';
				
				var loading = '<img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25">';
				
				$('#load-more-button').html(loading);
				var current_filter_data = $(this).serializeArray();
				//console.log(current_filter_data);
				

				if (currentPage < maxPages) {
					currentPage++;
			
					$.ajax({
						type: 'POST',
						url: $wp_ur, // Use WordPress AJAX URL
						data: {
							action: 'load_more_custom_search',
							current_filter_data: current_filter_data,
							page: currentPage
						},
						success: function(response) {
							$('#load-more-button').before(response);
							$('#load-more-button').html('Load more');
							
							if (currentPage == maxPages) {
								$('#load-more-button').remove();
							}
						}
					});
				}
			});

			// Click handler for load more button
			$('.filter-cards').on('click', '#load-more-button', function() {
				$(this).closest('.filter-cards').find('#ajax_current_filter').submit();
			});
			
				
			
		});
		
		
// Script for realtime search filter	
(function($){
	jQuery("#ajax-search-form").on('keyup','#state_name', function(e) {
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".state-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);		
		
		
	(function($){
	  jQuery("#ajax-search-form").on('keyup','#location', function(e) {
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".location-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);		
			
	(function($){
	   jQuery("#ajax-search-form").on('keyup','#studymode', function(e) {  
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".studymode-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);

	(function($){
	jQuery("#ajax-search-form").on('keyup','#instype', function(e) { 
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".instype-checkboxes label").each(function() {
		  var $self = $(this);
		  if(!exp.test($self.text())) {
			$self.parent().hide();
		  } else {
			$self.parent().show();
		  }
		});
	  });
	})(jQuery);		
		
			
	</script>	
		<?php	
	}
	
	
	
	
}
add_action ( 'wp_footer', 'india_listing_page_hook_inFooter', 900);
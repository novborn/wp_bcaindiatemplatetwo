<?php
// add script in head section 

function hook_inHeader() 
{
	$jsonData ='';
	if(!empty( get_post_meta(get_the_ID(), 'overview_faqs', true) )){
		
		$jsonData =  get_post_meta(get_the_ID(), 'overview_faqs', true);	
		
	}elseif(!empty( get_post_meta(get_the_ID(), 'admission_faqs', true) )){
		
		$jsonData =  get_post_meta(get_the_ID(), 'admission_faqs', true);
	
	}elseif(!empty( get_post_meta(get_the_ID(), 'placements_faqs', true) )){
		
		$jsonData =  get_post_meta(get_the_ID(), 'placements_faqs', true);
		
	}elseif(!empty( get_post_meta(get_the_ID(), 'course_faqs', true) )){
		
		$jsonData =  get_post_meta(get_the_ID(), 'course_faqs', true);
		
	}
	
	$faqs_array = json_decode($jsonData, true);
	
	if( is_page( ) ){	
    
		if(!empty($faqs_array)){

			$faqSchema = [];
			foreach ($faqs_array as $faq) {
				$faqSchema[] = [
					'@type' => 'Question',
					'name' => $faq['question'],
					'acceptedAnswer' => [
						'@type' => 'Answer',
						'text' => $faq['answer'],
					],
				];
			}
	
			// Create the JSON-LD script tag with the FAQ schema markup
			$jsonLdScript = [
				'@context' => 'https://schema.org',
				'@type' => 'FAQPage',
				'mainEntity' => $faqSchema,
			];
			
	
			// Convert the schema data to JSON
			$jsonLd = json_encode($jsonLdScript, JSON_PRETTY_PRINT);
	
	
		   
				// Output the JSON-LD script tag within your HTML
				echo '<script type="application/ld+json">';
				//echo json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
				echo $jsonLd;
				echo '</script>';


		}
 	
	}
	
	
	///////////////// City Listing FAQ Schemas /////////////////

	if( get_post_type(get_the_ID())=='city' ){
	
		if(!empty( get_post_meta(get_the_ID(), 'city_page_faqs', true) )){
		
			$jsonData =  get_post_meta(get_the_ID(), 'city_page_faqs', true);	
			
			$faqs_array = json_decode($jsonData, true);
		
				if(!empty($faqs_array)){

					$faqSchema = [];
					foreach ($faqs_array as $faq) {
						$faqSchema[] = [
							'@type' => 'Question',
							'name' => $faq['question'],
							'acceptedAnswer' => [
								'@type' => 'Answer',
								'text' => $faq['answer'],
							],
						];
					}

					// Create the JSON-LD script tag with the FAQ schema markup
					$jsonLdScript = [
						'@context' => 'https://schema.org',
						'@type' => 'FAQPage',
						'mainEntity' => $faqSchema,
					];
					

					// Convert the schema data to JSON
					$jsonLd = json_encode($jsonLdScript, JSON_PRETTY_PRINT);

					// Output the JSON-LD script tag within your HTML
					echo '<script type="application/ld+json">';
					//echo json_encode($jsonLd, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
					echo $jsonLd;
					echo '</script>';
			
			}
			
			
			
		}
	
	}
	
	
	
	

	if (is_front_page() || is_home()) {
		
		?>
		<link rel='stylesheet' id='home-page'  href='<?php echo get_template_directory_uri() . '/css/home-page.css';?>' type='text/css' media='all' /> 
		<?php
		
	}elseif(is_page( ) || is_404() || is_search() ){	
	
		?>
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='college-detail'  href='<?php echo get_template_directory_uri() . '/css/college-detail.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='listing-detail'  href='<?php echo get_template_directory_uri() . '/css/listing-detail.css';?>' type='text/css' media='all' /> 
		<?php
		
	}elseif(is_page_template( )){	
	
		?>
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<?php
		
	}elseif( get_post_type(get_the_ID())=='specialization' ){	
		
		?>
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='college-detail'  href='<?php echo get_template_directory_uri() . '/css/college-detail.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<?php
	

	}elseif( get_post_type(get_the_ID())=='course' ){	
	
		?>
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='college-detail'  href='<?php echo get_template_directory_uri() . '/css/college-detail.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<?php
	
	}elseif( get_post_type(get_the_ID())=='city' || get_post_type(get_the_ID())=='statepage' ){	
		?>
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='listing-detail'  href='<?php echo get_template_directory_uri() . '/css/listing-detail.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='college-detail'  href='<?php echo get_template_directory_uri() . '/css/college-detail.css';?>' type='text/css' media='all' /> 
					
		<?php
	
	}elseif( is_page( ) || is_single( ) || is_singular() ){	
		
		?>
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<?php
		
			
	}

	if( get_post_type(get_the_ID())=='post' ||  is_page_template( 'template-blogs.php' ) ){

		?>

		<link rel='stylesheet' id='college-detail'  href='<?php echo get_template_directory_uri() . '/css/college-detail.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='blogs'  href='<?php echo get_template_directory_uri() . '/css/blogs.css';?>' type='text/css' media='all' /> 

		<?php
	}

	
	if( is_category() || is_tag() ){

		?>
		<link rel='stylesheet' id='listing-pages'  href='<?php echo get_template_directory_uri() . '/css/listing-pages.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='inner-header'  href='<?php echo get_template_directory_uri() . '/css/inner-header.css';?>' type='text/css' media='all' /> 
		<link rel='stylesheet' id='listing-detail'  href='<?php echo get_template_directory_uri() . '/css/listing-detail.css';?>' type='text/css' media='all' />
		<link rel='stylesheet' id='blogs'  href='<?php echo get_template_directory_uri() . '/css/blogs.css';?>' type='text/css' media='all' /> 
		<?php

	}


	?>

	 <!-- global css -->
	<link rel='stylesheet' id='jquery-auto-complete'  href='<?php echo get_template_directory_uri() . '/autosearch/jquery-auto-complete.css';?>' type='text/css' media='all' /> 
	

    <!-- hide error msge from enquiry form -->
	<style>
	.checkbox-block ul li{margin-bottom: 20px;}
	</style>
	<?php
}
add_action ( 'wp_head', 'hook_inHeader' );



// add script in footer
function hook_inFooter() {
	
	if( get_post_type(get_the_ID())=='post' ||  is_page_template( 'template-blogs.php' ) ){

	?>
	<script>
	
	(function($){
	jQuery("#colleges").keyup(function(e) { 
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".colleges label").each(function() {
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
	jQuery("#recent_posts").keyup(function(e) { 
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".recent_posts label").each(function() {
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
	jQuery("#categories").keyup(function(e) { 
		var $this = $(this);
		var exp = new RegExp($this.val(), 'i');
		jQuery(".categories label").each(function() {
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
		
   ?>
   
    <!--- auto-complete search js--->
   <script src="<?php echo get_template_directory_uri() . '/autosearch/jquery-auto-complete.min.js';?>" id="jquery-auto-complete.min"></script>
   

   <script>
   
	/* globals js auto-complete start */
	
	$wp_ur = '<?php echo home_url(); ?>/wp-admin/admin-ajax.php';
	jQuery(function($){
		var searchRequest;
		$('.search-autocomplete').autoComplete({
			minChars: 3,
			source: function(term, suggest){
				try { 
				
					if (searchRequest) { 
                    	searchRequest.abort(); 
                    }
                   
                   var $targetDiv = $(".search-autocomplete");
				
					var offseTargetdiv = $targetDiv.offset();
					var top = offseTargetdiv.top;
					var left = offseTargetdiv.left;
					var outerWidth = parseInt($targetDiv.outerWidth()); 
					var outerHeight = parseInt($targetDiv.outerHeight());  

					var responseparentDiv = $(".autocomplete-suggestions");
					var loading = '<div class="autocomplete-suggestion"><img src="<?php echo get_bloginfo('template_url'); ?>/images/loading.gif" class="loading" alt="loading" width="25" height="25"></div>';
					responseparentDiv.show().css({'top': top + outerHeight,'left': left,'width': outerWidth}).html(loading);	
                   
                   
				
				}catch(e){
					
                    var autocompleteDiv = $(".autocomplete-suggestions");
					autocompleteDiv.hide();
					
				}
				
				//alert(term);
				
				searchRequest = $.post($wp_ur, { search: term, action: 'search_site' }, function(res) {
					suggest(res.data);
					//console.log(res.data)
					
					
				});
				
			}
		});
	});
   
   /* globals js auto-complete end */



	// enquiry form script for all pages
	document.getElementById('enq_submit').value = 'Request Callback';
	
		
	 jQuery(document).ready(function() {
		 
		 $('.highlights-table table').wrap('<div class="table-scollable"></div>');
		 
		  jQuery(document).on('wpcf7mailfailed', function(event) {
			jQuery(".lead-thanks-wrap").css({"visibility": "visible", "opacity": 9});
			jQuery(".lead-form-overlay, .lead-form-inner, .wpcf7-response-output").css({"display": "none"});
			jQuery("#ld_ms_block").html("Thank You for sharing your details with us. We will contact you shortly !!");
            
             setTimeout(function () {
				jQuery(".lead-thanks-wrap").css({"visibility": "hidden", "opacity": 0});
				jQuery(".lead-form-popup").css({"display": "none"});
			  }, 4000);
			
			
		  });


			jQuery(".apply-now-btn").on('click', function() {
				
			  if (jQuery('.lead-thanks-wrap').is(':visible')) {
				jQuery(".lead-thanks-wrap").css({"visibility": "hidden", "opacity": 0});
                jQuery(".lead-form-popup").css({"display": "none"});
			  }
			  
			 });

		});
		
		
		

	function myFunction() {
	  // Declare variables
	  var input, filter, ul, li, a, i, txtValue;
	  input = document.getElementById('myInput');
	  filter = input.value.toUpperCase();
	  ul = document.getElementById("myUL");
	  li = ul.getElementsByTagName('li');

	  // Loop through all list items, and hide those who don't match the search query
	  for (i = 0; i < li.length; i++) {
		a = li[i].getElementsByTagName("a")[0];
		txtValue = a.textContent || a.innerText;
		if (txtValue.toUpperCase().indexOf(filter) > -1) {
		  li[i].style.display = "";
		} else {
		  li[i].style.display = "none";
		}
	  }
	}



   
	url = new URL(window.location.href);
		var campaign_name = url.searchParams.get("utm_campaign");
		var keyword = url.searchParams.get("utm_keyword");
		var source = url.searchParams.get("utm_source");
		var network = url.searchParams.get("utm_network");
		var utm_medium = url.searchParams.get("utm_medium");
		
			document.getElementById("campaign_url").value = window.location.href;
			document.getElementById("campaign_name").value = campaign_name;
			document.getElementById("keyword").value = keyword;
			document.getElementById("sourceId").value = source;
			document.getElementById("network").value = network;
			document.getElementById("utm_medium").value = utm_medium;
	
   </script>
 
 
  <?php
  
  
}
add_action ( 'wp_footer', 'hook_inFooter', 900);
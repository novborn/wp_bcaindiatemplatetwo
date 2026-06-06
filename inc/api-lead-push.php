<?php

// Author CPG
// Enquiry form data push to LMS
function lead_push_through_api(){
	
		$formdataAll = isset($_POST['formdataAll']) ? $_POST['formdataAll'] : array();
		
		//echo "<pre>";
		//print_r($formdataAll);
		//echo "</pre>";
		
		$api_url			= "https://sso-ms.collegedekho.com/api/users/?lms=true";
		
		$home_url 			= home_url();
		$website 			= "bcacollegesearch.com";
		$collegeDekho 		= 1; //Bussiness Unit
		$ug					= 1; // Undergraduate 
		$pref_degree 		= 10457; //B.C.A. (Bachelor of Computer Applications)
		$stream				= 6; // Information Technology
		$object_type		= 'institute'; // Default = "institute", Else Use Institue Name
		$object_id 			= ''; // [39259] use CLD Institue ID
		$city				= ''; // use CLD city ID;
		$state				= ''; // use CLD state ID;
		$pref_city			= ''; // use CLD pref_city ID;
		$pref_state			= ''; // use CLD pref_state ID;
		$pref_spec			= ''; // use CLD Specialization ID
		$source				= 49; // it will be provided by CLD Team
		
		
		$user_name 			= $formdataAll['your-name'];
		$user_mobile 		= $formdataAll['your-mobile'];
		
		$campaign_url 		= $formdataAll['campaign_url'];
		$utm_campaign 		= $formdataAll['campaign_name'];
		$utm_keyword 		= $formdataAll['keyword'];
		$utm_source 		= $formdataAll['sourceId'];
		$utm_network 		= $formdataAll['network'];
		$utm_medium 		= $formdataAll['utm_medium'];
		
		if( !empty($user_mobile) ){
			$user_email = $user_mobile."@".$website;
		}else{
			$user_email = "test@test.com";	
		}
		
		if( !empty($formdataAll['card_url']) ){
			$source_url 	= $formdataAll['card_url'];
		}else{
			$source_url 	= $campaign_url;
		}
		
		
		$payload = json_encode([
			  "name"			=>$user_name,
			  "phone_no"		=>$user_mobile,
			  "email"			=>$user_email,
			  "business_unit"	=>$collegeDekho,
			  "level"			=>$ug,
			  "source"			=>$source,
			  "object_id"		=>$object_id, // Empty
			  "object_type"		=>$object_type,
			  "stream"			=>$stream,
			  "city"			=>$city,  // Empty
			  "state"			=>$state, // Empty
			  "pref_state"		=>$pref_state, // Empty
			  "pref_city"		=>$pref_city, // Empty
			  "pref_spec"		=>$pref_spec, // Empty
			  "pref_degree"		=>$pref_degree,
			  "source_url"		=>$source_url,
			  "utm_source"		=>$utm_source
		]);

		//print_r($payload);
	
		$headers = [
			"Content-type:application/json",
			"Authorization:TOKEN 2961f0aa05951161b5fbd69b936e33230735027c"
		];

		$ch = curl_init();
		curl_setopt_array($ch, [
			CURLOPT_URL => $api_url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => $payload,
			CURLOPT_HTTPHEADER => $headers,
			CURLOPT_HEADER => true 
		]);

		$data = curl_exec($ch);
		$status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if( (substr_count($status_code, '200') ==1) ){
			$response = json_encode(array("messege"=>"success"));
		}else{
			$response = json_encode(array("messege"=>"fail"));
		}

	echo $response;

    die();
}

add_action('wp_ajax_lead_push_through_api', 'lead_push_through_api');
add_action('wp_ajax_nopriv_lead_push_through_api', 'lead_push_through_api');

// Enquiry form data push to LMS through AJAX 
function api_lead_push_js_inFooter() {
		?>
		<script>
		jQuery(document).ready(function() {
		  jQuery(document).on('wpcf7mailfailed', function(event) {
		
				var formId = '#wpcf7-f480-o1 form.wpcf7-form';
				var formObj = {};
				var inputs = $(formId).serializeArray();
				$.each(inputs, function (i, input) {
					formObj[input.name] = input.value;
				});
				
				
				//console.log(formObj);
				
						$.ajax({
						type: 'POST',
						dataType: 'json',
						url: $wp_ur, // Use WordPress AJAX URL
						data: {
							action: 'lead_push_through_api',
							formdataAll: formObj
						},
						
						success: function(response) {
						
							console.log(response['messege']);	
							
						}	
				});
				
				
		  });
		});
		</script>
		<?php
}

add_action ( 'wp_footer', 'api_lead_push_js_inFooter', 900);
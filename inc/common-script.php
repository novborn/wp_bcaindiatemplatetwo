<?php

///Common Settings///
 

function webPrefix(){
	
	$webPrefix = "BCA";
	return $webPrefix;
	
}

function get_country_name(){
	$get_country_name = "India";
	return $get_country_name;

}

function get_state_name(){
	$get_state_name = "";
	return $get_state_name;

}

function get_post_per_page(){
	
	$get_post_per_page = 99;
	return $get_post_per_page;
	
}


function global_logo_base_url() {
        global $logo_base_url;
        $logo_base_url = 'https://ai-websites-content.s3.ap-south-1.amazonaws.com/';
}
add_action( 'after_setup_theme', 'global_logo_base_url' );


function get_dummy_logo(){
	
	$get_dummy_logo = get_bloginfo('template_url')."/images/dummy-logo.jpeg";
	return $get_dummy_logo;
	
}



// app password
add_filter( 'wp_is_application_passwords_available', '__return_true' );
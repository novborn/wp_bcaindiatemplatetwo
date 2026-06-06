 <!-- banner container -->
<?php 

if(!empty(get_post_meta($post->ID, 'hero_section_content', true))){

	echo get_post_meta($post->ID, 'hero_section_content', true);

}

?>
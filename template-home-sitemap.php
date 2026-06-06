<?php 
/** 
Template Name: Sitemap Template 
**/
	
	get_header(); 


        $version_url="http://www.sitemaps.org/schemas/sitemap/0.9";
		$home = home_url();
		$city = home_url()."/cities-sitemap.xml";
		$state = home_url()."/states-sitemap.xml";
		$colleges = home_url()."/colleges-sitemap.xml";
		$courses = home_url()."/colleges-courses-sitemap.xml";
		$admission = home_url()."/admission-sitemap.xml";
		$placements = home_url()."/placements-sitemap.xml";
		$specializations = home_url()."/specializations-sitemap.xml";
		$blog = home_url()."/blog-sitemap.xml";

		$post_url = array(
			"city" => $city,
			"state" => $state,
			"courses" => $courses,
			"colleges" => $colleges,
			"admission" => $admission,
			"specializations" => $specializations,
			"blog" => $blog,
			
		);
	
	//echo "<pre>";
	//print_r($post_url);
	//echo "</pre>";
	//exit;
	
	
	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'sitemap.xml';

		$root = $dom->createElement('sitemapindex');

		$root->setAttribute('xmlns', $version_url);

		foreach($post_url as $key=>$value ){
					
				$admission_node = $dom->createElement('sitemap');

						$child_node_genre = $dom->createElement('loc', $value);

						$admission_node->appendChild($child_node_genre);

					$root->appendChild($admission_node);
				
						
		}				
						
		
		$dom->appendChild($root);
		

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
?>

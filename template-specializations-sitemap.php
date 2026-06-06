<?php 
/** 
Template Name: Specialization Sitemap Template 
**/
	ini_set('memory_limit', '-1');
	
	get_header(); 

	$version_url="http://www.sitemaps.org/schemas/sitemap/0.9";
	
	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'specializations-sitemap.xml';

		$root = $dom->createElement('urlset');

		$root->setAttribute('xmlns', $version_url);


			// specializations listing pages start
				$post_url = home_url()."/specializations";
				$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				$specializations_node = $dom->createElement('url');

						$child_post_url = $dom->createElement('loc', $post_url);

						$specializations_node->appendChild($child_post_url);

						$child_lastmod = $dom->createElement('lastmod', $lastmod);

						$specializations_node->appendChild($child_lastmod);

						$child_weekly = $dom->createElement('changefreq', 'Weekly');

						$specializations_node->appendChild($child_weekly);

						$child_priority = $dom->createElement('priority', 0.8);

						$specializations_node->appendChild($child_priority);
			
					$root->appendChild($specializations_node);
			// specializations  listing pages end
	


		$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
						
				$args = array(
						'post_type' => 'specialization',
						'post_status' => 'publish',
						'posts_per_page' => 20000, 
						'orderby' => 'ID',
						'order' => 'ASC',
						'paged' => $paged,
				);


			$specialization_pages = new WP_Query($args);

				while ($specialization_pages->have_posts()): 
					$specialization_pages->the_post();
					
					$post_url = get_permalink();
					$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				
						$specialization_node = $dom->createElement('url');

						$child_node_title = $dom->createElement('loc', $post_url);

						$specialization_node->appendChild($child_node_title);

						$child_node_year = $dom->createElement('lastmod', $lastmod);

						$specialization_node->appendChild($child_node_year);

						$child_node_genre = $dom->createElement('changefreq', 'Weekly');

						$specialization_node->appendChild($child_node_genre);

						$child_node_ratings = $dom->createElement('priority', 0.8);

						$specialization_node->appendChild($child_node_ratings);
			
					$root->appendChild($specialization_node);
					
				endwhile;
		
		$dom->appendChild($root);

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
?>

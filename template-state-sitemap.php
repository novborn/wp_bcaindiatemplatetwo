<?php /** Template Name: State Sitemap Template **/
	
	get_header(); 
	

	$version_url="http://www.sitemaps.org/schemas/sitemap/0.9";

	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'states-sitemap.xml';

		$root = $dom->createElement('urlset');

		$root->setAttribute('xmlns', $version_url);



			// states listing pages start
				$post_url = home_url("/states");
				$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				$states_list_node = $dom->createElement('url');

						$child_list_node_title = $dom->createElement('loc', $post_url);

						$states_list_node->appendChild($child_list_node_title);

						$child_list_node_year = $dom->createElement('lastmod', $lastmod);

						$states_list_node->appendChild($child_list_node_year);

						$child_list_node_genre = $dom->createElement('changefreq', 'Weekly');

						$states_list_node->appendChild($child_list_node_genre);

						$child_list_node_ratings = $dom->createElement('priority', 0.8);

						$states_list_node->appendChild($child_list_node_ratings);
			
					$root->appendChild($states_list_node);
			// states listing pages end




		$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
				
				$args = array(
						'post_type' => 'statepage',
						'post_status' => 'publish',
						'posts_per_page' => 10000, 
						'orderby' => 'ID',
						'order' => 'ASC',
						'paged' => $paged,
				);

			
			$states_pages = new WP_Query($args);

				while ($states_pages->have_posts()): 
					$states_pages->the_post();
					
					$post_url = get_permalink();
					$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				
					$states_node = $dom->createElement('url');

						$child_node_title = $dom->createElement('loc', $post_url);

						$states_node->appendChild($child_node_title);

						$child_node_year = $dom->createElement('lastmod', $lastmod);

						$states_node->appendChild($child_node_year);

						$child_node_genre = $dom->createElement('changefreq', 'Weekly');

						$states_node->appendChild($child_node_genre);

						$child_node_ratings = $dom->createElement('priority', 0.8);

						$states_node->appendChild($child_node_ratings);
			
					$root->appendChild($states_node);
					
				endwhile;
		
		$dom->appendChild($root);

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
?>

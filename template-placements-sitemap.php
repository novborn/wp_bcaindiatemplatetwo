<?php 
/** 
Template Name: Placements Sitemap Template 
**/
	
	get_header(); 
	
	$version_url="http://www.sitemaps.org/schemas/sitemap/0.9";
	
	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'placements-sitemap.xml';

		$root = $dom->createElement('urlset');

		$root->setAttribute('xmlns', $version_url);

		// placements listing pages start
				$post_url = home_url()."/placements";
				$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				$placements_node = $dom->createElement('url');

						$child_post_url = $dom->createElement('loc', $post_url);

						$placements_node->appendChild($child_post_url);

						$child_lastmod = $dom->createElement('lastmod', $lastmod);

						$placements_node->appendChild($child_lastmod);

						$child_weekly = $dom->createElement('changefreq', 'Weekly');

						$placements_node->appendChild($child_weekly);

						$child_priority = $dom->createElement('priority', 0.8);

						$placements_node->appendChild($child_priority);
			
					$root->appendChild($placements_node);
			// placements  listing pages end
	

		$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
						$args = array(
								'post_type' => 'page', // Change this to your custom post type if needed
								'post_status' => 'publish',
								'posts_per_page' => 10000, 
								'orderby' => 'ID',
								'order' => 'ASC',
								'paged' => $paged,
								'tax_query' => array(
									array(
										'taxonomy' => 'filter', // Replace with your custom taxonomy name
										'field'    => 'slug', // You can use 'term_id', 'slug', or 'name' here
										'terms'    => 'placements', // Replace with the term slug you want to filter by
									),
								),
							);
			
			$placements_pages = new WP_Query($args);

				while ($placements_pages->have_posts()): 
					$placements_pages->the_post();
					
					$post_url = get_permalink();
					$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				
						$placements_node = $dom->createElement('url');

						$child_node_title = $dom->createElement('loc', $post_url);

						$placements_node->appendChild($child_node_title);

						$child_node_year = $dom->createElement('lastmod', $lastmod);

						$placements_node->appendChild($child_node_year);

						$child_node_genre = $dom->createElement('changefreq', 'Weekly');

						$placements_node->appendChild($child_node_genre);

						$child_node_ratings = $dom->createElement('priority', 0.8);

						$placements_node->appendChild($child_node_ratings);
			
					$root->appendChild($placements_node);
					
				endwhile;
		
		$dom->appendChild($root);

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
?>

<?php 
/** 
Template Name: Courses Sitemap Template 
**/
	ini_set('memory_limit', '512M'); 
	
	get_header(); 

	$version_url="http://www.sitemaps.org/schemas/sitemap/0.9";
	
	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'colleges-courses-sitemap.xml';

		$root = $dom->createElement('urlset');

		$root->setAttribute('xmlns', $version_url);


			// Courses listing pages start
				$post_url = home_url()."/courses";
				$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				$courses_node = $dom->createElement('url');

						$child_post_url = $dom->createElement('loc', $post_url);

						$courses_node->appendChild($child_post_url);

						$child_lastmod = $dom->createElement('lastmod', $lastmod);

						$courses_node->appendChild($child_lastmod);

						$child_weekly = $dom->createElement('changefreq', 'Weekly');

						$courses_node->appendChild($child_weekly);

						$child_priority = $dom->createElement('priority', 0.8);

						$courses_node->appendChild($child_priority);
			
					$root->appendChild($courses_node);
			// specializations  listing pages end
	


		$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
						
				$args = array(
						'post_type' => 'course',
						'post_status' => 'publish',
						'posts_per_page' => 10000, 
						'orderby' => 'ID',
						'order' => 'ASC',
						'paged' => $paged,
				);


			$course_pages = new WP_Query($args);

				while ($course_pages->have_posts()): 
					$course_pages->the_post();
					
					$post_url = get_permalink();
					$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				
						$course_node = $dom->createElement('url');

						$child_node_title = $dom->createElement('loc', $post_url);

						$course_node->appendChild($child_node_title);

						$child_node_year = $dom->createElement('lastmod', $lastmod);

						$course_node->appendChild($child_node_year);

						$child_node_genre = $dom->createElement('changefreq', 'Weekly');

						$course_node->appendChild($child_node_genre);

						$child_node_ratings = $dom->createElement('priority', 0.8);

						$course_node->appendChild($child_node_ratings);
			
					$root->appendChild($course_node);
					
				endwhile;
		
		$dom->appendChild($root);

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
?>

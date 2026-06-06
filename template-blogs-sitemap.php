<?php
/**
Template Name: Blog Sitemap Template
**/
?>

<?php 
	
	ini_set('memory_limit', '512M'); 
	
	get_header(); 

	$version_url="http://www.sitemaps.org/schemas/sitemap/0.9";
	
	$dom = new DOMDocument();

		$dom->encoding = 'utf-8';

		$dom->xmlVersion = '1.0';

		$dom->formatOutput = true;

		$xml_file_name = 'blog-sitemap.xml';

		$root = $dom->createElement('urlset');

		$root->setAttribute('xmlns', $version_url);


			// Courses listing pages start
				$post_url = home_url()."/blog";
				$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				$blog_node = $dom->createElement('url');

						$child_post_url = $dom->createElement('loc', $post_url);

						$blog_node->appendChild($child_post_url);

						$child_lastmod = $dom->createElement('lastmod', $lastmod);

						$blog_node->appendChild($child_lastmod);

						$child_weekly = $dom->createElement('changefreq', 'Weekly');

						$blog_node->appendChild($child_weekly);

						$child_priority = $dom->createElement('priority', 0.8);

						$blog_node->appendChild($child_priority);
			
					$root->appendChild($blog_node);
			// specializations  listing pages end
	


		$paged =(get_query_var('paged')) ? get_query_var('paged') : 1; // Current page number
						
				$args = array(
						'post_type' => 'post',
						'post_status' => 'publish',
						'posts_per_page' => 20000, 
						'orderby' => 'ID',
						'order' => 'ASC',
						'paged' => $paged,
				);


			$post_pages = new WP_Query($args);

				while ($post_pages->have_posts()): 
					$post_pages->the_post();
					
					$post_url = get_permalink();
					$lastmod = get_the_modified_time('Y-m-d\TH:i:sP');
				
						$blogs_node = $dom->createElement('url');

						$child_node_title = $dom->createElement('loc', $post_url);

						$blogs_node->appendChild($child_node_title);

						$child_node_year = $dom->createElement('lastmod', $lastmod);

						$blogs_node->appendChild($child_node_year);

						$child_node_genre = $dom->createElement('changefreq', 'Weekly');

						$blogs_node->appendChild($child_node_genre);

						$child_node_ratings = $dom->createElement('priority', 0.8);

						$blogs_node->appendChild($child_node_ratings);
			
					$root->appendChild($blogs_node);
					
				endwhile;
		
		$dom->appendChild($root);

	$dom->save($xml_file_name);

	echo "$xml_file_name has been successfully created";
	
	
	
	get_footer();
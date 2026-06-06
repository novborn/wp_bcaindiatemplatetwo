	
				<ul>
					<?php 
						include( 'content_detail_pages.php' ); 
						
						if( !empty($page_slug) ){
							
							$overviewSlug = $page_slug;
							$coursesSlug = $page_slug."-courses";
							$admissionSlug = $page_slug."-admission";
							$placementsSlug = $page_slug."-placements";
							
							if (the_slug_exists($overviewSlug,'page')){
								?>
								<li class="tab-item <?php echo $overview_active; ?>"><a title="<?php echo $overview_url_title; ?>" href="<?php echo $overviewSlug; ?>">Overview</a></li>
								<?php
							}
							if (the_slug_exists($coursesSlug,'course')){
								?>
								<li class="tab-item <?php echo $courses_active; ?>"><a title="<?php echo $courses_url_title; ?>" href="<?php echo $coursesSlug; ?>">Courses</a></li>
								<?php
							}
							if (the_slug_exists($admissionSlug,'page')){
								?>
								<li class="tab-item <?php echo $admission_active; ?>"><a title="<?php echo $admission_url_title; ?>" href="<?php echo $admissionSlug; ?>">Admission</a></li>
								<?php
							}
							if (the_slug_exists($placementsSlug,'page')){
								?>
								<li class="tab-item <?php echo $placements_active; ?>"><a title="<?php echo $placements_url_title; ?>" href="<?php echo $placementsSlug; ?>">Placement</a></li>
								<?php
							}
							
						}
						
					?>
			
				</ul>
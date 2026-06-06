<?php
/**
 * The template for displaying the header
 *
 * Displays all of the head element and everything up until the "site-content" div.
 *
 * @package WordPress
 * @subpackage BCA_India_Template_Two
 * @since BCA India Template Two 1.0
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-QJMQP6RWSK"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'G-QJMQP6RWSK'); </script>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#211f56" />
	
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php echo esc_url( get_bloginfo( 'pingback_url' ) ); ?>">
	<?php endif; ?>
    
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
    
	<?php wp_head(); ?>
	
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <!-- header section -->    
    <header class="header-template">
        <div class="menu-overlay" id="overlay-nav"></div>
        <section class="header-inner">
            <div class="header-logo">
              <?php 
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					$image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
					if(!empty($image)){
					  ?>
						<a href="<?php echo home_url(); ?>">
							<img src="<?php echo $image[0]; ?>" class="scroll-hidee" alt="BCA Colleges <?php echo get_country_name(); ?>" width="165" height="50">
							<!--<img src="<?php //echo bloginfo('template_url'); ?>/images/logo-white.png" class="scroll-show" alt="BCA Colleges <?php echo get_country_name(); ?>" width="165" height="50">-->
						</a>
					  <?php
					}
				?>
            </div>
           <?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav class="nav clearfix" aria-label="<?php esc_attr_e( 'Primary Menu', 'bcaindiatemplatetwo' ); ?>">
				<div class="mobile-menu-logo">
					<?php 
					$custom_logo_id = get_theme_mod( 'custom_logo' );
					$image = wp_get_attachment_image_src( $custom_logo_id , 'full' );
					if(!empty($image)){
					  ?><img src="<?php echo $image[0]; ?>" alt="BCA Colleges <?php echo get_country_name(); ?>" width="165" height="50"> <?php
					}
				?>
                </div>
				<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class' => 'primary-menu wsmenu-list',
							'container'      => '',
							'walker' => new Custom_Walker_Nav_Menu(),
						)
					);
				?>
			</nav><!-- .main-navigation -->
			<?php endif; ?>
            <div class="search-icon">
				<a href="javascript:;"><img src="<?php echo get_bloginfo('template_url'); ?>/images/search-white.svg" alt="search" width="13" height="13"></a>
            </div>
            <div class="burger-menu">
                <div class="menu-btn">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </section>
    </header>
    <!-- banner container` -->
	

<div id="search_section">
	<!-- search component -->
    <section class="search-block-outer">
        <div class="close-search" id="close_search"></div>
        <div class="search-block-inner">
            <div class="search-head" id="search_head"></div>
            <div class="search-field-inner">                
                <form role="search" method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<input type="text" value="<?php echo get_search_query(); ?>" name="s" id="s" class="input-field-style search-autocomplete" placeholder="Search By: College, Stream, Degree or Specialization"/>
					<button type="submit" class="search-btn"><img alt="search" src="<?php echo get_bloginfo('template_url'); ?>/images/search-black.svg" width="25" height="25"></button>
                </form>
				<div class="search-back"></div>
                <div class="bottom-options-block">
                    <div class="trending-block">
                        <div class="block-head" id="block_head"></div>
                        <div class="treding-list" id="treding_list"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end search component -->
</div>
	
	

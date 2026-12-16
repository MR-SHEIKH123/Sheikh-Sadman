<?php
/**
 * The header for our theme — opens the document, prints wp_head(),
 * the custom cursor, loader and the site navigation.
 *
 * @package Sheikh_Sadman
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<noscript><style>#loader{display:none}#cursor-ring,#cursor-dot,#scroll-progress,#scroll-progress-track{display:none}.reveal{opacity:1;transform:none}.process-grid::before,.timeline::before,.tl-item::before{transform:none}body{cursor:auto}</style></noscript>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'sheikh-sadman' ); ?></a>

<div id="cursor-ring" aria-hidden="true"></div>
<div id="cursor-dot" aria-hidden="true"></div>
<div id="scroll-progress-track" aria-hidden="true"></div>
<div id="scroll-progress" aria-hidden="true"></div>

<div id="loader">
	<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ss-loading.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — <?php esc_attr_e( 'Loading', 'sheikh-sadman' ); ?>" class="loader-svg" width="400" height="500">
</div>

<nav class="navbar" id="navbar">
	<div class="wrap nav-inner">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — home">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ss-logo-horizontal.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="logo-img" width="200" height="40">
			</a>
		<?php endif; ?>


		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav-links',
					'fallback_cb'    => 'sheikh_sadman_default_menu',
				)
			);
		} else {
			sheikh_sadman_default_menu();
		}
		?>

		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary nav-cta-desk">Hire Me &rarr;</a>
		<button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e( 'Menu', 'sheikh-sadman' ); ?>"><span></span><span></span><span></span></button>
	</div>
</nav>

<div class="mobile-menu" id="mobileMenu">
	<?php
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'mobile-menu-list',
				'items_wrap'     => '%3$s',
				'fallback_cb'    => false,
			)
		);
	} else {
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'sheikh-sadman' ) . '</a>';
		echo '<a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About', 'sheikh-sadman' ) . '</a>';
		echo '<a href="' . esc_url( home_url( '/projects/' ) ) . '">' . esc_html__( 'Projects', 'sheikh-sadman' ) . '</a>';
		echo '<a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact', 'sheikh-sadman' ) . '</a>';
	}
	?>
	<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Hire Me &rarr;</a>
</div>

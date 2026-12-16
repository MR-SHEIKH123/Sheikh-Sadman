<?php
/**
 * The footer for our theme — closes the content wrappers and prints wp_footer().
 *
 * @package Sheikh_Sadman
 */
?>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-top">
			<div class="footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> — home">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/ss-logo-stacked.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="logo-img" width="150" height="136">
				</a>

				<p><?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : 'WordPress Developer & Frontend Developer based in Dhaka, Bangladesh. Designing and building fast, beautiful websites for clients worldwide.' ); ?></p>
				<span class="footer-status"><span class="pulse-dot"></span> <?php esc_html_e( 'Available for new projects', 'sheikh-sadman' ); ?></span>
			</div>
			<div class="footer-cols">
				<div class="footer-col">
					<h5><?php esc_html_e( 'Navigate', 'sheikh-sadman' ); ?></h5>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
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
				</div>
				<div class="footer-col">
					<h5><?php esc_html_e( 'Connect', 'sheikh-sadman' ); ?></h5>
					<a href="https://www.fiverr.com/sheikhsadman451/" target="_blank" rel="noopener noreferrer">Fiverr</a>
					<span aria-disabled="true">Upwork</span>
					<a href="https://www.linkedin.com/in/sheikh-sadman-817965354/" target="_blank" rel="noopener noreferrer">LinkedIn</a>
					<a href="https://github.com/MRLORD451" target="_blank" rel="noopener noreferrer">GitHub</a>

				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'sheikh-sadman' ); ?>
				<span class="footer-legal">
					<span class="sep">&middot;</span>
					<?php
					$sheikh_privacy_url = ( function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() )
						? get_privacy_policy_url()
						: home_url( '/privacy-policy/' );
					?>
					<a href="<?php echo esc_url( $sheikh_privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'sheikh-sadman' ); ?></a>
				</span>
			</p>
			<div class="footer-socials">
				<?php get_template_part( 'template-parts/social', 'icons' ); ?>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

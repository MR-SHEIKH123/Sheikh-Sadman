<?php
/**
 * Template Name: Projects Page
 *
 * Full projects grid with category filters.
 * Assign to a page named "Projects" via Page Attributes → Template.
 *
 * @package Sheikh_Sadman
 */

get_header();
?>

<main id="main-content">
<section class="page-banner">
	<div class="dot-grid"></div>
	<div class="hero-glow"></div>
	<div class="wrap">
		<div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="sep">/</span><span class="cur">Projects</span></div>
		<h1 class="banner-title"><?php the_title(); ?></h1>
		<p class="banner-sub">[ Websites &middot; Stores &middot; Hotel Booking &middot; Landing Pages I've built ]</p>
		<div class="banner-divider"></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			if ( trim( get_the_content() ) ) {
				echo '<div class="entry-content reveal" style="margin-bottom:40px;">';
				the_content();
				echo '</div>';
			}
		endwhile;
		?>

		<?php
		if ( ! function_exists( 'sheikh_sadman_render_project_filters' ) || ! sheikh_sadman_render_project_filters() ) :
			?>
			<div class="filter-bar reveal">
				<button class="filter-btn active" data-filter="all">All</button>
				<button class="filter-btn" data-filter="wordpress">WordPress</button>
				<button class="filter-btn" data-filter="ecommerce">E-Commerce</button>
				<button class="filter-btn" data-filter="html-css">HTML/CSS</button>
				<button class="filter-btn" data-filter="landing-page">Landing Page</button>
				<button class="filter-btn" data-filter="hotel">Hotel Booking</button>
			</div>
			<?php
		endif;
		?>
		<div class="proj-grid three" id="allProjGrid">
			<?php
			$all_projects = new WP_Query(
				array(
					'post_type'      => 'project',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order date',
					'order'          => 'ASC',
				)
			);

			if ( $all_projects->have_posts() ) :
				while ( $all_projects->have_posts() ) :
					$all_projects->the_post();
					sheikh_sadman_render_project_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="proj-card reveal" data-category="wordpress">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">projectone.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">WordPress</span><span class="proj-emoji">&#127760;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Project Title One</h3><div class="proj-stack">WordPress &middot; Elementor Pro &middot; WooCommerce</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="ecommerce">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">shoptwo.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">E-Commerce</span><span class="proj-emoji">&#128722;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Project Title Two</h3><div class="proj-stack">WooCommerce &middot; Custom Theme &middot; PHP</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="html-css landing-page">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">travelco.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">HTML/CSS</span><span class="proj-emoji">&#9992;&#65039;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>TravelCo Website</h3><div class="proj-stack">HTML &middot; CSS &middot; JavaScript &middot; PHP</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="wordpress">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">projectfour.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">WordPress</span><span class="proj-emoji">&#128188;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Project Title Four</h3><div class="proj-stack">WordPress &middot; Elementor &middot; ACF Pro</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="ecommerce">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">storefive.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">E-Commerce</span><span class="proj-emoji">&#127978;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Project Title Five</h3><div class="proj-stack">WooCommerce &middot; Elementor Pro</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<div class="proj-card reveal" data-category="html-css">
					<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar">projectsix.com</div></div>
					<div class="proj-img-area"><span class="proj-cat">HTML/CSS</span><span class="proj-emoji">&#128187;</span><div class="proj-overlay"><a href="#" class="overlay-btn">View Project &rarr;</a></div></div>
					<div class="proj-body"><h3>Project Title Six</h3><div class="proj-stack">HTML &middot; CSS &middot; JavaScript</div><div class="proj-links"><a href="#">&#8599; Live Site</a><a href="#">&#8997; Case Study</a></div></div>
				</div>
				<?php
			endif;
			?>
		</div>
	</div>
</section>
</main>

<?php
get_footer();

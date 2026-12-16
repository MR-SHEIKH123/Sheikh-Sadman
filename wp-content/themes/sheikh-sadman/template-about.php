<?php
/**
 * Template Name: About Page
 *
 * A ready-made About layout (bio + timeline). Assign it to a page named
 * "About" from the Page Attributes → Template dropdown in WP admin.
 *
 * @package Sheikh_Sadman
 */

get_header();

$photo = function_exists( 'sheikh_sadman_profile_photo_url' ) ? sheikh_sadman_profile_photo_url() : get_template_directory_uri() . '/assets/img/sheikh-sadman.jpg';
?>

<main id="main-content">
<section class="page-banner">
	<div class="dot-grid"></div>
	<div class="hero-glow"></div>
	<div class="wrap">
		<div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span class="sep">/</span><span class="cur">About Me</span></div>
		<h1 class="banner-title"><?php the_title(); ?></h1>
		<p class="banner-sub">[ WordPress Developer &middot; Web Designer &middot; Frontend Developer &middot; Freelancer ]</p>
		<div class="banner-divider"></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="bio-grid">
			<div class="bio-photo reveal">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="js-profile-photo">
					<div class="ph-empty" style="display:none;"><div class="em">&#128104;&#8205;&#128187;</div><div class="lb">Add your photo here</div></div>
				<?php endif; ?>
			</div>
			<div class="bio-content reveal">
				<?php
				while ( have_posts() ) :
					the_post();
					if ( get_the_content() ) {
						echo '<div class="entry-content">';
						the_content();
						echo '</div>';
					} else {
						?>
						<h2>Sheikh Sadman</h2>
						<p>I'm a WordPress Developer, Web Designer, and Frontend Developer based in Dhaka, Bangladesh. I design and build fast, beautiful, pixel-perfect websites using WordPress, Elementor, HTML, CSS &amp; JavaScript — tailored to each client's brand, goals, and audience.</p>
						<p>With 2+ years of experience and 30+ completed projects at a 100% satisfaction rate, I work with clients worldwide through Fiverr and Upwork. I'm currently expanding into full stack development — learning Node.js, PHP backend, MySQL, and React — to deliver even more complete solutions.</p>
						<div class="info-table">
							<div class="info-row"><div class="k">Location</div><div class="v">Dhaka, Bangladesh</div></div>
							<div class="info-row"><div class="k">Availability</div><div class="v"><span class="grn">&#9679;</span> Open to hire &middot; Worldwide</div></div>
							<div class="info-row"><div class="k">Platforms</div><div class="v">Fiverr (&#9733; 5.0) &amp; Upwork</div></div>
							<div class="info-row"><div class="k">Languages</div><div class="v">Bengali (native), English (fluent)</div></div>
							<div class="info-row"><div class="k">Specialty</div><div class="v">WordPress &middot; Elementor &middot; WooCommerce</div></div>
							<div class="info-row"><div class="k">Currently Learning</div><div class="v">Full Stack (Node.js, PHP, MySQL, React)</div></div>
						</div>
						<div class="bio-btns">
							<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Hire Me &rarr;</a>
							<a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>" class="btn btn-ghost">View Projects</a>
						</div>
						<?php
					}
				endwhile;
				?>
			</div>
		</div>
	</div>
</section>

<section class="section alt">
	<div class="wrap">
		<div class="center">
			<span class="eyebrow reveal">My Journey</span>
			<h2 class="sec-title reveal">Experience &amp; Education</h2>
			<p class="sec-sub reveal">A snapshot of my professional path and the learning that shaped it.</p>
		</div>
		<div class="timeline reveal">
			<div class="tl-item reveal"><div class="tl-date">2025 — Present</div><h4>Freelance WordPress &amp; Web Developer</h4><div class="org">Fiverr &middot; Upwork &middot; Direct Clients</div><p>Designing and building custom WordPress websites, WooCommerce stores, and landing pages for clients worldwide. Maintaining a 5&#9733; average rating and 100% client satisfaction across 30+ delivered projects.</p></div>
			<div class="tl-item reveal"><div class="tl-date">June 2025</div><h4>WordPress Development — Short Course (6 months)</h4><div class="org">Dhaka IT Institute</div><p>Completed an intensive 6-month program covering WordPress, Elementor Pro, WooCommerce, theme customization, and site optimization — building a strong foundation for professional client work.</p></div>
			<div class="tl-item reveal"><div class="tl-date">2025 — Present</div><h4>Full Stack Web Development (Ongoing)</h4><div class="org">Self-directed learning</div><p>Currently expanding my skill set into full stack development — Node.js, PHP backend, MySQL, and React — to build dynamic, database-driven web applications end to end.</p></div>
			<div class="tl-item edu reveal"><div class="tl-date">Education</div><h4>Secondary &amp; Higher Secondary Certificate (SSC &amp; HSC)</h4><div class="org">Gov. Rupnager Model School &amp; College &middot; Dhaka, Bangladesh</div></div>
		</div>
	</div>
</section>
</main>

<?php
get_footer();

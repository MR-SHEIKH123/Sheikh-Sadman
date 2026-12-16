<?php
/**
 * The template for displaying all single pages.
 *
 * This is the plugin-friendly shell: any WordPress page, or output from a
 * plugin (WooCommerce, hotel booking, contact forms, page builders, etc.)
 * renders here inside the themed layout.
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
		<div class="breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'sheikh-sadman' ); ?></a>
			<span class="sep">/</span><span class="cur"><?php the_title(); ?></span>
		</div>
		<h1 class="banner-title"><?php the_title(); ?></h1>
		<div class="banner-divider"></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="reveal" style="margin-bottom:32px;border-radius:16px;overflow:hidden;">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content reveal">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'sheikh-sadman' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</article>
			<?php

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}

		endwhile;
		?>
	</div>
</section>
</main>

<?php
get_footer();

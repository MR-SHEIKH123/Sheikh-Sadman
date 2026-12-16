<?php
/**
 * The main template file — required fallback for blog, archives and search.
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
		<h1 class="banner-title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} elseif ( is_search() ) {
				printf( esc_html__( 'Search results for: %s', 'sheikh-sadman' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
			} else {
				esc_html_e( 'Latest Posts', 'sheikh-sadman' );
			}
			?>
		</h1>
		<div class="banner-divider"></div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="proj-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'proj-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="proj-img-area" style="display:block;">
								<?php the_post_thumbnail( 'medium_large', array( 'style' => 'width:100%;height:100%;object-fit:cover;' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="proj-body">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="proj-stack"><?php echo esc_html( get_the_date() ); ?></div>
							<div class="entry-content"><?php the_excerpt(); ?></div>
							<div class="proj-links"><a href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'sheikh-sadman' ); ?> &rarr;</a></div>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<div class="center" style="margin-top:44px;">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => esc_html__( '&larr; Prev', 'sheikh-sadman' ),
						'next_text' => esc_html__( 'Next &rarr;', 'sheikh-sadman' ),
					)
				);
				?>
			</div>
		<?php else : ?>
			<p class="entry-content"><?php esc_html_e( 'Nothing found.', 'sheikh-sadman' ); ?></p>
		<?php endif; ?>
	</div>
</section>
</main>

<?php
get_footer();

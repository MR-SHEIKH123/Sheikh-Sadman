<?php
/**
 * Portfolio content types, metadata, setup, and render helpers.
 *
 * @package Sheikh_Sadman
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * Register the "Projects" post type.
 */
function sheikh_sadman_register_projects() {

	$labels = array(
		'name'               => __( 'Projects', 'sheikh-sadman' ),
		'singular_name'      => __( 'Project', 'sheikh-sadman' ),
		'menu_name'          => __( 'Projects', 'sheikh-sadman' ),
		'add_new'            => __( 'Add New', 'sheikh-sadman' ),
		'add_new_item'       => __( 'Add New Project', 'sheikh-sadman' ),
		'edit_item'          => __( 'Edit Project', 'sheikh-sadman' ),
		'new_item'           => __( 'New Project', 'sheikh-sadman' ),
		'view_item'          => __( 'View Project', 'sheikh-sadman' ),
		'search_items'       => __( 'Search Projects', 'sheikh-sadman' ),
		'not_found'          => __( 'No projects found', 'sheikh-sadman' ),
		'not_found_in_trash' => __( 'No projects found in Trash', 'sheikh-sadman' ),
		'all_items'          => __( 'All Projects', 'sheikh-sadman' ),
	);

	register_post_type(
		'project',
		array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-portfolio',
			'menu_position' => 20,
			'rewrite'      => array( 'slug' => 'project' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);
}
add_action( 'init', 'sheikh_sadman_register_projects' );

/**
 * Register the "Project Category" taxonomy.
 */
function sheikh_sadman_register_project_taxonomy() {

	$labels = array(
		'name'          => __( 'Project Categories', 'sheikh-sadman' ),
		'singular_name' => __( 'Project Category', 'sheikh-sadman' ),
		'search_items'  => __( 'Search Categories', 'sheikh-sadman' ),
		'all_items'     => __( 'All Categories', 'sheikh-sadman' ),
		'edit_item'     => __( 'Edit Category', 'sheikh-sadman' ),
		'update_item'   => __( 'Update Category', 'sheikh-sadman' ),
		'add_new_item'  => __( 'Add New Category', 'sheikh-sadman' ),
		'new_item_name' => __( 'New Category Name', 'sheikh-sadman' ),
		'menu_name'     => __( 'Categories', 'sheikh-sadman' ),
	);

	register_taxonomy(
		'project_category',
		'project',
		array(
			'labels'            => $labels,
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'project-category' ),
		)
	);
}
add_action( 'init', 'sheikh_sadman_register_project_taxonomy' );


/**
 * Register the "Testimonials" post type.
 */
function sheikh_sadman_register_testimonials() {

	$labels = array(
		'name'               => __( 'Testimonials', 'sheikh-sadman' ),
		'singular_name'      => __( 'Testimonial', 'sheikh-sadman' ),
		'menu_name'          => __( 'Testimonials', 'sheikh-sadman' ),
		'add_new_item'       => __( 'Add New Testimonial', 'sheikh-sadman' ),
		'edit_item'          => __( 'Edit Testimonial', 'sheikh-sadman' ),
		'new_item'           => __( 'New Testimonial', 'sheikh-sadman' ),
		'view_item'          => __( 'View Testimonial', 'sheikh-sadman' ),
		'search_items'       => __( 'Search Testimonials', 'sheikh-sadman' ),
		'not_found'          => __( 'No testimonials found', 'sheikh-sadman' ),
		'not_found_in_trash' => __( 'No testimonials found in Trash', 'sheikh-sadman' ),
		'all_items'          => __( 'All Testimonials', 'sheikh-sadman' ),
	);

	register_post_type(
		'testimonial',
		array(
			'labels'        => $labels,
			'public'        => true,
			'has_archive'   => false,
			'exclude_from_search' => true,
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 21,
			'rewrite'       => array( 'slug' => 'testimonial' ),
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);
}
add_action( 'init', 'sheikh_sadman_register_testimonials' );


/**
 * Register meta boxes for projects and testimonials.
 */
function sheikh_sadman_add_meta_boxes() {
	add_meta_box(
		'ss_project_details',
		__( 'Project Details', 'sheikh-sadman' ),
		'sheikh_sadman_project_meta_box',
		'project',
		'normal',
		'high'
	);

	add_meta_box(
		'ss_testimonial_details',
		__( 'Testimonial Details', 'sheikh-sadman' ),
		'sheikh_sadman_testimonial_meta_box',
		'testimonial',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'sheikh_sadman_add_meta_boxes' );

/**
 * Render the Project meta box.
 *
 * @param WP_Post $post Current post object.
 */
function sheikh_sadman_project_meta_box( $post ) {
	wp_nonce_field( 'ss_project_meta', 'ss_project_meta_nonce' );

	$stack    = get_post_meta( $post->ID, '_ss_stack', true );
	$live     = get_post_meta( $post->ID, '_ss_live_url', true );
	$case     = get_post_meta( $post->ID, '_ss_case_url', true );
	$emoji    = get_post_meta( $post->ID, '_ss_emoji', true );
	$url_bar  = get_post_meta( $post->ID, '_ss_url_bar', true );
	$featured = get_post_meta( $post->ID, '_ss_featured', true );
	?>
	<style>
		.ss-meta-field { margin-bottom: 14px; }
		.ss-meta-field label { display:block; font-weight:600; margin-bottom:4px; }
		.ss-meta-field input[type="text"], .ss-meta-field input[type="url"] { width:100%; }
		.ss-meta-hint { color:#777; font-size:12px; }
	</style>
	<div class="ss-meta-field">
		<label for="ss_stack"><?php esc_html_e( 'Tech Stack', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_stack" name="ss_stack" value="<?php echo esc_attr( $stack ); ?>" placeholder="WordPress &middot; Elementor Pro &middot; WooCommerce">
		<span class="ss-meta-hint"><?php esc_html_e( 'Shown under the project title.', 'sheikh-sadman' ); ?></span>
	</div>
	<div class="ss-meta-field">
		<label for="ss_url_bar"><?php esc_html_e( 'Browser URL (display)', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_url_bar" name="ss_url_bar" value="<?php echo esc_attr( $url_bar ); ?>" placeholder="example.com">
		<span class="ss-meta-hint"><?php esc_html_e( 'Text shown in the browser chrome mockup.', 'sheikh-sadman' ); ?></span>
	</div>
	<div class="ss-meta-field">
		<label for="ss_emoji"><?php esc_html_e( 'Emoji / Icon', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_emoji" name="ss_emoji" value="<?php echo esc_attr( $emoji ); ?>" placeholder="&#127760;" style="width:80px;">
		<span class="ss-meta-hint"><?php esc_html_e( 'Displayed if no featured image is set.', 'sheikh-sadman' ); ?></span>
	</div>
	<div class="ss-meta-field">
		<label for="ss_live_url"><?php esc_html_e( 'Live Site URL', 'sheikh-sadman' ); ?></label>
		<input type="url" id="ss_live_url" name="ss_live_url" value="<?php echo esc_attr( $live ); ?>" placeholder="https://">
	</div>
	<div class="ss-meta-field">
		<label for="ss_case_url"><?php esc_html_e( 'Case Study URL', 'sheikh-sadman' ); ?></label>
		<input type="url" id="ss_case_url" name="ss_case_url" value="<?php echo esc_attr( $case ); ?>" placeholder="https://">
	</div>
	<div class="ss-meta-field">
		<label>
			<input type="checkbox" name="ss_featured" value="1" <?php checked( $featured, '1' ); ?>>
			<?php esc_html_e( 'Feature this project on the home page', 'sheikh-sadman' ); ?>
		</label>
	</div>
	<?php
}

/**
 * Render the Testimonial meta box.
 *
 * @param WP_Post $post Current post object.
 */
function sheikh_sadman_testimonial_meta_box( $post ) {
	wp_nonce_field( 'ss_testimonial_meta', 'ss_testimonial_meta_nonce' );

	$author = get_post_meta( $post->ID, '_ss_author', true );
	$source = get_post_meta( $post->ID, '_ss_source', true );
	$avatar = get_post_meta( $post->ID, '_ss_avatar', true );
	$rating = get_post_meta( $post->ID, '_ss_rating', true );
	$rating = ( '' === $rating ) ? '5' : $rating;
	?>
	<style>
		.ss-meta-field { margin-bottom: 14px; }
		.ss-meta-field label { display:block; font-weight:600; margin-bottom:4px; }
		.ss-meta-field input[type="text"] { width:100%; }
		.ss-meta-hint { color:#777; font-size:12px; }
	</style>
	<div class="ss-meta-field">
		<label for="ss_author"><?php esc_html_e( 'Client Name', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_author" name="ss_author" value="<?php echo esc_attr( $author ); ?>" placeholder="<?php esc_attr_e( 'e.g. Fiverr Client', 'sheikh-sadman' ); ?>">
		<span class="ss-meta-hint"><?php esc_html_e( 'Displayed under the quote. Falls back to the post title.', 'sheikh-sadman' ); ?></span>
	</div>
	<div class="ss-meta-field">
		<label for="ss_source"><?php esc_html_e( 'Source', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_source" name="ss_source" value="<?php echo esc_attr( $source ); ?>" placeholder="<?php esc_attr_e( 'via Fiverr', 'sheikh-sadman' ); ?>">
	</div>
	<div class="ss-meta-field">
		<label for="ss_avatar"><?php esc_html_e( 'Avatar Image', 'sheikh-sadman' ); ?></label>
		<input type="text" id="ss_avatar" name="ss_avatar" value="<?php echo esc_attr( $avatar ); ?>" placeholder="client-name.webp">
		<span class="ss-meta-hint"><?php esc_html_e( 'A filename inside assets/img/ (e.g. client-james-carter.webp) or a same-site Media Library image URL. Or set a Featured Image. Falls back to the first letter of the name.', 'sheikh-sadman' ); ?></span>
	</div>
	<div class="ss-meta-field">
		<label for="ss_rating"><?php esc_html_e( 'Rating (1–5)', 'sheikh-sadman' ); ?></label>
		<input type="number" id="ss_rating" name="ss_rating" value="<?php echo esc_attr( $rating ); ?>" min="1" max="5" step="1" style="width:80px;">
	</div>
	<?php
}


/**
 * Save meta box data for both post types.
 *
 * @param int $post_id Post ID.
 */
function sheikh_sadman_save_meta( $post_id ) {

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( 'project' === $post_type && isset( $_POST['ss_project_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_project_meta_nonce'] ) ), 'ss_project_meta' ) ) {
		update_post_meta( $post_id, '_ss_stack', isset( $_POST['ss_stack'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_stack'] ) ) : '' );
		update_post_meta( $post_id, '_ss_url_bar', isset( $_POST['ss_url_bar'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_url_bar'] ) ) : '' );
		update_post_meta( $post_id, '_ss_emoji', isset( $_POST['ss_emoji'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_emoji'] ) ) : '' );
		update_post_meta( $post_id, '_ss_live_url', isset( $_POST['ss_live_url'] ) ? esc_url_raw( wp_unslash( $_POST['ss_live_url'] ) ) : '' );
		update_post_meta( $post_id, '_ss_case_url', isset( $_POST['ss_case_url'] ) ? esc_url_raw( wp_unslash( $_POST['ss_case_url'] ) ) : '' );
		update_post_meta( $post_id, '_ss_featured', isset( $_POST['ss_featured'] ) ? '1' : '' );
	}

	if ( 'testimonial' === $post_type && isset( $_POST['ss_testimonial_meta_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ss_testimonial_meta_nonce'] ) ), 'ss_testimonial_meta' ) ) {
		$rating = isset( $_POST['ss_rating'] ) ? absint( $_POST['ss_rating'] ) : 5;
		$rating = max( 1, min( 5, $rating ) );

		update_post_meta( $post_id, '_ss_author', isset( $_POST['ss_author'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_author'] ) ) : '' );
		update_post_meta( $post_id, '_ss_source', isset( $_POST['ss_source'] ) ? sanitize_text_field( wp_unslash( $_POST['ss_source'] ) ) : '' );
		update_post_meta( $post_id, '_ss_avatar', isset( $_POST['ss_avatar'] ) ? sheikh_sadman_sanitize_avatar( wp_unslash( $_POST['ss_avatar'] ) ) : '' );
		update_post_meta( $post_id, '_ss_rating', $rating );

	}
}
add_action( 'save_post', 'sheikh_sadman_save_meta' );

/**
 * Sanitize a testimonial avatar reference.
 *
 * Accepts an image filename from assets/img/ or an absolute same-origin URL
 * (for example, an item from the WordPress Media Library). Remote URLs are
 * rejected to avoid third-party tracking and untrusted image dependencies.
 *
 * @param string $value Submitted avatar filename or URL.
 * @return string Sanitized avatar reference, or an empty string when invalid.
 */
function sheikh_sadman_sanitize_avatar( $value ) {
	$value = trim( sanitize_text_field( $value ) );
	if ( '' === $value ) {
		return '';
	}

	$avatar_url = esc_url_raw( $value, array( 'http', 'https' ) );
	if ( $avatar_url && preg_match( '#^https?://#i', $avatar_url ) ) {
		$avatar_host = wp_parse_url( $avatar_url, PHP_URL_HOST );
		$avatar_port = wp_parse_url( $avatar_url, PHP_URL_PORT );
		$site_host   = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$site_port   = wp_parse_url( home_url( '/' ), PHP_URL_PORT );

		return $avatar_host && $site_host
			&& strtolower( $avatar_host ) === strtolower( $site_host )
			&& (int) $avatar_port === (int) $site_port
			? $avatar_url
			: '';
	}

	$filename  = sanitize_file_name( wp_basename( $value ) );
	$extension = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

	return in_array( $extension, array( 'jpg', 'jpeg', 'png', 'gif', 'webp', 'avif' ), true ) ? $filename : '';
}


/** Configure the theme's initial pages, navigation, and portfolio content. */
function sheikh_sadman_auto_setup() {

	sheikh_sadman_register_projects();
	sheikh_sadman_register_project_taxonomy();
	sheikh_sadman_register_testimonials();

	if ( get_option( 'sheikh_sadman_setup_done' ) ) {
		return;
	}

	$pages = array(
		'home'     => array(
			'title'    => __( 'Home', 'sheikh-sadman' ),
			'template' => '',
		),
		'about'    => array(
			'title'    => __( 'About', 'sheikh-sadman' ),
			'template' => 'template-about.php',
		),
		'projects' => array(
			'title'    => __( 'Projects', 'sheikh-sadman' ),
			'template' => 'template-projects.php',
		),
		'contact'  => array(
			'title'    => __( 'Contact', 'sheikh-sadman' ),
			'template' => 'template-contact.php',
		),
		'blog'     => array(
			'title'    => __( 'Blog', 'sheikh-sadman' ),
			'template' => '',
		),
	);

	$page_ids = array();

	foreach ( $pages as $key => $data ) {
		$existing = get_page_by_title( $data['title'] );

		if ( $existing ) {
			$page_ids[ $key ] = $existing->ID;
		} else {
			$new_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_content' => '',
				)
			);
			$page_ids[ $key ] = $new_id;
		}

		if ( ! empty( $data['template'] ) && $page_ids[ $key ] ) {
			update_post_meta( $page_ids[ $key ], '_wp_page_template', $data['template'] );
		}
	}

	if ( ! empty( $page_ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_ids['home'] );
	}
	if ( ! empty( $page_ids['blog'] ) ) {
		update_option( 'page_for_posts', $page_ids['blog'] );
	}

	$menu_name = __( 'Primary Menu', 'sheikh-sadman' );
	$menu_obj  = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_obj ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = $menu_obj->term_id;
	}

	if ( ! is_wp_error( $menu_id ) && $menu_id ) {

		$existing_items = wp_get_nav_menu_items( $menu_id );

		if ( empty( $existing_items ) ) {
			$menu_links = array(
				array(
					'title' => __( 'Home', 'sheikh-sadman' ),
					'url'   => home_url( '/' ),
				),
				array(
					'title' => __( 'About', 'sheikh-sadman' ),
					'url'   => ! empty( $page_ids['about'] ) ? get_permalink( $page_ids['about'] ) : home_url( '/about/' ),
				),
				array(
					'title' => __( 'Projects', 'sheikh-sadman' ),
					'url'   => ! empty( $page_ids['projects'] ) ? get_permalink( $page_ids['projects'] ) : home_url( '/projects/' ),
				),
				array(
					'title' => __( 'Contact', 'sheikh-sadman' ),
					'url'   => ! empty( $page_ids['contact'] ) ? get_permalink( $page_ids['contact'] ) : home_url( '/contact/' ),
				),
			);

			foreach ( $menu_links as $order => $link ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'  => $link['title'],
						'menu-item-url'    => $link['url'],
						'menu-item-status' => 'publish',
						'menu-item-type'   => 'custom',
						'menu-item-position' => $order + 1,
					)
				);
			}
		}

		$locations = get_theme_mod( 'nav_menu_locations' );
		if ( ! is_array( $locations ) ) {
			$locations = array();
		}
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	sheikh_sadman_seed_content();

	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}

	global $wp_rewrite;
	$wp_rewrite->init();
	$wp_rewrite->flush_rules( true );
	flush_rewrite_rules( true );

	update_option( 'sheikh_sadman_setup_done', SHEIKH_SADMAN_VERSION );
}
add_action( 'after_switch_theme', 'sheikh_sadman_auto_setup' );

/** Insert the initial project categories and portfolio entries. */
function sheikh_sadman_seed_content() {

	$categories = array(
		'wordpress'    => __( 'WordPress', 'sheikh-sadman' ),
		'ecommerce'    => __( 'E-Commerce', 'sheikh-sadman' ),
		'html-css'     => __( 'HTML/CSS', 'sheikh-sadman' ),
		'landing-page' => __( 'Landing Page', 'sheikh-sadman' ),
		'hotel'        => __( 'Hotel Booking', 'sheikh-sadman' ),
	);

	foreach ( $categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'project_category' ) ) {
			wp_insert_term( $name, 'project_category', array( 'slug' => $slug ) );
		}
	}

	$existing_projects = get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_projects ) ) {

		$sample_projects = array(
			array(
				'title'    => __( 'Project Title One', 'sheikh-sadman' ),
				'stack'    => 'WordPress · Elementor Pro · WooCommerce',
				'emoji'    => '&#127760;',
				'url_bar'  => 'projectone.com',
				'cats'     => array( 'wordpress' ),
				'featured' => '1',
			),
			array(
				'title'    => __( 'Project Title Two', 'sheikh-sadman' ),
				'stack'    => 'WooCommerce · Custom Theme · PHP',
				'emoji'    => '&#128722;',
				'url_bar'  => 'shoptwo.com',
				'cats'     => array( 'ecommerce' ),
				'featured' => '1',
			),
			array(
				'title'    => __( 'TravelCo Website', 'sheikh-sadman' ),
				'stack'    => 'HTML · CSS · JavaScript · PHP',
				'emoji'    => '&#9992;&#65039;',
				'url_bar'  => 'travelco.com',
				'cats'     => array( 'html-css', 'landing-page' ),
				'featured' => '1',
			),
			array(
				'title'    => __( 'Project Title Four', 'sheikh-sadman' ),
				'stack'    => 'WordPress · Elementor · ACF Pro',
				'emoji'    => '&#128188;',
				'url_bar'  => 'projectfour.com',
				'cats'     => array( 'wordpress' ),
				'featured' => '1',
			),
			array(
				'title'    => __( 'Project Title Five', 'sheikh-sadman' ),
				'stack'    => 'WooCommerce · Elementor Pro',
				'emoji'    => '&#127978;',
				'url_bar'  => 'storefive.com',
				'cats'     => array( 'ecommerce' ),
				'featured' => '',
			),
			array(
				'title'    => __( 'Project Title Six', 'sheikh-sadman' ),
				'stack'    => 'HTML · CSS · JavaScript',
				'emoji'    => '&#128187;',
				'url_bar'  => 'projectsix.com',
				'cats'     => array( 'html-css' ),
				'featured' => '',
			),
		);

		foreach ( $sample_projects as $order => $proj ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $proj['title'],
					'post_type'    => 'project',
					'post_status'  => 'publish',
					'post_content' => '',
					'menu_order'   => $order,
				)
			);

			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_ss_stack', $proj['stack'] );
				update_post_meta( $pid, '_ss_emoji', $proj['emoji'] );
				update_post_meta( $pid, '_ss_url_bar', $proj['url_bar'] );
				update_post_meta( $pid, '_ss_featured', $proj['featured'] );
				wp_set_object_terms( $pid, $proj['cats'], 'project_category' );
			}
		}
	}

	$existing_testis = get_posts(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing_testis ) ) {
		foreach ( sheikh_sadman_testimonial_data() as $order => $testimonial ) {
			sheikh_sadman_insert_testimonial( $testimonial, $order );
		}
	}

}

/**
 * Return the testimonial definitions used by setup routines.
 *
 * @return array[] List of testimonial definitions.
 */
function sheikh_sadman_testimonial_data() {
	return array(
		array(
			'title'  => __( 'James Carter', 'sheikh-sadman' ),
			'quote'  => __( 'Our old Shopify store was slow and clunky, so Sheikh rebuilt the whole thing on WooCommerce. Checkout is faster, sales are up, and he handled every detail without me chasing him. Easily the smoothest project I have run.', 'sheikh-sadman' ),
			'source' => __( 'Store Owner · via Upwork', 'sheikh-sadman' ),
			'avatar' => 'client-james-carter.webp',
		),
		array(
			'title'  => __( 'Sophia Bennett', 'sheikh-sadman' ),
			'quote'  => __( 'I needed a campaign landing page in five days and Sheikh delivered a stunning, conversion-focused design in four. The copy layout, the animations, the mobile version — all pixel perfect. Our sign-up rate jumped noticeably.', 'sheikh-sadman' ),
			'source' => __( 'Marketing Director · via Fiverr', 'sheikh-sadman' ),
			'avatar' => 'client-sophia-bennett.webp',
		),
		array(
			'title'  => __( 'Daniel Rivera', 'sheikh-sadman' ),
			'quote'  => __( 'As a first-time founder I barely knew what I wanted, but Sheikh patiently guided me through the whole build. He turned my rough notes into a clean, professional WordPress site that actually looks like a funded startup. Worth every penny.', 'sheikh-sadman' ),
			'source' => __( 'Startup Co-Founder · direct project', 'sheikh-sadman' ),
			'avatar' => 'client-daniel-rivera.webp',
		),
		array(
			'title'  => __( 'Aisha Rahman', 'sheikh-sadman' ),
			'quote'  => __( 'My boutique website finally feels like my brand. Sheikh redesigned everything in Elementor, matched my colours perfectly, and set it up so I can update products myself. He replied fast and never made me feel like a question was silly.', 'sheikh-sadman' ),
			'source' => __( 'Boutique Owner · via Fiverr', 'sheikh-sadman' ),
			'avatar' => 'client-aisha-rahman.webp',
		),
		array(
			'title'  => __( 'Marco Rossi', 'sheikh-sadman' ),
			'quote'  => __( 'We run a small hotel and needed online booking that just works. Sheikh set up the reservation system, room listings, and availability calendar flawlessly. Guests book directly now and we have cut our commission fees. Brilliant work.', 'sheikh-sadman' ),
			'source' => __( 'Hotel Owner · direct project', 'sheikh-sadman' ),
			'avatar' => 'client-marco-rossi.webp',
		),
		array(
			'title'  => __( 'Lena Fischer', 'sheikh-sadman' ),
			'quote'  => __( 'Our agency outsourced a slow client site to Sheikh for speed optimization and migration. He got the Core Web Vitals into the green, moved everything without a second of downtime, and documented it all. We now send him our overflow work regularly.', 'sheikh-sadman' ),
			'source' => __( 'Agency Lead · via Upwork', 'sheikh-sadman' ),
			'avatar' => 'client-lena-fischer.webp',
		),
	);
}

/**
 * Insert a single testimonial post from a data definition.
 *
 * @param array $testi Testimonial definition (title, quote, source, avatar).
 * @param int   $order Menu order.
 * @return int|WP_Error The new post ID or an error.
 */
function sheikh_sadman_insert_testimonial( $testi, $order = 0 ) {
	$tid = wp_insert_post(
		array(
			'post_title'   => $testi['title'],
			'post_type'    => 'testimonial',
			'post_status'  => 'publish',
			'post_content' => $testi['quote'],
			'menu_order'   => $order,
		)
	);

	if ( $tid && ! is_wp_error( $tid ) ) {
		update_post_meta( $tid, '_ss_author', $testi['title'] );
		update_post_meta( $tid, '_ss_source', $testi['source'] );
		update_post_meta( $tid, '_ss_avatar', $testi['avatar'] );
		update_post_meta( $tid, '_ss_rating', 5 );
	}

	return $tid;
}

/** Populate testimonials on installations that predate the current defaults. */
function sheikh_sadman_reseed_testimonials_v2() {

	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( get_option( 'ss_testi_reseed_v2' ) ) {
		return;
	}


	if ( ! post_type_exists( 'testimonial' ) ) {
		sheikh_sadman_register_testimonials();
	}

	$existing = get_posts(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing ) ) {
		foreach ( sheikh_sadman_testimonial_data() as $order => $testi ) {
			sheikh_sadman_insert_testimonial( $testi, $order );
		}
	}

	update_option( 'ss_testi_reseed_v2', '1' );
}
add_action( 'admin_init', 'sheikh_sadman_reseed_testimonials_v2' );

/**
 * Backfill missing testimonial avatars on installations seeded before the
 * avatar files were bundled. Non-destructive: only fills an empty _ss_avatar
 * for testimonials that also have no featured image, matching by name.
 */
function sheikh_sadman_backfill_testimonial_avatars_v3() {

	if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( get_option( 'ss_testi_avatars_v3' ) ) {
		return;
	}

	if ( ! post_type_exists( 'testimonial' ) ) {
		sheikh_sadman_register_testimonials();
	}

	// Map known client names to their bundled avatar files.
	$avatar_map = array();
	foreach ( sheikh_sadman_testimonial_data() as $testi ) {
		$avatar_map[ strtolower( trim( $testi['title'] ) ) ] = $testi['avatar'];
	}

	$testimonials = get_posts(
		array(
			'post_type'      => 'testimonial',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $testimonials as $tid ) {
		if ( has_post_thumbnail( $tid ) ) {
			continue;
		}

		$current = sheikh_sadman_sanitize_avatar( get_post_meta( $tid, '_ss_avatar', true ) );
		if ( $current ) {
			continue;
		}

		$name = get_post_meta( $tid, '_ss_author', true );
		$name = $name ? $name : get_the_title( $tid );
		$key  = strtolower( trim( $name ) );

		if ( isset( $avatar_map[ $key ] ) ) {
			update_post_meta( $tid, '_ss_avatar', $avatar_map[ $key ] );
		}
	}

	update_option( 'ss_testi_avatars_v3', '1' );
}
add_action( 'admin_init', 'sheikh_sadman_backfill_testimonial_avatars_v3' );




/** Refresh rewrite rules after activation. */
function sheikh_sadman_flush_on_activation() {
	sheikh_sadman_register_projects();
	sheikh_sadman_register_project_taxonomy();
	sheikh_sadman_register_testimonials();
	flush_rewrite_rules();
}


/**
 * Render a project card.
 *
 * @param int $post_id Project post ID.
 */
function sheikh_sadman_render_project_card( $post_id ) {

	$stack   = get_post_meta( $post_id, '_ss_stack', true );
	$url_bar = get_post_meta( $post_id, '_ss_url_bar', true );
	$emoji   = get_post_meta( $post_id, '_ss_emoji', true );
	$live    = get_post_meta( $post_id, '_ss_live_url', true );
	$case    = get_post_meta( $post_id, '_ss_case_url', true );

	$terms = get_the_terms( $post_id, 'project_category' );
	$slugs = array();
	$label = '';
	if ( $terms && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$slugs[] = $term->slug;
		}
		$label = $terms[0]->name;
	}
	$category_attr = implode( ' ', $slugs );

	if ( ! $url_bar ) {
		$url_bar = wp_parse_url( home_url(), PHP_URL_HOST );
	}
	$live = $live ? $live : '#';
	$case = $case ? $case : '#';
	?>
	<div class="proj-card reveal" data-category="<?php echo esc_attr( $category_attr ); ?>">
		<div class="browser-chrome"><div class="dots"><span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span></div><div class="url-bar"><?php echo esc_html( $url_bar ); ?></div></div>
		<div class="proj-img-area">
			<?php if ( $label ) : ?><span class="proj-cat"><?php echo esc_html( $label ); ?></span><?php endif; ?>
			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'large', array( 'class' => 'proj-thumb' ) ); ?>
			<?php else : ?>
				<span class="proj-emoji"><?php echo wp_kses_post( $emoji ? $emoji : '&#127760;' ); ?></span>
			<?php endif; ?>
			<div class="proj-overlay"><a href="<?php echo esc_url( $live ); ?>" class="overlay-btn">View Project &rarr;</a></div>
		</div>
		<div class="proj-body">
			<h3><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
			<div class="proj-stack"><?php echo esc_html( $stack ); ?></div>
			<div class="proj-links"><a href="<?php echo esc_url( $live ); ?>">&#8599; Live Site</a><a href="<?php echo esc_url( $case ); ?>">&#8997; Case Study</a></div>
		</div>
	</div>
	<?php
}

/**
 * Render a testimonial card.
 *
 * @param int $post_id Testimonial post ID.
 */
function sheikh_sadman_render_testimonial_card( $post_id ) {

	$author = get_post_meta( $post_id, '_ss_author', true );
	$source = get_post_meta( $post_id, '_ss_source', true );
	$rating = (int) get_post_meta( $post_id, '_ss_rating', true );
	$rating = ( $rating >= 1 && $rating <= 5 ) ? $rating : 5;

	$author = $author ? $author : get_the_title( $post_id );
	$quote  = get_post_field( 'post_content', $post_id );
	$initial = strtoupper( substr( trim( $author ), 0, 1 ) );
	$stars   = str_repeat( '&#9733;', $rating );

	$avatar_url = '';
	if ( has_post_thumbnail( $post_id ) ) {
		$avatar_url = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
	} else {
		$avatar_file = sheikh_sadman_sanitize_avatar( get_post_meta( $post_id, '_ss_avatar', true ) );
		if ( $avatar_file ) {
			$avatar_url = ( false !== strpos( $avatar_file, '://' ) )
				? $avatar_file
				: get_template_directory_uri() . '/assets/img/' . $avatar_file;
		}
	}
	?>
	<div class="testi-card">
		<div class="quote-mark">&ldquo;</div>

		<div class="testi-stars"><?php echo wp_kses_post( $stars ); ?></div>
		<p class="testi-text"><?php echo esc_html( $quote ); ?></p>
		<div class="testi-foot">
			<div class="testi-avatar">
				<?php if ( $avatar_url ) : ?>
					<img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $author ); ?>" loading="lazy" onerror="this.onerror=null;this.style.display='none';this.parentNode.textContent='<?php echo esc_js( $initial ); ?>';">
				<?php else : ?>
					<?php echo esc_html( $initial ); ?>
				<?php endif; ?>
			</div>
			<div class="testi-who"><div class="n"><?php echo esc_html( $author ); ?></div><div class="src"><?php echo esc_html( $source ); ?></div></div>
		</div>
	</div>
	<?php
}


/**
 * Render the project category filter.
 *
 * @return bool True when the filter was rendered.
 */
function sheikh_sadman_render_project_filters() {

	$terms = get_terms(
		array(
			'taxonomy'   => 'project_category',
			'hide_empty' => true,
		)
	);

	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return false;
	}

	echo '<div class="filter-bar reveal">';
	echo '<button class="filter-btn active" data-filter="all">' . esc_html__( 'All', 'sheikh-sadman' ) . '</button>';
	foreach ( $terms as $term ) {
		printf(
			'<button class="filter-btn" data-filter="%1$s">%2$s</button>',
			esc_attr( $term->slug ),
			esc_html( $term->name )
		);
	}
	echo '</div>';

	return true;
}

<?php
/**
 * Appearance > J92 Labs Setup.
 *
 * Step 1 creates the pages as drafts. Step 2 publishes them and switches the
 * homepage over. Undo puts the previous settings back.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'j92_setup_menu' );
function j92_setup_menu() {
	add_theme_page( 'J92 Labs Setup', 'J92 Labs Setup', 'manage_options', 'j92-setup', 'j92_setup_screen' );
}

/** This theme's pages that exist now, as key => post. Pages in the bin are left out. */
function j92_existing_pages() {
	$pages = array();
	foreach ( array_keys( j92_pages() ) as $key ) {
		$found = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => array( 'draft', 'pending', 'private', 'future', 'publish' ),
				'meta_key'    => '_j92_key', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'  => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
				'numberposts' => 1,
			)
		);
		if ( $found ) {
			$pages[ $key ] = $found[0];
		}
	}
	return $pages;
}

/** Other pages already using one of this site's addresses. */
function j92_conflicts() {
	$conflicts = array();
	foreach ( array_keys( j92_pages() ) as $key ) {
		$found = get_posts(
			array(
				'post_type'   => 'page',
				'post_status' => array( 'draft', 'pending', 'private', 'future', 'publish' ),
				'name'        => $key,
				'numberposts' => -1,
			)
		);
		foreach ( $found as $post ) {
			if ( ! get_post_meta( $post->ID, '_j92_key', true ) ) {
				$conflicts[] = $post;
			}
		}
	}
	return $conflicts;
}

/** WordPress's own "Hello world!" and "Sample Page", if still there. */
function j92_default_content() {
	return array_filter(
		array(
			get_page_by_path( 'hello-world', OBJECT, 'post' ),
			get_page_by_path( 'sample-page', OBJECT, 'page' ),
		)
	);
}

/** Copies a theme image into the Media Library once and returns its id, or 0. */
function j92_import_image( $file ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_j92_image', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $found ) {
		return $found[0];
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$source = get_template_directory() . '/assets/images/' . $file;
	$upload = wp_upload_bits( 'j92-' . $file, null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => pathinfo( $file, PATHINFO_FILENAME ),
			'post_mime_type' => $type['type'],
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_j92_image', $file );
	return $id;
}

/** A page's content, with images pointing at the Media Library. */
function j92_page_content( $key ) {
	$html = file_get_contents( get_template_directory() . "/content/$key.html" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return preg_replace_callback(
		'/<img src="\{\{image:([a-z0-9.-]+)\}\}"/',
		static function ( $match ) {
			$id = j92_import_image( $match[1] );
			if ( ! $id ) {
				return '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/' . $match[1] ) . '"';
			}
			return '<img class="wp-image-' . $id . '" src="' . esc_url( wp_get_attachment_url( $id ) ) . '"';
		},
		$html
	);
}

/** Step 1. Returns the names of pages that could not be created. */
function j92_create_drafts() {
	$existing = j92_existing_pages();
	$failed   = array();
	foreach ( j92_pages() as $key => $page ) {
		if ( isset( $existing[ $key ] ) ) {
			continue;
		}
		$id = wp_insert_post(
			wp_slash(
				array(
					'post_type'    => 'page',
					'post_status'  => 'draft',
					'post_title'   => $page['name'],
					'post_name'    => $key,
					'post_content' => j92_page_content( $key ),
					'meta_input'   => array(
						'_wp_page_template' => 'template-sections.php',
						'_j92_key'          => $key,
						'_j92_title'        => $page['title'],
						'_j92_description'  => $page['description'],
					),
				)
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$failed[] = $page['name'];
		}
	}
	return $failed;
}

/** Step 2. Returns an error message, or an empty string. */
function j92_go_live( $bin_defaults ) {
	$pages = j92_existing_pages();
	if ( count( $pages ) < count( j92_pages() ) ) {
		return 'Some pages are missing. Run step 1 first.';
	}
	if ( get_option( 'j92_before_launch' ) ) {
		return 'The site is already live.';
	}

	$before = array(
		'options' => array(),
		'moved'   => array(),
		'binned'  => array(),
	);
	foreach ( array( 'show_on_front', 'page_on_front', 'page_for_posts', 'permalink_structure', 'wp_page_for_privacy_policy', 'blogname', 'blogdescription' ) as $option ) {
		$before['options'][ $option ] = get_option( $option );
	}
	foreach ( j92_conflicts() as $post ) {
		$before['moved'][ $post->ID ] = array(
			'post_name'   => $post->post_name,
			'post_status' => $post->post_status,
		);
	}
	if ( $bin_defaults ) {
		$before['binned'] = wp_list_pluck( j92_default_content(), 'ID' );
	}
	update_option( 'j92_before_launch', $before, false );

	foreach ( $before['moved'] as $id => $old ) {
		wp_update_post(
			array(
				'ID'          => $id,
				'post_name'   => $old['post_name'] . '-old',
				'post_status' => 'draft',
			)
		);
	}
	foreach ( $before['binned'] as $id ) {
		wp_trash_post( $id );
	}
	foreach ( $pages as $key => $post ) {
		wp_update_post(
			array(
				'ID'          => $post->ID,
				'post_name'   => $key,
				'post_status' => 'publish',
			)
		);
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $pages['home']->ID );
	update_option( 'page_for_posts', $pages['blogs']->ID );
	update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy']->ID );
	update_option( 'blogname', 'J92 Labs' );
	update_option( 'blogdescription', 'SEO & Website Development Oudtshoorn' );
	j92_set_permalinks( '/blogs/%postname%/' );
	return '';
}

/** Puts back everything j92_go_live() changed. The new pages become drafts again. */
function j92_undo() {
	$before = get_option( 'j92_before_launch' );
	if ( ! $before ) {
		return 'There is nothing to undo.';
	}
	foreach ( j92_existing_pages() as $post ) {
		wp_update_post(
			array(
				'ID'          => $post->ID,
				'post_status' => 'draft',
			)
		);
	}
	foreach ( $before['moved'] as $id => $old ) {
		wp_update_post( array( 'ID' => $id ) + $old );
	}
	foreach ( $before['binned'] as $id ) {
		wp_untrash_post( $id );
		wp_publish_post( $id );
	}
	foreach ( $before['options'] as $option => $value ) {
		if ( 'permalink_structure' !== $option ) {
			update_option( $option, $value );
		}
	}
	j92_set_permalinks( $before['options']['permalink_structure'] );
	delete_option( 'j92_before_launch' );
	return '';
}

function j92_set_permalinks( $structure ) {
	global $wp_rewrite;
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	$wp_rewrite->set_permalink_structure( $structure );
	flush_rewrite_rules();
}

add_action( 'admin_post_j92_setup', 'j92_handle_setup' );
function j92_handle_setup() {
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
		wp_die( 'Your account cannot do this. Use the main administrator account.' );
	}
	check_admin_referer( 'j92_setup' );

	$step  = isset( $_POST['step'] ) ? sanitize_key( $_POST['step'] ) : '';
	$error = '';
	if ( 'drafts' === $step ) {
		$failed = j92_create_drafts();
		$error  = $failed ? 'These pages could not be created: ' . implode( ', ', $failed ) : '';
	} elseif ( 'live' === $step ) {
		$error = j92_go_live( ! empty( $_POST['bin_defaults'] ) );
	} elseif ( 'undo' === $step ) {
		$error = j92_undo();
	}
	set_transient( 'j92_setup_result', $error ? $error : 'ok-' . $step, 60 );
	wp_safe_redirect( admin_url( 'themes.php?page=j92-setup' ) );
	exit;
}

function j92_setup_button( $step, $label, $class = 'button-primary', $extra = '' ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'j92_setup' );
	echo '<input type="hidden" name="action" value="j92_setup"><input type="hidden" name="step" value="' . esc_attr( $step ) . '">';
	echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput -- built below from fixed text.
	echo '<p><button class="button ' . esc_attr( $class ) . '">' . esc_html( $label ) . '</button></p></form>';
}

function j92_setup_screen() {
	$pages     = j92_existing_pages();
	$live      = (bool) get_option( 'j92_before_launch' );
	$conflicts = $live ? array() : j92_conflicts();
	$defaults  = $live ? array() : j92_default_content();
	$result    = get_transient( 'j92_setup_result' );
	delete_transient( 'j92_setup_result' );
	$done = array(
		'ok-drafts' => 'The pages are ready as drafts. Visitors cannot see them yet.',
		'ok-live'   => 'The site is live. Open the homepage in a private window to check it.',
		'ok-undo'   => 'The previous settings are back and the pages are drafts again.',
	);
	?>
	<div class="wrap">
	<h1>J92 Labs Setup</h1>
	<?php if ( $result ) : ?>
		<div class="notice <?php echo isset( $done[ $result ] ) ? 'notice-success' : 'notice-error'; ?>"><p><?php echo esc_html( isset( $done[ $result ] ) ? $done[ $result ] : $result ); ?></p></div>
	<?php endif; ?>
	<?php if ( ! current_user_can( 'unfiltered_html' ) ) : ?>
		<div class="notice notice-error"><p>Your account cannot save page code, so setup will not run. Use the main administrator account.</p></div>
	<?php endif; ?>
	<?php if ( '0' === (string) get_option( 'blog_public' ) ) : ?>
		<div class="notice notice-warning"><p>Search engines are being asked to stay away. Before launch, untick "Discourage search engines" under <a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>">Settings &gt; Reading</a>.</p></div>
	<?php endif; ?>

	<h2>1. Create the pages as drafts</h2>
	<?php if ( count( $pages ) < count( j92_pages() ) ) : ?>
		<p>Adds the six pages and their images. Nothing is published.</p>
		<?php j92_setup_button( 'drafts', 'Create draft pages' ); ?>
	<?php endif; ?>
	<?php if ( $pages ) : ?>
		<table class="widefat striped" style="max-width:700px"><thead><tr><th>Page</th><th>Address</th><th>Status</th><th></th></tr></thead><tbody>
		<?php foreach ( $pages as $key => $post ) : ?>
			<tr>
				<td><?php echo esc_html( $post->post_title ); ?></td>
				<td><code><?php echo esc_html( 'home' === $key ? '/' : "/$key/" ); ?></code></td>
				<td><?php echo 'publish' === $post->post_status ? 'Live' : 'Draft'; ?></td>
				<td><a href="<?php echo esc_url( 'publish' === $post->post_status ? get_permalink( $post ) : get_preview_post_link( $post ) ); ?>" target="_blank"><?php echo 'publish' === $post->post_status ? 'View' : 'Preview'; ?></a>
				| <a href="<?php echo esc_url( get_edit_post_link( $post ) ); ?>">Edit</a></td>
			</tr>
		<?php endforeach; ?>
		</tbody></table>
	<?php endif; ?>

	<h2>2. Go live</h2>
	<?php if ( $live ) : ?>
		<p>The site is live. Undo turns these pages back into drafts and restores the settings from before launch.</p>
		<?php j92_setup_button( 'undo', 'Undo go live', '' ); ?>
	<?php elseif ( count( $pages ) === count( j92_pages() ) ) : ?>
		<p>This publishes the six pages, makes Home the homepage, uses the Blogs page for posts, puts posts at <code>/blogs/post-name/</code> and sets the site name to J92 Labs.</p>
		<?php if ( $conflicts ) : ?>
			<p>These older pages use the same addresses, so they will be kept as drafts under a new address:
			<strong><?php echo esc_html( implode( ', ', wp_list_pluck( $conflicts, 'post_title' ) ) ); ?></strong></p>
		<?php endif; ?>
		<?php
		$extra = '';
		if ( $defaults ) {
			$extra = '<p><label><input type="checkbox" name="bin_defaults" value="1" checked> Move WordPress\'s example content to the bin: '
				. esc_html( implode( ', ', wp_list_pluck( $defaults, 'post_title' ) ) ) . '</label></p>';
		}
		j92_setup_button( 'live', 'Go live', 'button-primary', $extra );
		?>
	<?php else : ?>
		<p>Available after step 1.</p>
	<?php endif; ?>
	</div>
	<?php
}

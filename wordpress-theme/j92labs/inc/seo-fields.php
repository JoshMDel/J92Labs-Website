<?php
/**
 * "Search appearance" box on the edit screen: page title and description.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', 'j92_add_seo_box' );
function j92_add_seo_box() {
	if ( ! j92_has_seo_plugin() ) {
		add_meta_box( 'j92-seo', 'Search appearance', 'j92_seo_box', array( 'page', 'post' ), 'normal', 'high' );
	}
}

function j92_seo_box( $post ) {
	wp_nonce_field( 'j92_seo', 'j92_seo_nonce' );
	?>
	<p><label for="j92-title"><strong>Title in Google</strong></label><br>
	<input id="j92-title" name="j92_title" type="text" class="widefat" value="<?php echo esc_attr( get_post_meta( $post->ID, '_j92_title', true ) ); ?>">
	<span class="description">About 60 characters. Leave empty to use "Page name | J92 Labs".</span></p>
	<p><label for="j92-description"><strong>Description in Google</strong></label><br>
	<textarea id="j92-description" name="j92_description" class="widefat" rows="3"><?php echo esc_textarea( get_post_meta( $post->ID, '_j92_description', true ) ); ?></textarea>
	<span class="description">About 155 characters. Google may show other text from the page instead.</span></p>
	<?php
}

add_action( 'save_post', 'j92_save_seo_box' );
function j92_save_seo_box( $post_id ) {
	if ( ! isset( $_POST['j92_seo_nonce'], $_POST['j92_title'], $_POST['j92_description'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['j92_seo_nonce'] ), 'j92_seo' )
		|| ! current_user_can( 'edit_post', $post_id )
		|| wp_is_post_revision( $post_id ) ) {
		return;
	}
	// update_post_meta() removes one level of slashes, which the form data still has.
	update_post_meta( $post_id, '_j92_title', sanitize_text_field( $_POST['j92_title'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	update_post_meta( $post_id, '_j92_description', sanitize_textarea_field( $_POST['j92_description'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
}

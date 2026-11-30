<?php

/**
 * Admin ajax functions to be tested.
 */
require_once ABSPATH . 'wp-admin/includes/ajax-actions.php';

/**
 * Class for testing ajax save WordPress.org username functionality.
 *
 * @group ajax
 *
 * @covers ::wp_ajax_save_wporg_username
 */
class Tests_Ajax_wpAjaxSaveWporgUsername extends WP_Ajax_UnitTestCase {

	/**
	 * Sets up an administrator with a saved username and a valid nonce.
	 */
	public function set_up() {
		parent::set_up();

		$this->_setRole( 'administrator' );
		update_user_meta( get_current_user_id(), 'wporg_favorites', 'saveduser' );

		$_POST['_ajax_nonce'] = wp_create_nonce( 'save_wporg_username_' . get_current_user_id() );
	}

	/**
	 * @ticket 66876
	 */
	public function test_should_save_username() {
		$_POST['username'] = 'newuser';

		$response = $this->save_wporg_username();

		$this->assertTrue( $response['success'] );
		$this->assertSame( 'newuser', get_user_meta( get_current_user_id(), 'wporg_favorites', true ) );
	}

	/**
	 * @ticket 66876
	 */
	public function test_should_remove_saved_username_when_username_is_empty() {
		$_POST['username'] = '';

		$response = $this->save_wporg_username();

		$this->assertTrue( $response['success'] );
		$this->assertFalse( metadata_exists( 'user', get_current_user_id(), 'wporg_favorites' ) );
	}

	/**
	 * @ticket 66876
	 */
	public function test_should_keep_saved_username_when_username_is_missing() {
		$response = $this->save_wporg_username();

		$this->assertFalse( $response['success'] );
		$this->assertSame( 'saveduser', get_user_meta( get_current_user_id(), 'wporg_favorites', true ) );
	}

	/**
	 * Calls the Ajax handler and returns its decoded response.
	 *
	 * @return array The decoded JSON response.
	 */
	private function save_wporg_username() {
		try {
			$this->_handleAjax( 'save-wporg-username' );
		} catch ( WPAjaxDieContinueException $e ) {
			unset( $e );
		}

		return json_decode( $this->_last_response, true );
	}
}

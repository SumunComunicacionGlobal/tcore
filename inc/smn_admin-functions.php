<?php
/**
 * sumun Admin Functions
 *
 * @package smn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_head-edit.php', 'smn_page_group_column_styles' );
function smn_page_group_column_styles() {
	$screen = get_current_screen();
	if ( ! $screen || $screen->id !== 'edit-page' ) {
		return;
	}
	?>
	<style>
		td.taxonomy-grupo_paginas:has(> a) {
			font-size: 0;
		}
		td.taxonomy-grupo_paginas > a {
			display: block;
			font-size: 13px;
		}
		td.taxonomy-grupo_paginas::before {
			font-size: 13px;
		}
	</style>
	<?php
}
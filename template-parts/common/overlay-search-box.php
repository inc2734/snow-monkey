<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.2.0
 *
 * renamed: template-parts/overlay-search-box.php
 */

use Framework\Helper;
?>

<div id="sm-overlay-search-box" class="p-overlay-search-box c-overlay-container">
	<div class="p-overlay-search-box__inner c-overlay-container__inner">
		<?php
		ob_start();
		Helper::get_template_part( 'template-parts/common/search-form', 'overlay-search-box' );
		$form = ob_get_clean();

		$form = str_replace(
			'<button class="c-input-group__btn">' . esc_html_x( 'Search', 'search-form', 'snow-monkey' ) . '</button>',
			'<button class="c-input-group__btn" aria-label="' . esc_attr_x( 'Search', 'search-form', 'snow-monkey' ) . '"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></button>',
			$form
		);

		$form = str_replace(
			'method="get"',
			'method="get" autocomplete="off"',
			$form
		);

		// @codingStandardsIgnoreStart
		echo $form;
		// @codingStandardsIgnoreEnd
		?>
	</div>

	<a href="#_" class="p-overlay-search-box__close-btn c-overlay-container__close-btn" aria-label="<?php esc_attr_e( 'Close', 'snow-monkey' ); ?>">
		<i class="fa-solid fa-xmark" aria-hidden="true"></i>
	</a>
	<a href="#_" class="p-overlay-search-box__bg c-overlay-container__bg"></a>
</div>

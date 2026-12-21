<?php
/**
 * @package snow-monkey
 * @author inc2734
 * @license GPL-2.0+
 * @version 31.2.2
 *
 * renamed: template-parts/archive/entry/content/content-none.php
 */

use Framework\Helper;

$args = wp_parse_args(
	// phpcs:disable VariableAnalysis.CodeAnalysis.VariableAnalysis.UndefinedVariable
	$args,
	// phpcs:enable
	array(
		'_message' => __( 'No posts.', 'snow-monkey' ),
	)
);
?>

<?php do_action( 'snow_monkey_before_archive_entry_content' ); ?>

<div class="c-entry__content p-entry-content is-layout-flow">
	<?php do_action( 'snow_monkey_prepend_archive_entry_content' ); ?>

	<?php if ( $args['_message'] ) : ?>
		<p>
			<?php echo wp_kses_post( $args['_message'] ); ?>
		</p>
	<?php endif; ?>

	<?php do_action( 'snow_monkey_append_archive_entry_content' ); ?>
</div>

<?php do_action( 'snow_monkey_after_archive_entry_content' ); ?>

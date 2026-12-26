<?php
/**
 * @package snow-monkey
 * @license GPL-2.0+
 * @version 31.3.0
 */

namespace Framework\Model\Customizer;

/**
 * Mark a temporary UI condition, such as a dependency on another setting.
 * An unmarked callback returning false disables the control for API reads.
 */
final class Control_Visibility {

	/**
	 * @var callable
	 */
	private $callback;

	/**
	 * @param callable $callback Visibility condition.
	 */
	public function __construct( callable $callback ) {
		$this->callback = $callback;
	}

	/**
	 * @param object $control Framework or WordPress control.
	 * @return bool
	 */
	public function __invoke( $control ) {
		return (bool) call_user_func( $this->callback, $control );
	}
}

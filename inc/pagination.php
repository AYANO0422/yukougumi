<?php
/**
 * Pagination layout.
 *
 * @package understrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'understrap_pagination' ) ) {

  	/**
	 * Displays the navigation to next/previous set of posts.
	 *
	 * @param string|array $args {
	 *     (Optional) Array of arguments for generating paginated links for archives.
	 *
	 *     @type string $base               Base of the paginated url. Default empty.
	 *     @type string $format             Format for the pagination structure. Default empty.
	 *     @type int    $total              The total amount of pages. Default is the value WP_Query's
	 *                                      `max_num_pages` or 1.
	 *     @type int    $current            The current page number. Default is 'paged' query var or 1.
	 *     @type string $aria_current       The value for the aria-current attribute. Possible values are 'page',
	 *                                      'step', 'location', 'date', 'time', 'true', 'false'. Default is 'page'.
	 *     @type bool   $show_all           Whether to show all pages. Default false.
	 *     @type int    $end_size           How many numbers on either the start and the end list edges.
	 *                                      Default 1.
	 *     @type int    $mid_size           How many numbers to either side of the current pages. Default 2.
	 *     @type bool   $prev_next          Whether to include the previous and next links in the list. Default true.
	 *     @type bool   $prev_text          The previous page text. Default '&laquo;'.
	 *     @type bool   $next_text          The next page text. Default '&raquo;'.
	 *     @type string $type               Controls format of the returned value. Possible values are 'plain',
	 *                                      'array' and 'list'. Default is 'array'.
	 *     @type array  $add_args           An array of query args to add. Default false.
	 *     @type string $add_fragment       A string to append to each link. Default empty.
	 *     @type string $before_page_number A string to appear before the page number. Default empty.
	 *     @type string $after_page_number  A string to append after the page number. Default empty.
	 *     @type string $screen_reader_text Screen reader text for the nav element. Default 'Posts navigation'.
	 * }
	 * @param string       $class           (Optional) Classes to be added to the <ul> element. Default 'pagination'.
	 */

	function understrap_pagination( $args = array(), $class = 'pagination' ) {

		if ( $GLOBALS['wp_query']->max_num_pages <= 1 ) {
			return;
		}
		$mid_size = 1;
		$current_page = get_query_var('paged');
		if ( !$current_page || $current_page == $GLOBALS['wp_query']->max_num_pages ) {
			$mid_size = 1; // 2 numbers before/after the current page
		}



		$args = wp_parse_args(
			$args,
			array(
				'mid_size'           => $mid_size,
				'prev_next'          => true,
        'before_page_number' => '<div class="circle">',
        'after_page_number' => '</div>',
				'prev_text'          => __( '<div class="arrowLeft"><svg width="28.203" height="11.084" viewBox="0 0 28.203 11.084"><g transform="translate(-879.161 -7665.504)"><path d="M2546.468,2802.039H2521.6l7.628-8.588" transform="translate(-1639.103 4873.048)" fill="none" stroke="#b73a5a" stroke-width="3"/></g></svg></div>', 'understrap' ),
				'next_text'          => __( '<div class="arrowRight"><svg width="28.203" height="11.084" viewBox="0 0 28.203 11.084"><g transform="translate(-962.5 -7665.504)"><path d="M2521.6,2802.04h24.864l-7.628-8.588" transform="translate(-1559.103 4873.048)" fill="none" stroke="#b73a5a" stroke-width="3"/></g></svg></div>', 'understrap' ),
				'screen_reader_text' => __( 'Posts navigation', 'understrap' ),
				'type'               => 'array',
				'current'            => max( 1, get_query_var( 'paged' ) ),
			)
		);
		

		$links = paginate_links( $args );

		?>
		<section id="paginationArea">
    <div class="container paginationContainer">
      <div class="row no-gutters justify-content-center align-items-center">
        <div class="col-12">

          <nav id="pagination" aria-label="<?php echo $args['screen_reader_text']; ?>">
            <div class="paginationWrapper sans">
              <?php foreach ( $links as $key => $link ) { ?>
              <?php echo str_replace( 'page-numbers', 'pageLink', $link ); ?>
              <?php } ?>
            </div>
          </nav>

        </div>
      </div><!-- ./row -->
    </div><!-- ./container -->
		</section><!-- /#pagination -->
		<?php
	}
}

?>
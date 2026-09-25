<?php
add_action( 'wp_ajax_load_more_posts', 'load_more_posts' );
add_action( 'wp_ajax_nopriv_load_more_posts', 'load_more_posts' );

function load_more_posts() {
    check_ajax_referer( 'load_more_nonce', 'nonce' );

    $page = isset( $_POST['page'] ) ? intval( $_POST['page'] ) : 2;

    $query = new WP_Query( array(
        'post_type'      => 'post',
        'posts_per_page' => 5,
        'paged'          => $page,
    ) );

    if ( $query->have_posts() ) {
        ob_start();
        while ( $query->have_posts() ) : $query->the_post();
            ?>
            <article class="post-item">
                <h2><a href="<?php the_permalink()?>"><?php the_title(); ?></a></h2>
                <div class="post-excerpt"><?php the_excerpt(); ?></div>
            </article>
            <?php
        endwhile;
        $html = ob_get_clean();
        wp_reset_postdata();

        wp_send_json_success( array(
            'html'     => $html,
            'has_more' => $page < $query->max_num_pages,
        ) );
    } else {
        wp_send_json_success( array( 'html' => '', 'has_more' => false ) );
    }
}
<?php

function recent_posts($post)
{
    ob_start();

    $q = new WP_Query(array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 5,
        'post__not_in' => array( $post )
    ));

    if ($q->have_posts()) {
        ?>
        <div class="recent">
            <?php
            while ($q->have_posts()) {
                $q->the_post(); ?>
                <a class="recent__post" href="<?=get_the_permalink()?>">
                    <div class="recent__title"><?=get_the_title()?></div>
                    <div class="recent__date"><?=get_the_date()?></div>
                </a>
                <?php
            }
            ?>
        </div>
        <?php
    }

    wp_reset_postdata();
    $ob_str = ob_get_contents();
    ob_end_clean();
    return $ob_str;
}


function related_posts() {

    ob_start();

    $post_id = get_the_ID();
    $cat_ids = array();
    $categories = get_the_category( $post_id );

    if(!empty($categories) && !is_wp_error($categories)):
        foreach ($categories as $category):
            array_push($cat_ids, $category->term_id);
        endforeach;
    endif;

    $current_post_type = get_post_type($post_id);

    $query_args = array( 
        'category__in'   => $cat_ids,
        'post_type'      => $current_post_type,
        'post__not_in'    => array($post_id),
        'posts_per_page'  => '4',
     );

    $related_cats_post = new WP_Query( $query_args );

    if ($related_cats_post->have_posts()) {
        ?>
        <div class="row gx-4">
        <?php
        while ($related_cats_post->have_posts()){
            $related_cats_post->the_post(); 
            ?>
            <div class="col-sm-6 col-lg-3 mb-4">
                <a class="news__item" href="<?=get_the_permalink()?>">
                    <div class="news__image" style="background-image:url(<?=get_the_post_thumbnail_url(get_the_ID(), 'medium')?>)"></div>
                    <div class="news__inner">
                        <div class="news__title"><?=get_the_title()?></div>
                        <div class="news__date"><?=get_the_date()?></div>
                        <div class="d-flex justify-content-end me-4">
                            <div class="readmore">Read more</div>
                        </div>
                    </div>
                </a>
            </div>
        <?php
        }
        ?>
        </div>
        <?php
    }

     wp_reset_postdata();
     $ob_str = ob_get_contents();
     ob_end_clean();
     return $ob_str;

}

function cb_post_nav()
{
        ?>
        <div class="d-flex justify-content-between">
        <?php
        $prev_post_obj = get_adjacent_post( '', '', true );
        if ($prev_post_obj) {
            $prev_post_ID   = isset( $prev_post_obj->ID ) ? $prev_post_obj->ID : '';
            $prev_post_link     = get_permalink( $prev_post_ID );
            ?>
        <a href="<?php echo $prev_post_link; ?>" rel="next" class="btn btn-previous">Previous</a>
           <?php
        }

        $next_post_obj  = get_adjacent_post( '', '', false );
        if ($next_post_obj) {
            $next_post_ID   = isset( $next_post_obj->ID ) ? $next_post_obj->ID : '';
            $next_post_link     = get_permalink( $next_post_ID );
            ?>
        <a href="<?php echo $next_post_link; ?>" rel="next" class="btn btn-next">Next</a>
           <?php
        }
        ?>
        </div>
        <?php

}

/**
 * Google "Add as a preferred source" badge.
 *
 * Readers who mark the site as a preferred source see more of our content in
 * Top Stories, and our content can carry a "preferred" badge in AI Overviews
 * and AI Mode.
 *
 * Badge artwork is Google's official English asset, unmodified.
 *
 * @see https://developers.google.com/search/docs/appearance/preferred-sources
 *
 * @param string $classes Extra classes for the wrapper element.
 * @return string
 */
function cb_preferred_source_badge( $classes = 'mb-4' ) {

    $domain = 'expatriatehealthcare.com';
    $alt    = 'Add as a preferred source on Google';
    $base   = get_stylesheet_directory_uri() . '/img/google_preferred_source_badge_light_en';

    ob_start();
    ?>
    <div class="<?php echo esc_attr( trim( 'preferred-source ' . $classes ) ); ?>">
        <a href="https://www.google.com/preferences/source?q=<?php echo rawurlencode( $domain ); ?>"
           target="_blank"
           rel="noopener">
            <img src="<?php echo esc_url( $base . '.png' ); ?>"
                 srcset="<?php echo esc_url( $base . '.png' ); ?> 1x, <?php echo esc_url( $base . '@2x.png' ); ?> 2x"
                 width="338"
                 height="107"
                 style="width:169px;max-width:100%;height:auto"
                 alt="<?php echo esc_attr( $alt ); ?>"
                 loading="lazy"
                 decoding="async">
        </a>
    </div>
    <?php
    return ob_get_clean();
}

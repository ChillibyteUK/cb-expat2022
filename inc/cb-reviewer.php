<?php
/**
 * Expert reviewer box for single blog posts.
 *
 * Renders the "Expert reviewed by" panel under the byline, and adds a matching
 * schema.org reviewedBy property to Yoast's WebPage node so the markup says the
 * same thing the page says.
 *
 * Content is editable under Site-Wide Settings > Expert Reviewer. The defaults
 * below keep the panel working on an environment where those fields have not
 * been filled in yet.
 *
 * @see https://schema.org/reviewedBy
 */

defined( 'ABSPATH' ) || exit;

/**
 * Add the reviewer fields to the existing Site-Wide Settings options page.
 */
add_action( 'acf/init', function () {

    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'    => 'group_cb_expert_reviewer',
        'title'  => 'Expert Reviewer',
        'fields' => array(
            array(
                'key'          => 'field_cb_reviewer_name',
                'label'        => 'Name',
                'name'         => 'reviewer_name',
                'type'         => 'text',
                'instructions' => 'Name only. The job title belongs in the field below, not here.',
            ),
            array(
                'key'   => 'field_cb_reviewer_role',
                'label' => 'Job title',
                'name'  => 'reviewer_role',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_cb_reviewer_bio',
                'label' => 'Bio',
                'name'  => 'reviewer_bio',
                'type'  => 'textarea',
                'rows'  => 3,
            ),
            array(
                'key'           => 'field_cb_reviewer_photo',
                'label'         => 'Photo',
                'name'          => 'reviewer_photo',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'thumbnail',
                'instructions'  => 'Square, at least 200x200.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'options_page',
                    'operator' => '==',
                    'value'    => 'theme-general-settings',
                ),
            ),
        ),
    ) );
} );

/**
 * The reviewer's details: ACF values where set, theme defaults otherwise.
 *
 * @return array
 */
function cb_expert_reviewer() {

    $reviewer = array(
        'name'  => 'Lee Gerry',
        'role'  => 'Director, Expatriate Group',
        'bio'   => 'Lee has worked in international private medical insurance for over 30 years. A former expat himself, he helps shape the international health and travel insurance Expatriate Group provides for people living and working abroad.',
        'photo' => get_stylesheet_directory_uri() . '/img/lee-gerry.jpg',
    );

    if ( ! function_exists( 'get_field' ) ) {
        return $reviewer;
    }

    foreach ( array( 'name', 'role', 'bio' ) as $key ) {
        $value = get_field( "reviewer_{$key}", 'options' );
        if ( $value ) {
            $reviewer[ $key ] = $value;
        }
    }

    $photo = get_field( 'reviewer_photo', 'options' );
    if ( is_array( $photo ) && ! empty( $photo['url'] ) ) {
        $reviewer['photo'] = $photo['url'];
    }

    return $reviewer;
}

/**
 * The "Expert reviewed by" panel.
 *
 * @param string $classes Extra classes for the wrapper element.
 * @return string
 */
function cb_expert_reviewer_box( $classes = '' ) {

    $reviewer = cb_expert_reviewer();

    if ( empty( $reviewer['name'] ) ) {
        return '';
    }

    ob_start();
    ?>
    <div class="<?php echo esc_attr( trim( 'reviewer ' . $classes ) ); ?>">
        <?php if ( $reviewer['photo'] ) : ?>
            <img class="reviewer__avatar"
                 src="<?php echo esc_url( $reviewer['photo'] ); ?>"
                 width="200"
                 height="200"
                 alt=""
                 loading="lazy"
                 decoding="async">
        <?php endif; ?>
        <p class="reviewer__label">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                <path d="M12 2.5 4.5 5.5v6c0 4.5 3.1 8.6 7.5 10 4.4-1.4 7.5-5.5 7.5-10v-6L12 2.5Z"
                      stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="m8.8 11.9 2.2 2.2 4.2-4.2"
                      stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Expert reviewed by
        </p>
        <p class="reviewer__who">
            <span class="reviewer__name"><?php echo esc_html( $reviewer['name'] ); ?></span><?php
            if ( $reviewer['role'] ) : ?><span class="reviewer__sep"> &middot; </span><span class="reviewer__role"><?php echo esc_html( $reviewer['role'] ); ?></span><?php endif; ?>
        </p>
        <?php if ( $reviewer['bio'] ) : ?>
            <p class="reviewer__bio"><?php echo esc_html( $reviewer['bio'] ); ?></p>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Tell Yoast's WebPage node who reviewed the article.
 *
 * reviewedBy is a WebPage property, not a CreativeWork one, so it belongs here
 * rather than on the Article node. The visible panel and this markup are built
 * from the same data, so they cannot drift apart.
 */
add_filter( 'wpseo_schema_webpage', function ( $data ) {

    if ( ! is_singular( 'post' ) ) {
        return $data;
    }

    $reviewer = cb_expert_reviewer();

    if ( empty( $reviewer['name'] ) ) {
        return $data;
    }

    // Google asks for the name on its own, with the job title in jobTitle.
    $person = array(
        '@type' => 'Person',
        'name'  => $reviewer['name'],
    );

    if ( $reviewer['role'] ) {
        $person['jobTitle'] = $reviewer['role'];
    }

    if ( $reviewer['bio'] ) {
        $person['description'] = $reviewer['bio'];
    }

    if ( $reviewer['photo'] ) {
        $person['image'] = $reviewer['photo'];
    }

    $data['reviewedBy'] = $person;

    return $data;
} );

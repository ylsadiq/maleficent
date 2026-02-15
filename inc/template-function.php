<?php
function maleficent_header_logo(){
    $header_logo = get_theme_mod('header_logo', get_template_directory_uri() . '/assets/img/logo/logo-white.png');
?>
    <a href="<?php echo home_url('/'); ?>">
        <img src="<?php echo esc_url($header_logo); ?>" alt="<?php bloginfo('name'); ?>">
    </a>
<?php
}
function maleficent_footer_logo(){
    $footer_logo = get_theme_mod('footer_logo', get_template_directory_uri() . '/assets/img/logo/logo-white.png');
?>
    <a href="<?php echo home_url('/'); ?>">
        <img src="<?php echo esc_url($footer_logo); ?>" alt="<?php bloginfo('name'); ?>">
    </a>
<?php
}
function maleficent_footer_copyright(){
    $footer_copyright_text = get_theme_mod('footer_copyright_text', __('© Copyright 2024 | Alright reserved by Maleficent.', 'maleficent'));
?>
    <p><?php echo maleficent_custom_kses($footer_copyright_text); ?></p>
<?php
}
function maleficent_footer_social_url(){
    $header_facebook = get_theme_mod('footer_facebook_url', __('#', 'maleficent'));
    $header_twitter = get_theme_mod('footer_twitter_url', __('#', 'maleficent'));
    $header_linkedin = get_theme_mod('footer_linkedin_url', __('#', 'maleficent'));
?>
    <?php if (!empty($header_facebook)) : ?>
        <a href="<?php echo esc_url($header_facebook); ?>"><i class="fab fa-facebook-f"></i></a>
    <?php endif; ?>
    <?php if (!empty($header_twitter)) : ?>
        <a href="<?php echo esc_url($header_twitter); ?>"><i class="fab fa-twitter"></i></a>
    <?php endif; ?>
    <?php if (!empty($header_linkedin)) : ?>
        <a href="<?php echo esc_url($header_linkedin); ?>"><i class="fab fa-linkedin-in"></i></a>
    <?php endif; ?>

<?php
}


// Custome theme kses
function maleficent_custom_kses( $user_input_string ) {
$allowed_html = array(
    'a'      => array(
        'href'   => true, // Allows the 'href' attribute with any value
        'title'  => true, // Allows the 'title' attribute with any value
        'target' => true, // Example of adding another attribute
    ),
    'br'     => array(), // Allows the 'br' tag with no attributes
    'em'     => array(), // Allows the 'em' tag with no attributes
    'strong' => array(), // Allows the 'strong' tag with no attributes
    'div'    => array(   // Allows the 'div' tag with a specific class attribute
        'class' => true,
    ),
    'span'   => array( // Add span for breadcrumbs
            'class' => true,
        ),
);

$sanitized_content = wp_kses( $user_input_string, $allowed_html );

return $sanitized_content;
}

// Maleficent Pagination
function maleficent_pagination() {
    $page = paginate_links( array(
        'type'      => 'array',
        'mid_size'  => 2,
        'prev_text' => __( '<i class="fal fa-long-arrow-left"></i>', 'maleficent' ),
        'next_text' => __( '<i class="fal fa-long-arrow-right"></i>', 'maleficent' ),
    ) );
    if($page) {
        echo '<div class="tp-pagination mb-60"><ul>';
        foreach ( $page as $page ) {
            echo '<li>' . $page . '</li>';
        }
        echo '</ul></div>';
    }
}

function maleficent_tags() {
    $tags = get_the_tags();
// loop
        foreach ( $tags as $tag ) {
            ?>
            <a href="<?php echo get_tag_link( $tag->term_id ); ?>"><?php echo esc_html( $tag->name ); ?></a>
            <?php
            
        }

    
}
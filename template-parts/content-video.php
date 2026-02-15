<?php

$format_video = function_exists('get_field') ? get_field('post_format_url') : '';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('tp-postbox mb-60'); ?>>
    <div class="tp-postbox-thumb mb-35 position-relative br-20">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail(); ?>
        <?php endif; ?>
        
        <?php if (!empty($format_video)) : ?>
            <div class="tp-blog-video">
                <a class="popup-video" href="<?php echo esc_url($format_video); ?>"><i class="fal fa-play"></i></a>
            </div>
        <?php endif; ?>
    </div>
    <div class="tp-postbox-content">

        <?php get_template_part('template-parts/blog/meta'); ?>

        <h3 class="tp-postbox-title tp-fs-40 mb-30">
            <?php if (is_single()) : ?>
                <?php the_title(); ?>
            <?php else : ?>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            <?php endif; ?>
        </h3>

        <?php if (is_single()) : ?>
            <div class="tp-postbox-details">
                <?php the_content(); ?>
            </div>
        <?php else : ?>
            <?php get_template_part('template-parts/blog/button'); ?>
        <?php endif; ?>

    </div>
</article>
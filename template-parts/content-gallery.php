<?php
$format_gallery = function_exists('get_field') ? get_field('post_gallery') : [];
?>

<?php if (is_single()) : ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('tp-postbox mb-60'); ?>>
        <?php if (!empty($format_gallery)) : ?>
            <div class="tp-postbox-thumb mb-35 position-relative">
                <div class="swiper tp-blog-active">
                    <div class="swiper-wrapper">
                        <?php foreach ($format_gallery as $image) : ?>
                            <div class="swiper-slide br-20">
                                <img
                                    src="<?php echo esc_url($image['sizes']['large']); ?>"
                                    alt="<?php echo esc_attr($image['alt']); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tp-blog-slider-arrow">
                    <div class="tp-swiper-blog-button-prev tp-swiper-blog-button"><i class="flaticon-right-arrow"></i></div>
                    <div class="tp-swiper-blog-button-next tp-swiper-blog-button"><i class="flaticon-right-arrow"></i></div>
                </div>
            </div>
        <?php endif; ?>
        <div class="tp-postbox-content">

            <?php get_template_part('template-parts/blog/meta'); ?>

            <h3 class="tp-postbox-title tp-fs-40 mb-30">
                <?php the_title(); ?>
            </h3>
            <div class="tp-postbox-details">
                <p><?php the_content(); ?></p>
            </div>
        </div>
    </article>
    <div class="tp-postbox-tag-wrapper">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <?php if (has_tag()) : ?>
                    <div class="tp-postbox-tag">
                        <span><?php esc_html_e('Tags:', 'maleficent'); ?></span>
                        <?php maleficent_tags(); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-5">
                <div class="tp-postbox-social text-start text-md-end">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $post_url; ?>&t=<?php echo $post_title; ?>"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com/intent/tweet?text=<?php echo $post_title; ?>&url=<?php echo $post_url; ?>"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/?url=<?php echo $post_url; ?>"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $post_url; ?>&title=<?php echo $post_title; ?>"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
<?php else : ?>

    <article id="post-<?php the_ID(); ?>" <?php post_class('tp-postbox mb-60'); ?>>
        <?php if (!empty($format_gallery)) : ?>
            <div class="tp-postbox-thumb mb-35 position-relative">
                <div class="swiper tp-blog-active">
                    <div class="swiper-wrapper">
                        <?php foreach ($format_gallery as $image) : ?>
                            <div class="swiper-slide br-20">
                                <img
                                    src="<?php echo esc_url($image['sizes']['large']); ?>"
                                    alt="<?php echo esc_attr($image['alt']); ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="tp-blog-slider-arrow">
                    <div class="tp-swiper-blog-button-prev tp-swiper-blog-button"><i class="flaticon-right-arrow"></i></div>
                    <div class="tp-swiper-blog-button-next tp-swiper-blog-button"><i class="flaticon-right-arrow"></i></div>
                </div>
            </div>
        <div class="tp-postbox-content">

            <?php get_template_part('template-parts/blog/meta'); ?>

            <h3 class="tp-postbox-title tp-fs-40 mb-30">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <?php get_template_part('template-parts/blog/button'); ?>
        </div>
        <?php endif; ?>
    </article>
<?php endif; ?>
<?php get_header(); ?>

<section class="tp-page-area pt-130 pb-130">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <article id="post-<?php the_ID(); ?>"
                    <?php post_class('tp-postbox mb-60'); ?>>
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                            <?php the_content(); get_post_format(); ?>
                        <?php endwhile;
                    else : ?>
                        <p><?php _e('Sorry, No Page To Display.'); ?></p>
                    <?php endif; ?>
                </article>
            </div>
        </div>
    </div>
</section>



<?php get_footer();

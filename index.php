<?php get_header(); ?>

<section class="tp-blogpost-area pt-130 pb-130">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8">
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                            <?php get_template_part('template-parts/content', get_post_format()); ?>

                        <?php endwhile;
                    else : ?>
                        <p><?php esc_html_e('Sorry, No posts To Display.'); ?></p>
                    <?php endif; ?>

                    <?php maleficent_pagination(); ?>
            </div>
            <div class="col-xl-4 col-lg-4 blog-sidebar">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>



<?php get_footer();

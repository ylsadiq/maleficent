<?php get_header(); ?>

<section class="tp-blogpost-area post-details pt-130 pb-130">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8">

                <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/content', get_post_format());
                        ?>
                        <div class="row border-top pt-30 mt-30">
                            <div class="col-xl-6">
                                <h3><?php previous_post_link('%link', '<span class="tp-prev-btn">Previous</span><i class="fas fa-long-arrow-alt-left fa-xs"></i> %title'); ?></h3>
                            </div>
                            <div class="col-xl-6">
                                <h3><?php next_post_link('%link', '<span class="tp-next-btn">Next</span><i class="fas fa-long-arrow-alt-right fa-xs"></i> %title'); ?></h3>
                            </div>
                        </div>
                        <?php
                        if (comments_open() || get_comments_number()) : ?>
                            <div class="row">
                                <?php
                                comments_template();
                                ?>
                            </div>
                        <?php
                        endif; ?>

                <?php endwhile;
                endif; ?>
            </div>
            <div class="col-xl-4 col-lg-4">
                <?php get_sidebar(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
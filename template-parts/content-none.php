                <article class="tp-postbox mb-60">
                    <?php if(has_post_thumbnail() ) : ?>
                    <div class="tp-postbox-thumb mb-35 br-20">
                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail(); ?></a>
                    </div>
                    <?php endif; ?>
                    <div class="tp-postbox-content">
                        
                       <?php get_template_part('template-parts/blog/meta'); ?>

                        <h3 class="tp-postbox-title tp-fs-40 mb-30"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        
                        <?php get_template_part('template-parts/blog/button'); ?>

                    </div>
                </article>
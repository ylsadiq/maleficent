<div class="tp-postbox-meta mb-15">

    <span>
        <i class="fal fa-user"></i>
        <?php the_author(); ?>
    </span>

    <span>
        <i class="fal fa-calendar-alt"></i>
        <?php echo get_the_date('d M. Y'); ?>
    </span>

    <?php if ( has_tag() ) : ?>
        <span>
            <i class="fal fa-certificate"></i>
            <?php the_tags('', ', ', ''); ?>
        </span>
    <?php endif; ?>

</div>

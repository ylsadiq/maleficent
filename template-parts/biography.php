<?php
// Get the post author ID
$author_id = get_the_author_meta('ID');
// Get the author's avatar
$author_avatar =  150;
// Get the author's name
$author_name = get_the_author_meta('display_name');
// Get the author's bio/description
$author_bio = get_the_author_meta('description');

$facebook_url = get_the_author_meta('facebook_url');
$twitter_url = get_the_author_meta('twitter_url');
$instagram_url = get_the_author_meta('instagram_url');
$linkedin_url = get_the_author_meta('linkedin_url');
$github_url = get_the_author_meta('github_url');

?>
    <div class="col-lg-7">
        <?php echo get_avatar(get_the_author_meta('user_email'), $author_avatar, '', '', ['class' => 'media-object img-circle']); ?>
    </div>
    <div class="col-lg-5">
        <h4 class="text-justify"><?php echo esc_html($author_name); ?></h4>
        <p class="text-justify"><?php echo esc_html($author_bio); ?></p>
        <div class="tp-postbox-social text-start text-md-end">
            <?php if (!empty($facebook_url)) : ?>
                <a target="_blank" href="<?php echo esc_url($facebook_url); ?>"><i class="fab fa-facebook-f"></i></a>
            <?php endif; ?>
            <?php if (!empty($x_url)) : ?>
            <a href="<?php echo esc_url($x_url); ?>"><i class="fab fa-twitter"></i></a>
            <?php endif; ?>
            <?php if (!empty($instagram_url)) : ?>
            <a href="<?php echo esc_url($instagram_url); ?>"><i class="fab fa-instagram"></i></a>
            <?php endif; ?>
            <?php if (!empty($linkedin_url)) : ?>
            <a href="<?php echo esc_url($linkedin_url); ?>"><i class="fab fa-linkedin-in"></i></a>
            <?php endif; ?>
             <?php if (!empty($github_url)) : ?>
            <a href="<?php echo esc_url($github_url); ?>"><i class="fab fa-github"></i></a>
            <?php endif; ?>
        </div>
    </div>
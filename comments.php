<?php
/**
 * Comments template
 */

if (post_password_required()) {
    return;
}

if (!comments_open() && !have_comments()) {
    return;
}

$comment_count = get_comments_number();
$comment_count_display = str_pad((string) $comment_count, 2, '0', STR_PAD_LEFT);
?>

<div id="comments" class="tp-postbox-comments-area">

    <div class="tp-postbox-comments-wrapper">
        <div class="tp-section-title-wrapper mb-30 mt-30">
            <h2 class="tp-section-title mb-20 tp-fs-40">
                <?php
                printf(
                    esc_html__('Comments (%s)', 'maleficent'),
                    esc_html($comment_count_display)
                );
                ?>
            </h2>
        </div>

        <?php if (have_comments()) : ?>
            <div class="tp-postbox-comments">
                <ul>
                    <?php
                    wp_list_comments(
                        array(
                            'style'      => 'ul',
                            'short_ping' => true,
                            'callback'   => 'maleficent_comment_item',
                        )
                    );
                    ?>
                </ul>
            </div>

            <?php
            the_comments_pagination(
                array(
                    'prev_text' => esc_html__('Previous', 'maleficent'),
                    'next_text' => esc_html__('Next', 'maleficent'),
                )
            );
            ?>
        <?php endif; ?>
    </div>

    <?php if (comments_open()) : ?>
        <div class="contact-form-box mb-50">
            <div class="tp-section-title-wrapper mb-30 mt-30">
                <h2 class="tp-section-title mb-20 tp-fs-40">
                    <?php esc_html_e('Leave a reply', 'maleficent'); ?>
                </h2>
            </div>

            <?php
            $commenter = wp_get_current_commenter();
            $req       = get_option('require_name_email');

            // Build fields - FIXED: Properly close all divs
            $fields = array(
                'author' => '<div class="row"><div class="col-md-12 mb-30"><input type="text" id="author" name="author" placeholder="' . esc_attr__('Full Name*', 'maleficent') . '" value="' . esc_attr($commenter['comment_author']) . '" ' . ($req ? 'required' : '') . '></div>',
                'email'  => '<div class="col-md-6 mb-30"><input type="email" id="email" name="email" placeholder="' . esc_attr__('Email Here*', 'maleficent') . '" value="' . esc_attr($commenter['comment_author_email']) . '" ' . ($req ? 'required' : '') . '></div>',
                'url'    => '<div class="col-md-6 mb-30"><input type="url" id="url" name="url" placeholder="' . esc_attr__('Website *', 'maleficent') . '" value="' . esc_attr($commenter['comment_author_url']) . '"></div></div>',
            );

            $form_args = array(
                'fields'        => $fields,
                'comment_field' => '<div class="row"><div class="col-md-12 mb-45"><textarea id="comment" name="comment" cols="30" rows="10" placeholder="' . esc_attr__('Comments*', 'maleficent') . '" required></textarea></div></div>',
                'submit_button' => '<div class="col-12">
                                        <button type="submit" class="tp-btn">
                                            <span class="tp-btn-wrap">
                                                <span class="tp-btn-y-1">' . esc_html__('Post Comment', 'maleficent') . '</span>
                                                <span class="tp-btn-y-2">' . esc_html__('Post Comment', 'maleficent') . '</span>
                                            </span>
                                            <i></i>
                                        </button>
                                    </div>',
                'submit_field'  => '<div class="row">%1$s %2$s</div>',
                'title_reply'   => '',
                'class_form'    => '',
                'format'        => 'html5',
            );

            comment_form($form_args);
            ?>
        </div>
    <?php endif; ?>

</div>

<?php
/**
 * Custom comment list item matching theme markup.
 */
function maleficent_comment_item($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;

    if ('pingback' === $comment->comment_type || 'trackback' === $comment->comment_type) {
        ?>
        <li class="pingback">
            <p><?php esc_html_e('Pingback:', 'maleficent'); ?> <?php comment_author_link(); ?></p>
        </li>
        <?php
        return;
    }

    $is_child = (0 !== (int) $comment->comment_parent);
    ?>
    <li <?php comment_class($is_child ? 'children' : ''); ?> id="comment-<?php comment_ID(); ?>">
        <div class="tp-postbox-comments-thumb br-5">
            <?php echo get_avatar($comment, 70); ?>
        </div>
        <div class="tp-postbox-comments-text">
            <h5 class="tp-postbox-comments-author"><?php comment_author(); ?></h5>
            <span>
                <?php
                echo esc_html(get_comment_date('d M Y'));
                echo ' ';
                esc_html_e('at', 'maleficent');
                echo ' ';
                echo esc_html(get_comment_time('h:ia'));
                ?>
            </span>
            <?php comment_text(); ?>
                <?php
                comment_reply_link(
                    array_merge(
                        $args,
                        array(
                            'depth'      => $depth,
                            'max_depth'  => $args['max_depth'],
                            'reply_text' => '<i class="fal fa-reply-all"></i> ' . esc_html__('Reply', 'maleficent'),
                        )
                    )
                );
                ?>
        </div>
    <?php
}
?>
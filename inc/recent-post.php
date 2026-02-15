<?php
/**
 * Custom Widgets for Maleficent Theme
 * File: inc/widgets/recent-post.php
 * 
 * This file contains:
 * - Search Widget (Custom)
 * - Recent Posts Widget (Custom with ASC/DESC sorting)
 * - Template Functions for Categories (to style default WordPress widget)
 * - Template Functions for Tag Cloud (to style default WordPress widget)
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ========================================
 * 1. CUSTOM SEARCH WIDGET
 * ========================================
 */
class Maleficent_Search_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'maleficent_search_widget',
            __('Maleficent Search', 'maleficent'),
            array(
                'description' => __('Custom search widget for blog sidebar', 'maleficent'),
                'classname' => 'maleficent-search-widget',
            )
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Search here', 'maleficent');
        $placeholder = !empty($instance['placeholder']) ? $instance['placeholder'] : __('Search keywords', 'maleficent');
        
        echo $args['before_widget'];
        
        if (!empty($title)) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }
        ?>
        <form class="tp-blog-form position-relative" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <input type="text" name="s" placeholder="<?php echo esc_attr($placeholder); ?>" value="<?php echo get_search_query(); ?>">
            <button type="submit"><i class="far fa-arrow-right"></i></button>
        </form>
        <?php
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Search here', 'maleficent');
        $placeholder = !empty($instance['placeholder']) ? $instance['placeholder'] : __('Search keywords', 'maleficent');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_html_e('Title:', 'maleficent'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('placeholder')); ?>">
                <?php esc_html_e('Placeholder Text:', 'maleficent'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('placeholder')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('placeholder')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($placeholder); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['placeholder'] = (!empty($new_instance['placeholder'])) ? sanitize_text_field($new_instance['placeholder']) : '';
        return $instance;
    }
}

/**
 * ========================================
 * 2. CUSTOM RECENT POSTS WIDGET (with ASC/DESC sorting)
 * ========================================
 */
class Maleficent_Recent_Posts_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'maleficent_recent_posts_widget',
            __('Maleficent Recent Posts', 'maleficent'),
            array(
                'description' => __('Display recent posts with thumbnail and date', 'maleficent'),
                'classname' => 'maleficent-recent-posts-widget',
            )
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recent Posts', 'maleficent');
        $number = !empty($instance['number']) ? absint($instance['number']) : 3;
        $show_date = isset($instance['show_date']) ? $instance['show_date'] : true;
        $show_thumbnail = isset($instance['show_thumbnail']) ? $instance['show_thumbnail'] : true;
        $orderby = !empty($instance['orderby']) ? $instance['orderby'] : 'date';
        $order = !empty($instance['order']) ? $instance['order'] : 'DESC';
        
        echo $args['before_widget'];
        
        if (!empty($title)) {
            echo $args['before_title'] . esc_html($title) . $args['after_title'];
        }
        
        $recent_posts = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => $number,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
            'orderby' => $orderby,
            'order' => $order,
        ));
        
        if ($recent_posts->have_posts()) : ?>
            <div class="tp-blog-sidebar-post">
                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                    <div class="tp-blog-sidebar-post-item">
                        <?php if ($show_thumbnail && has_post_thumbnail()) : ?>
                            <div class="tp-blog-sidebar-post-thumb mb-20">
                                <a href="<?php the_permalink(); ?>" class="br-5">
                                    <?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="tp-blog-sidebar-post-content">
                            <?php if ($show_date) : ?>
                                <div class="tp-postbox-meta mb-15">
                                    <span>
                                        <a href="<?php the_permalink(); ?>">
                                            <i class="fal fa-calendar-alt"></i> 
                                            <?php echo get_the_date('d M. Y'); ?>
                                        </a>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <h5 class="tp-blog-sidebar-post-title tp-fs-20">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h5>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php
        endif;
        wp_reset_postdata();
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recent Posts', 'maleficent');
        $number = !empty($instance['number']) ? absint($instance['number']) : 3;
        $show_date = isset($instance['show_date']) ? (bool) $instance['show_date'] : true;
        $show_thumbnail = isset($instance['show_thumbnail']) ? (bool) $instance['show_thumbnail'] : true;
        $orderby = !empty($instance['orderby']) ? $instance['orderby'] : 'date';
        $order = !empty($instance['order']) ? $instance['order'] : 'DESC';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_html_e('Title:', 'maleficent'); ?>
            </label>
            <input class="widefat" 
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>" 
                   type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>">
                <?php esc_html_e('Number of posts to show:', 'maleficent'); ?>
            </label>
            <input class="tiny-text" 
                   id="<?php echo esc_attr($this->get_field_id('number')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('number')); ?>" 
                   type="number" 
                   step="1" 
                   min="1" 
                   value="<?php echo esc_attr($number); ?>" 
                   size="3">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('orderby')); ?>">
                <?php esc_html_e('Order By:', 'maleficent'); ?>
            </label>
            <select class="widefat" 
                    id="<?php echo esc_attr($this->get_field_id('orderby')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('orderby')); ?>">
                <option value="date" <?php selected($orderby, 'date'); ?>><?php esc_html_e('Date', 'maleficent'); ?></option>
                <option value="title" <?php selected($orderby, 'title'); ?>><?php esc_html_e('Title', 'maleficent'); ?></option>
                <option value="comment_count" <?php selected($orderby, 'comment_count'); ?>><?php esc_html_e('Comment Count', 'maleficent'); ?></option>
                <option value="rand" <?php selected($orderby, 'rand'); ?>><?php esc_html_e('Random', 'maleficent'); ?></option>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('order')); ?>">
                <?php esc_html_e('Sort Order:', 'maleficent'); ?>
            </label>
            <select class="widefat" 
                    id="<?php echo esc_attr($this->get_field_id('order')); ?>" 
                    name="<?php echo esc_attr($this->get_field_name('order')); ?>">
                <option value="DESC" <?php selected($order, 'DESC'); ?>><?php esc_html_e('Descending (Newest First)', 'maleficent'); ?></option>
                <option value="ASC" <?php selected($order, 'ASC'); ?>><?php esc_html_e('Ascending (Oldest First)', 'maleficent'); ?></option>
            </select>
        </p>
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_thumbnail); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_thumbnail')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_thumbnail')); ?>">
                <?php esc_html_e('Display post thumbnail?', 'maleficent'); ?>
            </label>
        </p>
        <p>
            <input class="checkbox" 
                   type="checkbox" 
                   <?php checked($show_date); ?> 
                   id="<?php echo esc_attr($this->get_field_id('show_date')); ?>" 
                   name="<?php echo esc_attr($this->get_field_name('show_date')); ?>">
            <label for="<?php echo esc_attr($this->get_field_id('show_date')); ?>">
                <?php esc_html_e('Display post date?', 'maleficent'); ?>
            </label>
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['number'] = (!empty($new_instance['number'])) ? absint($new_instance['number']) : 3;
        $instance['orderby'] = (!empty($new_instance['orderby'])) ? sanitize_text_field($new_instance['orderby']) : 'date';
        $instance['order'] = (!empty($new_instance['order'])) ? sanitize_text_field($new_instance['order']) : 'DESC';
        $instance['show_date'] = isset($new_instance['show_date']) ? (bool) $new_instance['show_date'] : false;
        $instance['show_thumbnail'] = isset($new_instance['show_thumbnail']) ? (bool) $new_instance['show_thumbnail'] : false;
        return $instance;
    }
}

/**
 * ========================================
 * 3. FILTER DEFAULT CATEGORIES WIDGET OUTPUT
 * ========================================
 * This applies your custom markup to the default WordPress Categories widget
 * Use the default "Categories" widget from Appearance > Widgets
 */

// Filter the categories widget to match your markup
add_filter('wp_list_categories', 'maleficent_custom_categories_widget', 10, 2);
function maleficent_custom_categories_widget($output, $args) {
    // Only apply to widgets (not other category lists)
    if (isset($args['title_li']) && empty($args['title_li'])) {
        // Wrap the output in your custom markup
        $output = '<div class="tp-blog-sidebar-cat"><ul>' . $output . '</ul></div>';
    }
    return $output;
}

// Add custom class to category widget
add_filter('widget_categories_args', 'maleficent_category_widget_args');
function maleficent_category_widget_args($cat_args) {
    $cat_args['title_li'] = '';
    return $cat_args;
}

/**
 * ========================================
 * 4. FILTER DEFAULT TAG CLOUD WIDGET OUTPUT
 * ========================================
 * This applies your custom markup to the default WordPress Tag Cloud widget
 * Use the default "Tag Cloud" widget from Appearance > Widgets
 */

// Filter the tag cloud widget to match your markup
add_filter('wp_tag_cloud', 'maleficent_custom_tag_cloud_widget', 10, 2);
function maleficent_custom_tag_cloud_widget($return, $args) {
    // Wrap in your custom tagcloud div
    $return = '<div class="tagcloud">' . $return . '</div>';
    return $return;
}

// Customize tag cloud settings
add_filter('widget_tag_cloud_args', 'maleficent_tag_cloud_widget_args');
function maleficent_tag_cloud_widget_args($args) {
    $args['largest'] = 15; // Same font size for all tags
    $args['smallest'] = 15; // Same font size for all tags
    $args['unit'] = 'px';
    $args['number'] = 20; // Default number of tags
    return $args;
}
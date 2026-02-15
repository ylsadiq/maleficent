<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Classic – Theme and envelope </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/img/logo/favicon.png">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php echo get_template_part( 'template-parts/header/header-1'); ?>

<?php do_action( 'maleficent_header_before' ); ?>
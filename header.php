<?php global $options;?><!DOCTYPE html>
<html lang="en">
    
<head>
 <meta charset="utf-8">
  <meta name="keywords" content="considerate capital">
  <meta name="author" content="josh man">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

	    <!--bootstrap core css-->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/bootstrap.min.css">
    <!-- Material Design Bootstrap -->
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/main.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js" integrity="sha512-0bEtK0USNd96MnO4XhH8jhv3nyRF0eK87pJke6pkYf3cM0uDIhNJy9ltuzqgypoIFXw3JSuiy04tVk4AjpZdZw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!--font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
	<script src="<?php echo get_template_directory_uri(); ?>/js/jquery-3.4.1.min.js"></script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page-id="<?php echo esc_attr(get_the_ID()); ?>">
<!-- TOPBAR-SEC -->
<?php $options = get_option('theme_settings'); ?>
<?php if (empty($options['hide_topbar'])) : ?>
<div class="top-bar">
    <div class="container">
        <div class="row">
<!--             <div class="col-md-6">
                <div class="top-bar-inner">
                    
                </div>
            </div> -->
            <div class="col-md-12">
                <div class="top-bar-outer">
                    <a href="<?php echo get_option('theme_settings')['topbar_url'];?>" rel="noopener noreferrer" target="_blank"><?php echo get_option('theme_settings')['topbar_title'];?></a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<!-- HEADER -SEC -->
<header class="headerWrap">
    <div class="container">
        <nav class="navbar navbar-expand-lg  bg-transparent my-nav px-0">
             <a class="navbar-brand" href="<?php echo get_site_url(); ?>">
                <div class="logo">
                <img src="<?php echo esc_url( wp_get_attachment_url( get_theme_mod( 'custom_logo' ) ), 'full' );?>" alt="logo" width= "220" height="43">
                </div>
            </a>
          
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsenavbar" aria-label="navbar-button">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse " id="collapsenavbar">
                <ul class="navbar-nav ml-auto align-items-center">
                    <?php wp_nav_menu( array('theme_location' => 'header-menu', 'container' => 'ul', 'items_wrap' => '%3$s' ) ); ?>
                    <li class="nav-item">
                        <a class="nav-link lets-chats-btn" href="<?php echo get_site_url(); ?>/contact-us/">CONTACT US</a>

                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>


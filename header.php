<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="">
	<link href='https://fonts.googleapis.com/css?family=Roboto+Slab:400,300,700' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700' rel='stylesheet' type='text/css'>
<style>
body.logged-in .navbar-fixed-top {
    top: 100px !important;
}
</style>
<?php wp_head(); ?>


</head>
<body class="<?php body_class(); ?>">


<header class="navbar-fixed-top">
	<div class="container">
    	<div class="row">
        	<div class="header_top">
        		<div class="col-md-2">
            		<div class="logo_img">
						<a href="#"><?php the_custom_logo()?></a>
					</div>
				</div>


 <div class="collapse navbar-collapse" id="navbar">
                                        <?php
                                        wp_nav_menu(array(
                                        'theme_location' => 'primary',
                                        'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                                        'menu_class' => 'nav navbar-nav',
                                        'menu_id' => '',
                                        'depth' => 1

                                        ));
                                        ?>
     									<ul class="nav navbar-nav">
                                </ul>



                               		</div>


			  </div>
			</div>
		</div>
</header>
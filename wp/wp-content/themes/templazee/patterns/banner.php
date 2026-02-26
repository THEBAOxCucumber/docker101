<?php
/**
 * Title: Banner
 * Slug: templazee/banner
 * Categories: templazee
 */
?>

<!-- wp:cover {"useFeaturedImage":true,"customOverlayColor":"#0c0828","isUserOverlayColor":true,"focalPoint":{"x":0,"y":0.01},"minHeight":600,"minHeightUnit":"px","align":"full","style":{"spacing":{"padding":{"top":"100px","bottom":"100px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-white-color has-text-color has-link-color" style="padding-top:100px;padding-bottom:100px;min-height:600px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#0c0828"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"20px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<p class="has-text-align-center has-white-color has-text-color has-link-color" style="font-size:20px;font-style:normal;font-weight:700"><?php echo esc_html__( '', 'templazee' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"45px"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<h2 class="wp-block-heading has-text-align-center has-white-color has-text-color has-link-color" style="font-size:45px"><strong><?php echo esc_html__( 'Lets start a journey', 'templazee' ); ?></strong></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"padding":{"top":"9px","bottom":"20px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="padding-top:9px;padding-bottom:20px"><!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<p class="has-text-align-center has-white-color has-text-color has-link-color"><?php echo esc_html__( 'Lorem Ipsum has been the industrys standard dummy text ever since the 1500s<br>when an unknown printer took a galley of type and scrambled', 'templazee' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"border":{"width":"0px","style":"none"},"typography":{"fontSize":"16px"},"spacing":{"padding":{"left":"30px","right":"30px","top":"14px","bottom":"14px"}},"color":{"background":"#2a2a60"}}} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background has-custom-font-size wp-element-button" href="#" style="border-style:none;border-width:0px;background-color:#2a2a60;padding-top:14px;padding-right:30px;padding-bottom:14px;padding-left:30px;font-size:16px"><?php echo esc_html__( 'Quick Start', 'templazee' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"textColor":"white","className":"is-style-outline","style":{"border":{"width":"1px"},"typography":{"fontSize":"16px"},"spacing":{"padding":{"left":"30px","right":"30px","top":"14px","bottom":"14px"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"borderColor":"white"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-white-color has-text-color has-link-color has-border-color has-white-border-color has-custom-font-size wp-element-button" href="#" style="border-width:1px;padding-top:14px;padding-right:30px;padding-bottom:14px;padding-left:30px;font-size:16px"><?php echo esc_html__( 'Learn More', 'templazee' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div></div>
<!-- /wp:cover -->
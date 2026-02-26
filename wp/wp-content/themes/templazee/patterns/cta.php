<?php
/**
 * Title: CTA
 * Slug: templazee/cta
 * Categories: templazee
 */
?>

<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri() ); ?>/assets/uploads/eight.jpg","hasParallax":true,"dimRatio":60,"customOverlayColor":"#1e1e1e","isUserOverlayColor":true,"contentPosition":"center center","align":"center","layout":{"type":"constrained"}} -->
<div class="wp-block-cover aligncenter has-parallax"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#1e1e1e"></span><div class="wp-block-cover__image-background has-parallax" style="background-position:50% 50%;background-image:url(<?php echo esc_url( get_theme_file_uri() ); ?>/assets/uploads/eight.jpg)"></div><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"align":"left","placeholder":"Write title…","style":{"typography":{"fontSize":"20px","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white"} -->
<p class="has-text-align-left has-white-color has-text-color has-link-color" style="font-size:20px;font-style:normal;font-weight:600"><strong>Join Us</strong></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"fontSize":"30px"}}} -->
<h2 class="wp-block-heading" style="font-size:30px"><strong><?php echo esc_html__( '25% Off Hurry Up', 'templazee' ); ?></strong></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"spacing":{"padding":{"bottom":"20px"}}}} -->
<p style="padding-bottom:20px"><?php echo esc_html__( 'Lorem Ipsum has been the industrys standard dummy text ever since the 1500s', 'templazee' );?> <br> <?php echo esc_html__( 'when an unknown printer took a galley of type and scrambled', 'templazee' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"primary","style":{"typography":{"fontSize":"18px"},"spacing":{"padding":{"left":"25px","right":"25px","top":"14px","bottom":"14px"}}}} -->
<div class="wp-block-button has-custom-font-size" style="font-size:18px"><a href="#" class="wp-block-button__link has-primary-background-color has-background wp-element-button" style="padding-top:14px;padding-right:25px;padding-bottom:14px;padding-left:25px"><?php echo esc_html__( 'Join Now', 'templazee' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
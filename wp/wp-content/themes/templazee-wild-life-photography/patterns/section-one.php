<?php
/**
 * Title: Section One
 * Slug: templazee-wild-life-photography/section-one
 * Categories: templazee-wild-life-photography
 */
?>

<!-- wp:group {"className":"first-section","style":{"spacing":{"padding":{"top":"30px","bottom":"200px"}},"color":{"background":"#000000"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group first-section has-background" style="background-color:#000000;padding-top:30px;padding-bottom:200px"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"fontSize":"70px"}}} -->
<h2 class="wp-block-heading" style="font-size:70px"><strong><?php echo esc_html__( 'Wild Life', 'templazee-wild-life-photography' ); ?></strong></h2>
<!-- /wp:heading -->

<!-- wp:heading {"style":{"typography":{"fontSize":"70px"}}} -->
<h2 class="wp-block-heading" style="font-size:70px"><?php echo esc_html__( 'PhotoGrapy', 'templazee-wild-life-photography' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><strong><?php echo esc_html__( 'Lorem Ipsum', 'templazee-wild-life-photography' ); ?></strong>&nbsp;<?php echo esc_html__( 'is simply dummy text', 'templazee-wild-life-photography' ); ?> <br><?php echo esc_html__( 'of the printing and typesetting', 'templazee-wild-life-photography' ); ?><br> <?php echo esc_html__( 'industry Lorem Ipsum', 'templazee-wild-life-photography' ); ?> <br></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"40px"}}}} -->
<div class="wp-block-buttons" style="margin-top:40px"><!-- wp:button {"style":{"color":{"background":"#ffffff00"},"border":{"width":"2px"},"spacing":{"padding":{"left":"30px","right":"30px","top":"10px","bottom":"10px"}}},"borderColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background has-border-color has-white-border-color wp-element-button" style="border-width:2px;background-color:#ffffff00;padding-top:10px;padding-right:30px;padding-bottom:10px;padding-left:30px"><?php echo esc_html__( 'Learn More', 'templazee-wild-life-photography' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"className":"before-img","style":{"color":{"background":"#e2e2b6"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group before-img has-background" style="background-color:#e2e2b6"></div>
<!-- /wp:group -->

<!-- wp:group {"className":"after-img","style":{"color":{"background":"#e2e2b6"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group after-img has-background" style="background-color:#e2e2b6"></div>
<!-- /wp:group -->

<!-- wp:image {"id":9,"width":"350px","aspectRatio":"3/4","scale":"cover","sizeSlug":"large","linkDestination":"none","align":"center"} -->
<figure class="wp-block-image aligncenter size-large is-resized"><img src="<?php echo esc_url( get_theme_file_uri() ); ?>/assets/uploads/one.jpg" alt="" class="wp-image-9" style="aspect-ratio:3/4;object-fit:cover;width:350px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
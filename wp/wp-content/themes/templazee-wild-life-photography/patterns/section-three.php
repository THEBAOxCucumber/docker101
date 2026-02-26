<?php
/**
 * Title: Section Three
 * Slug: templazee-wild-life-photography/section-three
 * Categories: templazee-wild-life-photography
 */
?>

<!-- wp:group {"className":"third-section","style":{"spacing":{"padding":{"top":"40px","bottom":"140px"}}},"backgroundColor":"black","layout":{"type":"constrained"}} -->
<div class="wp-block-group third-section has-black-background-color has-background" style="padding-top:40px;padding-bottom:140px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"60px"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"center","width":"40%","style":{"spacing":{"padding":{"top":"10%"}}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-top:10%;flex-basis:40%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"25px"}}} -->
<p style="font-size:25px"><?php echo esc_html__( 'Capturing the essence of life through my lens, turning fleeting moments into timeless memories you’ll cherish forever.', 'templazee-wild-life-photography' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"style":{"color":{"background":"#ffffff00"},"border":{"width":"2px"},"spacing":{"padding":{"left":"30px","right":"30px","top":"10px","bottom":"10px"}}},"borderColor":"white"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-background has-border-color has-white-border-color wp-element-button" style="border-width:2px;background-color:#ffffff00;padding-top:10px;padding-right:30px;padding-bottom:10px;padding-left:30px"><?php echo esc_html__( 'Learn More', 'templazee-wild-life-photography' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%"><!-- wp:group {"className":"before-image","style":{"color":{"background":"#e2e2b6"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group before-image has-background" style="background-color:#e2e2b6"></div>
<!-- /wp:group -->

<!-- wp:image {"id":24,"scale":"cover","sizeSlug":"large","linkDestination":"none","align":"center"} -->
<figure class="wp-block-image aligncenter size-large"><img src="<?php echo esc_url( get_theme_file_uri() ); ?>/assets/uploads/four.jpg" alt="" class="wp-image-24" style="object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
<?php
 /**
  * Title: Blog Section
  * Slug: fse-sports-arena/blog-section
  */
?>

<!-- wp:group {"align":"full","className":"wp-block-section blog-sec","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"inherit":true,"type":"constrained","contentSize":"90%"}} -->
<div class="wp-block-group alignfull wp-block-section blog-sec" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"water-mark-box","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group water-mark-box" style="margin-top:0;margin-bottom:0"><!-- wp:heading {"textAlign":"center","className":"water-mark","style":{"elements":{"link":{"color":{"text":"var:preset|color|watermark-color"}}},"typography":{"fontStyle":"normal","fontWeight":"700","fontSize":"77px"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"watermark-color","fontFamily":"oswald"} -->
<h2 class="wp-block-heading has-text-align-center water-mark has-watermark-color-color has-text-color has-link-color has-oswald-font-family" style="margin-top:0;margin-bottom:0;font-size:77px;font-style:normal;font-weight:700"><?php esc_html_e('LATEST NEWS','fse-sports-arena'); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"water-mark-box-inner","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group water-mark-box-inner" style="margin-top:0;margin-bottom:0"><!-- wp:heading {"textAlign":"center","level":3,"className":"water-1-head","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"24px","fontStyle":"normal","fontWeight":"900","lineHeight":"0.9"},"spacing":{"margin":{"right":"0","left":"0","top":"0","bottom":"0"}}},"textColor":"primary"} -->
<h3 class="wp-block-heading has-text-align-center water-1-head has-primary-color has-text-color has-link-color" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;font-size:24px;font-style:normal;font-weight:900;line-height:0.9"><?php esc_html_e('OUR BLOG','fse-sports-arena'); ?></h3>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":13,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[],"format":[]}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image /-->

<!-- wp:group {"className":"homeblog-meta","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group homeblog-meta" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:post-author-name {"style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"border":{"radius":"5px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"typography":{"fontSize":"14px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"600"}},"backgroundColor":"secondary","textColor":"background"} /-->

<!-- wp:group {"className":"homeblog-date-box","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"5px"}},"backgroundColor":"secondary","layout":{"type":"default"}} -->
<div class="wp-block-group homeblog-date-box has-secondary-background-color has-background" style="border-radius:5px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-date {"textAlign":"center","format":"j","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600"}},"textColor":"background"} /-->

<!-- wp:post-date {"textAlign":"center","format":"M","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600","textTransform":"capitalize"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"background"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"homeblog-text","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|30"}},"border":{"radius":"20px"}},"backgroundColor":"background","layout":{"type":"default"}} -->
<div class="wp-block-group homeblog-text has-background-background-color has-background" style="border-radius:20px;margin-top:var(--wp--preset--spacing--30);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-title {"textAlign":"center","style":{"typography":{"fontSize":"17px","fontStyle":"normal","fontWeight":"700"}}} /-->

<!-- wp:post-excerpt {"textAlign":"center","excerptLength":35,"style":{"typography":{"fontSize":"14px"},"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"0"}}}} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:spacer {"height":"41px"} -->
<div style="height:41px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer --></div>
<!-- /wp:group -->
<?php

$percentage                 = get_field( 'percentage' );
$color                      = get_field( 'bar-color' );

// ancora html
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = esc_attr( $block['anchor'] );
}

// function get_template_directory_uri() {
// 	$template         = str_replace( '%2F', '/', rawurlencode( get_template() ) );
// 	$theme_root_uri   = get_theme_root_uri( $template );
// 	$template_dir_uri = "$theme_root_uri/$template";

// 	return apply_filters( 'template_directory_uri', $template_dir_uri, $template, $theme_root_uri );
// }
?>

<div id="<?php echo $anchor ?>" class="progress-bar">
    <span class="number"><?= $percentage?><small>%</small></span>
    <span>
    </span>
</div>
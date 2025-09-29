<?php

$bio               = get_field( 'bio' );
$name              = get_field( 'name' );
$role              = get_field( 'role' );
$pfpimage          = get_field( 'pfpimage' );
$social_link1      = get_field( 'social_link1' );
$social_link2      = get_field( 'social_link2' );
$social_link3      = get_field( 'social_link3' );
$website           = get_field( 'website' );

// ancora html
$anchor = '';
if ( ! empty( $block['anchor'] ) ) {
    $anchor = esc_attr( $block['anchor'] );
}

// Classi CSS
$class_name = 'personal-card';
if ( ! empty( $block['className'] ) ) {
    $class_name .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
    $class_name .= ' align' . $block['align'];
}
if ( $background_color || $text_color ) {
    $class_name .= ' has-custom-acf-color';
}

// Gestione dei colori impostati da Backoffice
$styles = array(
    'background-color: ' . $background_color,
    'color: ' . $text_color
);
$style  = implode( '; ', $styles );

?>

<div id="<?php echo $anchor ?>" class="<?php echo $class_name ?>">
    <?php if ( $image ) : ?>
        <figure class="personal-card__image">
            <?php echo wp_get_attachment_image( 
                    $image['ID'],
                    'full',
                    '',
                    array( 
                        'alt' => $image['alt'],
                        'class' => 'personal-card__img'
                    ) 
                ); 
            ?>
        </figure>
    <?php endif; ?>

    <?php if ( $name ) : ?>
        <h3 class="personal-card__name"><?php echo esc_html( $name ); ?></h3>
    <?php endif; ?>

    <?php if ( $role ) : ?>
        <div class="personal-card__role">
            <span><?php echo esc_html( $role ); ?></span>
        </div>
    <?php endif; ?>

    <?php if ( $bio ) : ?>
        <div class="personal-card__bio">
            <p><?php echo esc_html( $bio ); ?></p>
        </div>
    <?php endif; ?>

    <ul class="personal-card__socials">
        <li>
            <a href="<?php echo esc_url( $social_1 ); ?>" class="icon-instagram"></a>
        </li>
        <li>
            <a href="<?php echo esc_url( $social_2 ); ?>" class="icon-facebook"></a>
        </li>
        <li>
            <a href="<?php echo esc_url( $social_3 ); ?>" class="icon-linkedin-squared"></a>
        </li>
        <li>
            <a href="<?php echo esc_url( $website ); ?>" class="icon-globe"></a>
        </li>
    </ul>
</div>

<!-- <div <?php echo esc_attr( $anchor ); ?>class="<?php echo esc_attr( $class_name ); ?>" style="<?php echo esc_attr( $style ); ?>">
    <div class="testimonial__col">
        <blockquote class="testimonial__blockquote">
            <?php echo esc_html( $quote ); ?>

            <?php if ( !empty($quote_attribution) ) : ?>
                <?php echo wp_kses_post( $quote_attribution ); ?>
            <?php endif; ?>
        </blockquote>
    </div>

    <?php if ( $image ) : ?>
        <div class="testimonial__col">
            <figure class="testimonial__image">
                <?php echo wp_get_attachment_image(
                    $image['ID'],
                    'full',
                    '',
                    array( 'class' => 'testimonial__img' ) ); ?>
            </figure>
        </div>
    <?php endif; ?>
</div>

<div class="pfpimage">
        <figure class="pfp">
            <?php echo wp_get_attachment_image(
                    $image['ID'],
                    'full',
                    '',
                    array('alt' => $image[alt], 'class' => 'testimonial__img' ) ); ?>
        </figure>
    </div>
    <div class="name">
        
    </div>
    <div class="role">
        
    </div>
    <div class="bio">
        
    </div>
    <div class="social_link1">
        
    </div>
    <div class="social_link2">
        
    </div>
    <div class="social_link3">
        
    </div>
    <div class="website">
        
    </div> -->

    <!--
    <?php echo esc_html($bio); ?>
    <?php echo esc_url($social_link1); ?>
    dentro <a href="    ">
        fontello per icone
        -->
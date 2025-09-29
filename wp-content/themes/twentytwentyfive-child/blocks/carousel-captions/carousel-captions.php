<?php

    // ancora html
    $anchor = '';
    if ( ! empty( $block['anchor'] ) ) {
        $anchor = esc_attr( $block['anchor'] );
    }

    $class_name = 'carousel-captions';
    if ( ! empty( $block['className'] ) ) {
        $class_name .= ' ' . $block['className'];
    }

?>
    
    <div id="<?php echo $anchor ?>" class="<?php echo $class_name ?>">
        <?php if( have_rows('carousel-repeater') ): ?>
            <?php while( have_rows('carousel-repeater') ): the_row();
            $image = get_sub_field('carousel-repeater_img');
            $txt = get_sub_field('carousel-repeater_txt');
                ?>
                <div>
                    <?= wp_get_attachment_image ( $image['ID'], 'full' ); ?>
                    <p><?= $txt; ?></p>
                </div>
            <?php endwhile; ?>
            <?php endif ?>
    </div>
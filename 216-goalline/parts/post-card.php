<?php
defined('ABSPATH') || exit;
$gl_cat = get_the_category();
?>
<article <?php post_class('gl-piece'); ?>>
    <a class="gl-piece-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gl_first = !isset($GLOBALS['gl_card_n']) && ($GLOBALS['gl_card_n'] = 1);
            the_post_thumbnail('gl-module', $gl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gl-piece-ph">' . gl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gl-piece-bulk">
        <?php if ($gl_cat) : ?><a class="gl-piece-kind" href="<?php echo esc_url(get_category_link($gl_cat[0])); ?>"><?php echo esc_html($gl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gl-piece-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

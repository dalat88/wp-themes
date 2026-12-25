<?php
defined('ABSPATH') || exit;
$goli_cat = get_the_category();
?>
<article <?php post_class('goli-essay'); ?>>
    <a class="goli-essay-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $goli_first = !isset($GLOBALS['goli_card_n']) && ($GLOBALS['goli_card_n'] = 1);
            the_post_thumbnail('goli-block', $goli_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="goli-essay-ph">' . goli_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="goli-essay-content">
        <?php if ($goli_cat) : ?><a class="goli-essay-classbox" href="<?php echo esc_url(get_category_link($goli_cat[0])); ?>"><?php echo esc_html($goli_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="goli-essay-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

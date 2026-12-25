<?php
defined('ABSPATH') || exit;
$gohu_cat = get_the_category();
?>
<article <?php post_class('gohu-essay'); ?>>
    <a class="gohu-essay-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gohu_first = !isset($GLOBALS['gohu_card_n']) && ($GLOBALS['gohu_card_n'] = 1);
            the_post_thumbnail('gohu-unit', $gohu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gohu-essay-ph">' . gohu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gohu-essay-content">
        <?php if ($gohu_cat) : ?><a class="gohu-essay-category" href="<?php echo esc_url(get_category_link($gohu_cat[0])); ?>"><?php echo esc_html($gohu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gohu-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

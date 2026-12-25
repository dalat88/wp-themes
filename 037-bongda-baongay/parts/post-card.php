<?php
defined('ABSPATH') || exit;
$bzba_cat = get_the_category();
?>
<article <?php post_class('bzba-essay'); ?>>
    <a class="bzba-essay-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzba_first = !isset($GLOBALS['bzba_card_n']) && ($GLOBALS['bzba_card_n'] = 1);
            the_post_thumbnail('bzba-module', $bzba_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzba-essay-ph">' . bzba_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzba-essay-core">
        <?php if ($bzba_cat) : ?><a class="bzba-essay-classbox" href="<?php echo esc_url(get_category_link($bzba_cat[0])); ?>"><?php echo esc_html($bzba_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzba-essay-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

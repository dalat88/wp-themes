<?php
defined('ABSPATH') || exit;
$kbh_cat = get_the_category();
?>
<article <?php post_class('kbh-piece'); ?>>
    <a class="kbh-piece-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kbh_first = !isset($GLOBALS['kbh_card_n']) && ($GLOBALS['kbh_card_n'] = 1);
            the_post_thumbnail('kbh-module', $kbh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kbh-piece-ph">' . kbh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kbh-piece-middle">
        <?php if ($kbh_cat) : ?><a class="kbh-piece-section" href="<?php echo esc_url(get_category_link($kbh_cat[0])); ?>"><?php echo esc_html($kbh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kbh-piece-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

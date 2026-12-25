<?php
defined('ABSPATH') || exit;
$kbl_cat = get_the_category();
?>
<article <?php post_class('kbl-writing'); ?>>
    <a class="kbl-writing-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kbl_first = !isset($GLOBALS['kbl_card_n']) && ($GLOBALS['kbl_card_n'] = 1);
            the_post_thumbnail('kbl-tray', $kbl_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kbl-writing-ph">' . kbl_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kbl-writing-core">
        <?php if ($kbl_cat) : ?><a class="kbl-writing-kind" href="<?php echo esc_url(get_category_link($kbl_cat[0])); ?>"><?php echo esc_html($kbl_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kbl-writing-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

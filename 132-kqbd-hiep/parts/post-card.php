<?php
defined('ABSPATH') || exit;
$kzhi_cat = get_the_category();
?>
<article <?php post_class('kzhi-record'); ?>>
    <a class="kzhi-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzhi_first = !isset($GLOBALS['kzhi_card_n']) && ($GLOBALS['kzhi_card_n'] = 1);
            the_post_thumbnail('kzhi-pane', $kzhi_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzhi-record-ph">' . kzhi_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzhi-record-core">
        <?php if ($kzhi_cat) : ?><a class="kzhi-record-classbox" href="<?php echo esc_url(get_category_link($kzhi_cat[0])); ?>"><?php echo esc_html($kzhi_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzhi-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

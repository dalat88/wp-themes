<?php
defined('ABSPATH') || exit;
$kqb_cat = get_the_category();
?>
<article <?php post_class('kqb-record'); ?>>
    <a class="kqb-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kqb_first = !isset($GLOBALS['kqb_card_n']) && ($GLOBALS['kqb_card_n'] = 1);
            the_post_thumbnail('kqb-shelf', $kqb_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kqb-record-ph">' . kqb_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kqb-record-content">
        <?php if ($kqb_cat) : ?><a class="kqb-record-classbox" href="<?php echo esc_url(get_category_link($kqb_cat[0])); ?>"><?php echo esc_html($kqb_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kqb-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

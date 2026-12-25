<?php
defined('ABSPATH') || exit;
$kzlu_cat = get_the_category();
?>
<article <?php post_class('kzlu-record'); ?>>
    <a class="kzlu-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kzlu_first = !isset($GLOBALS['kzlu_card_n']) && ($GLOBALS['kzlu_card_n'] = 1);
            the_post_thumbnail('kzlu-sheet', $kzlu_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kzlu-record-ph">' . kzlu_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kzlu-record-bulk">
        <?php if ($kzlu_cat) : ?><a class="kzlu-record-genre" href="<?php echo esc_url(get_category_link($kzlu_cat[0])); ?>"><?php echo esc_html($kzlu_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kzlu-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

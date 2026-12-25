<?php
defined('ABSPATH') || exit;
$bzke_cat = get_the_category();
?>
<article <?php post_class('bzke-record'); ?>>
    <a class="bzke-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzke_first = !isset($GLOBALS['bzke_card_n']) && ($GLOBALS['bzke_card_n'] = 1);
            the_post_thumbnail('bzke-section', $bzke_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzke-record-ph">' . bzke_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzke-record-bulk">
        <?php if ($bzke_cat) : ?><a class="bzke-record-genre" href="<?php echo esc_url(get_category_link($bzke_cat[0])); ?>"><?php echo esc_html($bzke_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzke-record-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

<?php
defined('ABSPATH') || exit;
$bzvo_cat = get_the_category();
?>
<article <?php post_class('bzvo-record'); ?>>
    <a class="bzvo-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bzvo_first = !isset($GLOBALS['bzvo_card_n']) && ($GLOBALS['bzvo_card_n'] = 1);
            the_post_thumbnail('bzvo-sheet', $bzvo_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bzvo-record-ph">' . bzvo_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bzvo-record-inner">
        <?php if ($bzvo_cat) : ?><a class="bzvo-record-genre" href="<?php echo esc_url(get_category_link($bzvo_cat[0])); ?>"><?php echo esc_html($bzvo_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bzvo-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

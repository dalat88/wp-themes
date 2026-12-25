<?php
defined('ABSPATH') || exit;
$gomx_cat = get_the_category();
?>
<article <?php post_class('gomx-record'); ?>>
    <a class="gomx-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $gomx_first = !isset($GLOBALS['gomx_card_n']) && ($GLOBALS['gomx_card_n'] = 1);
            the_post_thumbnail('gomx-sheet', $gomx_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="gomx-record-ph">' . gomx_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="gomx-record-inner">
        <?php if ($gomx_cat) : ?><a class="gomx-record-section" href="<?php echo esc_url(get_category_link($gomx_cat[0])); ?>"><?php echo esc_html($gomx_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="gomx-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

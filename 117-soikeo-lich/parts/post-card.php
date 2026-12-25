<?php
defined('ABSPATH') || exit;
$skli_cat = get_the_category();
?>
<article <?php post_class('skli-record'); ?>>
    <a class="skli-record-thumbnail" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $skli_first = !isset($GLOBALS['skli_card_n']) && ($GLOBALS['skli_card_n'] = 1);
            the_post_thumbnail('skli-tray', $skli_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="skli-record-ph">' . skli_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="skli-record-core">
        <?php if ($skli_cat) : ?><a class="skli-record-category" href="<?php echo esc_url(get_category_link($skli_cat[0])); ?>"><?php echo esc_html($skli_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="skli-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

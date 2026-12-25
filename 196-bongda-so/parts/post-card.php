<?php
defined('ABSPATH') || exit;
$bdso_cat = get_the_category();
?>
<article <?php post_class('bdso-record'); ?>>
    <a class="bdso-record-miniature" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $bdso_first = !isset($GLOBALS['bdso_card_n']) && ($GLOBALS['bdso_card_n'] = 1);
            the_post_thumbnail('bdso-section', $bdso_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="bdso-record-ph">' . bdso_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="bdso-record-content">
        <?php if ($bdso_cat) : ?><a class="bdso-record-classbox" href="<?php echo esc_url(get_category_link($bdso_cat[0])); ?>"><?php echo esc_html($bdso_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="bdso-record-headtext"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

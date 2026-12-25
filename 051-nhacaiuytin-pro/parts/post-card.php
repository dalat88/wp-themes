<?php
defined('ABSPATH') || exit;
$ncp_cat = get_the_category();
?>
<article <?php post_class('ncp-record'); ?>>
    <a class="ncp-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ncp_first = !isset($GLOBALS['ncp_card_n']) && ($GLOBALS['ncp_card_n'] = 1);
            the_post_thumbnail('ncp-pane', $ncp_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ncp-record-ph">' . ncp_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ncp-record-inner">
        <?php if ($ncp_cat) : ?><a class="ncp-record-classbox" href="<?php echo esc_url(get_category_link($ncp_cat[0])); ?>"><?php echo esc_html($ncp_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ncp-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

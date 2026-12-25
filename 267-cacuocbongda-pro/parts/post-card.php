<?php
defined('ABSPATH') || exit;
$ccp_cat = get_the_category();
?>
<article <?php post_class('ccp-piece'); ?>>
    <a class="ccp-piece-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $ccp_first = !isset($GLOBALS['ccp_card_n']) && ($GLOBALS['ccp_card_n'] = 1);
            the_post_thumbnail('ccp-section', $ccp_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="ccp-piece-ph">' . ccp_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="ccp-piece-content">
        <?php if ($ccp_cat) : ?><a class="ccp-piece-category" href="<?php echo esc_url(get_category_link($ccp_cat[0])); ?>"><?php echo esc_html($ccp_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="ccp-piece-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

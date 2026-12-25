<?php
defined('ABSPATH') || exit;
$kql_cat = get_the_category();
?>
<article <?php post_class('kql-record'); ?>>
    <a class="kql-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $kql_first = !isset($GLOBALS['kql_card_n']) && ($GLOBALS['kql_card_n'] = 1);
            the_post_thumbnail('kql-slab', $kql_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="kql-record-ph">' . kql_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="kql-record-middle">
        <?php if ($kql_cat) : ?><a class="kql-record-classbox" href="<?php echo esc_url(get_category_link($kql_cat[0])); ?>"><?php echo esc_html($kql_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="kql-record-topic"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

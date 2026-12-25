<?php
defined('ABSPATH') || exit;
$utts_cat = get_the_category();
?>
<article <?php post_class('utts-record'); ?>>
    <a class="utts-record-smallpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $utts_first = !isset($GLOBALS['utts_card_n']) && ($GLOBALS['utts_card_n'] = 1);
            the_post_thumbnail('utts-slab', $utts_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="utts-record-ph">' . utts_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="utts-record-core">
        <?php if ($utts_cat) : ?><a class="utts-record-genre" href="<?php echo esc_url(get_category_link($utts_cat[0])); ?>"><?php echo esc_html($utts_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="utts-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

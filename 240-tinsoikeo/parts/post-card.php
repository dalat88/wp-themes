<?php
defined('ABSPATH') || exit;
$tsk_cat = get_the_category();
?>
<article <?php post_class('tsk-writing'); ?>>
    <a class="tsk-writing-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tsk_first = !isset($GLOBALS['tsk_card_n']) && ($GLOBALS['tsk_card_n'] = 1);
            the_post_thumbnail('tsk-bay', $tsk_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tsk-writing-ph">' . tsk_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tsk-writing-content">
        <?php if ($tsk_cat) : ?><a class="tsk-writing-classbox" href="<?php echo esc_url(get_category_link($tsk_cat[0])); ?>"><?php echo esc_html($tsk_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tsk-writing-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

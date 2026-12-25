<?php
defined('ABSPATH') || exit;
$tln_cat = get_the_category();
?>
<article <?php post_class('tln-record'); ?>>
    <a class="tln-record-picmini" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tln_first = !isset($GLOBALS['tln_card_n']) && ($GLOBALS['tln_card_n'] = 1);
            the_post_thumbnail('tln-tray', $tln_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tln-record-ph">' . tln_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tln-record-content">
        <?php if ($tln_cat) : ?><a class="tln-record-category" href="<?php echo esc_url(get_category_link($tln_cat[0])); ?>"><?php echo esc_html($tln_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tln-record-caption"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

<?php
defined('ABSPATH') || exit;
$tsh_cat = get_the_category();
?>
<article <?php post_class('tsh-essay'); ?>>
    <a class="tsh-essay-thumbpic" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
        <?php if (has_post_thumbnail()) {
            $tsh_first = !isset($GLOBALS['tsh_card_n']) && ($GLOBALS['tsh_card_n'] = 1);
            the_post_thumbnail('tsh-compartment', $tsh_first
                ? array('loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'sync', 'alt' => get_the_title())
                : array('loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title()));
        } else {
            echo '<span class="tsh-essay-ph">' . tsh_icon('ball') . '</span>';
        } ?>
    </a>
    <div class="tsh-essay-bulk">
        <?php if ($tsh_cat) : ?><a class="tsh-essay-topic" href="<?php echo esc_url(get_category_link($tsh_cat[0])); ?>"><?php echo esc_html($tsh_cat[0]->name); ?></a><?php endif; ?>
        <h3 class="tsh-essay-subject"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM)); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
    </div>
</article>

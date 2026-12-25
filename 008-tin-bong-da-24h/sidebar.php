<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s141_posts(7), fn ($p) => $p['id'] !== $here), 0, 5);
?>
<aside class="s141-flank" aria-label="Tin khác">
    <?php
    echo s141_section('Tin khác trong bàn', s141_post_grid($more, 's141-pieces-slim'));
    dynamic_sidebar('s141-flank');
    ?>
</aside>

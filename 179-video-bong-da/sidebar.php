<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s150_posts(5), fn ($p) => $p['id'] !== $here), 0, 4);
?>
<aside class="s150-nextup" aria-label="Chiếu tiếp theo">
    <h2>Chiếu tiếp theo</h2>
    <?php
    echo s150_post_grid($more);
    dynamic_sidebar('s150-flank');
    ?>
</aside>

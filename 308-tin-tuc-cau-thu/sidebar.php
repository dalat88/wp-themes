<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s149_posts(5), fn ($p) => $p['id'] !== $here), 0, 4);
?>
<aside class="s149-reserves" aria-label="Vào thay">
    <h2>Vào thay</h2>
    <?php
    echo s149_post_grid($more);
    dynamic_sidebar('s149-edge');
    ?>
</aside>

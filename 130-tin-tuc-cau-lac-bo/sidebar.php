<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s148_posts(5), fn ($p) => $p['id'] !== $here), 0, 4);
?>
<aside class="s148-corkside" aria-label="Ghim cạnh bài này">
    <h2>Ghim cạnh bài này</h2>
    <?php
    echo s148_post_grid($more);
    dynamic_sidebar('s148-edge');
    ?>
</aside>

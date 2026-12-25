<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s142_posts(5), fn ($p) => $p['id'] !== $here), 0, 4);
?>
<aside class="s142-ahead" aria-label="Bài cùng số báo">
    <h2>Cùng số báo này</h2>
    <?php
    echo s142_post_grid($more, 's142-ahead-row');
    dynamic_sidebar('s142-lateral');
    ?>
</aside>

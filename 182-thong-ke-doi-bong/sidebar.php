<?php
defined('ABSPATH') || exit;
?>
<aside class="s128-wing" aria-label="Cột phụ">
    <?php
    echo s128_section('Đọc tiếp', s128_post_grid(s128_posts(5, '', 1), 's128-pieces-slim'));
    dynamic_sidebar('s128-wing');
    ?>
</aside>

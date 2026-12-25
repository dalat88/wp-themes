<?php
defined('ABSPATH') || exit;
?>
<aside class="s191-wing" aria-label="Cột phụ">
    <?php
    echo s191_section('Đọc tiếp', s191_post_grid(s191_posts(5, '', 1), 's191-pieces-slim'));
    dynamic_sidebar('s191-wing');
    ?>
</aside>

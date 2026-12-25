<?php
defined('ABSPATH') || exit;
?>
<aside class="s132-wing" aria-label="Cột phụ">
    <?php
    echo s132_section('Đọc tiếp', s132_post_grid(s132_posts(5, '', 1), 's132-pieces-slim'));
    dynamic_sidebar('s132-wing');
    ?>
</aside>

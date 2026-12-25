<?php
defined('ABSPATH') || exit;
?>
<aside class="s165-flank" aria-label="Cột phụ">
    <?php
    echo s165_section('Đọc tiếp', s165_post_grid(s165_posts(5, '', 1), 's165-pieces-slim'));
    dynamic_sidebar('s165-flank');
    ?>
</aside>

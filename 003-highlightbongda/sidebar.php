<?php
defined('ABSPATH') || exit;
?>
<aside class="s244-edge" aria-label="Cột phụ">
    <?php
    echo s244_section('Đọc tiếp', s244_post_grid(s244_posts(5, '', 1), 's244-postlist-slim'));
    dynamic_sidebar('s244-edge');
    ?>
</aside>

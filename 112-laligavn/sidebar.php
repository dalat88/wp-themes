<?php
defined('ABSPATH') || exit;
?>
<aside class="s264-lateral" aria-label="Cột phụ">
    <?php
    echo s264_section('Đọc tiếp', s264_post_grid(s264_posts(5, '', 1), 's264-pieces-slim'));
    dynamic_sidebar('s264-lateral');
    ?>
</aside>

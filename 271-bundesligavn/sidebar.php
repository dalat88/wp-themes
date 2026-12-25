<?php
defined('ABSPATH') || exit;
?>
<aside class="s266-lateral" aria-label="Cột phụ">
    <?php
    echo s266_section('Đọc tiếp', s266_post_grid(s266_posts(5, '', 1), 's266-writings-slim'));
    dynamic_sidebar('s266-lateral');
    ?>
</aside>

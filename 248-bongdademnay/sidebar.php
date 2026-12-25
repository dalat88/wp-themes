<?php
defined('ABSPATH') || exit;
?>
<aside class="s214-lateral" aria-label="Cột phụ">
    <?php
    echo s214_section('Đọc tiếp', s214_post_grid(s214_posts(5, '', 1), 's214-writings-slim'));
    dynamic_sidebar('s214-lateral');
    ?>
</aside>

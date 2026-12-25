<?php
defined('ABSPATH') || exit;
?>
<aside class="s152-lateral" aria-label="Cột phụ">
    <?php
    echo s152_section('Đọc tiếp', s152_post_grid(s152_posts(5, '', 1), 's152-pieces-slim'));
    dynamic_sidebar('s152-lateral');
    ?>
</aside>

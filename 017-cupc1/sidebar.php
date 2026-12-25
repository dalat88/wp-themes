<?php
defined('ABSPATH') || exit;
?>
<aside class="s262-lateral" aria-label="Cột phụ">
    <?php
    echo s262_section('Đọc tiếp', s262_post_grid(s262_posts(5, '', 1), 's262-articles-slim'));
    dynamic_sidebar('s262-lateral');
    ?>
</aside>

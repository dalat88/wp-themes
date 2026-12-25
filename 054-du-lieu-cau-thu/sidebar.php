<?php
defined('ABSPATH') || exit;
?>
<aside class="s195-lateral" aria-label="Cột phụ">
    <?php
    echo s195_section('Đọc tiếp', s195_post_grid(s195_posts(5, '', 1), 's195-articles-slim'));
    dynamic_sidebar('s195-lateral');
    ?>
</aside>

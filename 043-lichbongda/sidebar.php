<?php
defined('ABSPATH') || exit;
?>
<aside class="s211-beside" aria-label="Cột phụ">
    <?php
    echo s211_section('Đọc tiếp', s211_post_grid(s211_posts(5, '', 1), 's211-articles-slim'));
    dynamic_sidebar('s211-beside');
    ?>
</aside>

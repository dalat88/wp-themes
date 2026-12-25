<?php
defined('ABSPATH') || exit;
?>
<aside class="s247-beside" aria-label="Cột phụ">
    <?php
    echo s247_section('Đọc tiếp', s247_post_grid(s247_posts(5, '', 1), 's247-newslist-slim'));
    dynamic_sidebar('s247-beside');
    ?>
</aside>

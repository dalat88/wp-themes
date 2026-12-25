<?php
defined('ABSPATH') || exit;
?>
<aside class="s156-sidepart" aria-label="Cột phụ">
    <?php
    echo s156_section('Đọc tiếp', s156_post_grid(s156_posts(5, '', 1), 's156-postlist-slim'));
    dynamic_sidebar('s156-sidepart');
    ?>
</aside>

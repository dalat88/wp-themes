<?php
defined('ABSPATH') || exit;
?>
<aside class="s167-sidepart" aria-label="Cột phụ">
    <?php
    echo s167_section('Đọc tiếp', s167_post_grid(s167_posts(5, '', 1), 's167-stories-slim'));
    dynamic_sidebar('s167-sidepart');
    ?>
</aside>

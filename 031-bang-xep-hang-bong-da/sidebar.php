<?php
defined('ABSPATH') || exit;
?>
<aside class="s121-sidepart" aria-label="Cột phụ">
    <?php
    echo s121_section('Đọc tiếp', s121_post_grid(s121_posts(5, '', 1), 's121-stories-slim'));
    dynamic_sidebar('s121-sidepart');
    ?>
</aside>

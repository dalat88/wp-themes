<?php
defined('ABSPATH') || exit;
?>
<aside class="s229-sidepart" aria-label="Cột phụ">
    <?php
    echo s229_section('Đọc tiếp', s229_post_grid(s229_posts(5, '', 1), 's229-pieces-slim'));
    dynamic_sidebar('s229-sidepart');
    ?>
</aside>

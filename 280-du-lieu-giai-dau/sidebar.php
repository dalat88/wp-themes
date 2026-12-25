<?php
defined('ABSPATH') || exit;
?>
<aside class="s194-sidepart" aria-label="Cột phụ">
    <?php
    echo s194_section('Đọc tiếp', s194_post_grid(s194_posts(5, '', 1), 's194-newslist-slim'));
    dynamic_sidebar('s194-sidepart');
    ?>
</aside>

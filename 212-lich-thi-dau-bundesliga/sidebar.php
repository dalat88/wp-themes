<?php
defined('ABSPATH') || exit;
?>
<aside class="s119-sidepart" aria-label="Cột phụ">
    <?php
    echo s119_section('Đọc tiếp', s119_post_grid(s119_posts(5, '', 1), 's119-newslist-slim'));
    dynamic_sidebar('s119-sidepart');
    ?>
</aside>

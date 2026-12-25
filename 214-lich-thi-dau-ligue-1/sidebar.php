<?php
defined('ABSPATH') || exit;
?>
<aside class="s120-sidepart" aria-label="Cột phụ">
    <?php
    echo s120_section('Đọc tiếp', s120_post_grid(s120_posts(5, '', 1), 's120-articles-slim'));
    dynamic_sidebar('s120-sidepart');
    ?>
</aside>

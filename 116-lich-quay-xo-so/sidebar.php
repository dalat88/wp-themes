<?php
defined('ABSPATH') || exit;
?>
<aside class="s168-flank" aria-label="Cột phụ">
    <?php
    echo s168_section('Đọc tiếp', s168_post_grid(s168_posts(5, '', 1), 's168-newslist-slim'));
    dynamic_sidebar('s168-flank');
    ?>
</aside>

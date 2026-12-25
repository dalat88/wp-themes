<?php
defined('ABSPATH') || exit;
?>
<aside class="s110-flank" aria-label="Cột phụ">
    <?php
    echo s110_section('Đọc tiếp', s110_post_grid(s110_posts(5, '', 1), 's110-newslist-slim'));
    dynamic_sidebar('s110-flank');
    ?>
</aside>

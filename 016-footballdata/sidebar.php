<?php
defined('ABSPATH') || exit;
?>
<aside class="s290-flank" aria-label="Cột phụ">
    <?php
    echo s290_section('Đọc tiếp', s290_post_grid(s290_posts(5, '', 1), 's290-articles-slim'));
    dynamic_sidebar('s290-flank');
    ?>
</aside>

<?php
defined('ABSPATH') || exit;
?>
<aside class="s180-flank" aria-label="Cột phụ">
    <?php
    echo s180_section('Đọc tiếp', s180_post_grid(s180_posts(5, '', 1), 's180-articles-slim'));
    dynamic_sidebar('s180-flank');
    ?>
</aside>

<?php
defined('ABSPATH') || exit;
?>
<aside class="s300-flank" aria-label="Cột phụ">
    <?php
    echo s300_section('Đọc tiếp', s300_post_grid(s300_posts(5, '', 1), 's300-articles-slim'));
    dynamic_sidebar('s300-flank');
    ?>
</aside>

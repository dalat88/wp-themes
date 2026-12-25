<?php
defined('ABSPATH') || exit;
?>
<aside class="s162-flank" aria-label="Cột phụ">
    <?php
    echo s162_section('Đọc tiếp', s162_post_grid(s162_posts(5, '', 1), 's162-articles-slim'));
    dynamic_sidebar('s162-flank');
    ?>
</aside>

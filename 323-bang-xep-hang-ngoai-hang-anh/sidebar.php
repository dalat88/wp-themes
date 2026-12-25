<?php
defined('ABSPATH') || exit;
?>
<aside class="s122-flank" aria-label="Cột phụ">
    <?php
    echo s122_section('Đọc tiếp', s122_post_grid(s122_posts(5, '', 1), 's122-articles-slim'));
    dynamic_sidebar('s122-flank');
    ?>
</aside>

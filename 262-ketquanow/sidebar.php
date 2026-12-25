<?php
defined('ABSPATH') || exit;
?>
<aside class="s205-flank" aria-label="Cột phụ">
    <?php
    echo s205_section('Đọc tiếp', s205_post_grid(s205_posts(5, '', 1), 's205-articles-slim'));
    dynamic_sidebar('s205-flank');
    ?>
</aside>

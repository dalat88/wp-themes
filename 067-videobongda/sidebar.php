<?php
defined('ABSPATH') || exit;
?>
<aside class="s245-flank" aria-label="Cột phụ">
    <?php
    echo s245_section('Đọc tiếp', s245_post_grid(s245_posts(5, '', 1), 's245-articles-slim'));
    dynamic_sidebar('s245-flank');
    ?>
</aside>

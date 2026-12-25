<?php
defined('ABSPATH') || exit;
?>
<aside class="s115-flank" aria-label="Cột phụ">
    <?php
    echo s115_section('Đọc tiếp', s115_post_grid(s115_posts(5, '', 1), 's115-articles-slim'));
    dynamic_sidebar('s115-flank');
    ?>
</aside>

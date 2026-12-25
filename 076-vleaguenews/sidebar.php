<?php
defined('ABSPATH') || exit;
?>
<aside class="s294-flank" aria-label="Cột phụ">
    <?php
    echo s294_section('Đọc tiếp', s294_post_grid(s294_posts(5, '', 1), 's294-articles-slim'));
    dynamic_sidebar('s294-flank');
    ?>
</aside>

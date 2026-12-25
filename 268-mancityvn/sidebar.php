<?php
defined('ABSPATH') || exit;
?>
<aside class="s274-flank" aria-label="Cột phụ">
    <?php
    echo s274_section('Đọc tiếp', s274_post_grid(s274_posts(5, '', 1), 's274-newslist-slim'));
    dynamic_sidebar('s274-flank');
    ?>
</aside>

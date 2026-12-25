<?php
defined('ABSPATH') || exit;
?>
<aside class="s285-flank" aria-label="Cột phụ">
    <?php
    echo s285_section('Đọc tiếp', s285_post_grid(s285_posts(5, '', 1), 's285-articles-slim'));
    dynamic_sidebar('s285-flank');
    ?>
</aside>

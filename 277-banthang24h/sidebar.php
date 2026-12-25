<?php
defined('ABSPATH') || exit;
?>
<aside class="s246-flank" aria-label="Cột phụ">
    <?php
    echo s246_section('Đọc tiếp', s246_post_grid(s246_posts(5, '', 1), 's246-newslist-slim'));
    dynamic_sidebar('s246-flank');
    ?>
</aside>

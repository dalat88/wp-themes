<?php
defined('ABSPATH') || exit;
?>
<aside class="s268-flank" aria-label="Cột phụ">
    <?php
    echo s268_section('Đọc tiếp', s268_post_grid(s268_posts(5, '', 1), 's268-postlist-slim'));
    dynamic_sidebar('s268-flank');
    ?>
</aside>

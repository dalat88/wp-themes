<?php
defined('ABSPATH') || exit;
?>
<aside class="s239-flank" aria-label="Cột phụ">
    <?php
    echo s239_section('Đọc tiếp', s239_post_grid(s239_posts(5, '', 1), 's239-articles-slim'));
    dynamic_sidebar('s239-flank');
    ?>
</aside>

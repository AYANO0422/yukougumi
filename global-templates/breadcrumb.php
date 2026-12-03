<nav class="breadcrumb_area">
    <ol>
        <li><a href="<?php echo home_url('/'); ?>">TOP</a></li>

        <?php
        $ancestors = array_reverse(get_post_ancestors(get_the_ID()));

        foreach ($ancestors as $ancestor) :
        ?>
            <li>
                <a href="<?php echo get_permalink($ancestor); ?>">
                    <?php echo get_the_title($ancestor); ?>
                </a>
            </li>
        <?php endforeach; ?>

        <li class="current">
            <?php the_title(); ?>
        </li>
    </ol>
</nav>
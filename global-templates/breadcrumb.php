<nav class="breadcrumb_area">
    <ol>
        <li>
            <a href="<?php echo esc_url(home_url('/')); ?>">TOP</a>
        </li>

        <?php if (is_post_type_archive('works')) : ?>

            <!-- 施工実績一覧 -->
            <li class="current">施工実績</li>

        <?php elseif (is_singular('works')) : ?>

            <!-- 施工実績詳細 -->
            <li>
                <a href="<?php echo esc_url(get_post_type_archive_link('works')); ?>">
                    施工実績
                </a>
            </li>
            <li class="current">
                <?php the_title(); ?>
            </li>

        <?php elseif (is_post_type_archive('news')) : ?>

            <!-- お知らせ一覧 -->
            <li class="current">お知らせ</li>

        <?php elseif (is_singular('news')) : ?>

            <!-- お知らせ詳細 -->
            <li>
                <a href="<?php echo esc_url(get_post_type_archive_link('news')); ?>">
                    お知らせ
                </a>
            </li>
            <li class="current">
                <?php the_title(); ?>
            </li>

        <?php elseif (is_post_type_archive('blog')) : ?>

            <!-- ブログ一覧 -->
            <li class="current">ブログ</li>

        <?php elseif (is_singular('blog')) : ?>

            <!-- ブログ詳細 -->
            <li>
                <a href="<?php echo esc_url(get_post_type_archive_link('blog')); ?>">
                    ブログ
                </a>
            </li>
            <li class="current">
                <?php the_title(); ?>
            </li>

        <?php elseif (is_tax('works_cat')) : ?>

            <!-- 施工実績カテゴリー -->
            <li>
                <a href="<?php echo esc_url(get_post_type_archive_link('works')); ?>">
                    施工実績
                </a>
            </li>
            <li class="current">
                <?php single_term_title(); ?>
            </li>

        <?php elseif (is_page()) : ?>

            <!-- 固定ページ・親ページ取得 -->
            <?php
            $ancestors = array_reverse(
                get_post_ancestors(get_queried_object_id())
            );

            foreach ($ancestors as $ancestor) :
            ?>
                <li>
                    <a href="<?php echo esc_url(get_permalink($ancestor)); ?>">
                        <?php echo esc_html(get_the_title($ancestor)); ?>
                    </a>
                </li>
            <?php endforeach; ?>

            <li class="current">
                <?php echo esc_html(get_the_title(get_queried_object_id())); ?>
            </li>

        <?php elseif (is_archive()) : ?>

            <!-- その他のアーカイブ -->
            <li class="current">
                <?php echo esc_html(wp_strip_all_tags(get_the_archive_title())); ?>
            </li>

        <?php elseif (is_search()) : ?>

            <!-- 検索結果 -->
            <li class="current">検索結果</li>

        <?php elseif (is_404()) : ?>

            <!-- 404ページ -->
            <li class="current">ページが見つかりません</li>

        <?php else : ?>

            <!-- その他のページ -->
            <li class="current">
                <?php the_title(); ?>
            </li>

        <?php endif; ?>

    </ol>
</nav>
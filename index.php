<?php get_header();?>
<div class="content-wrap">
<main>
<div id="posts-container">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article class="post-item">
            <h2><a href="<?php the_permalink()?>"><?php the_title(); ?></a></h2>
            <div class="post-excerpt"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; endif; ?>
</div>

<button id="load-more-btn" data-page="2">Load More</button>
<p id="no-more-posts" style="display: none;">You've reached the end — no more posts to load.</p>

    </main>
    <?php get_sidebar();?>
</div>
    <?php get_footer();?>
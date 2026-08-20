<?php get_header(); ?>

<main id="main-content" style="padding: 2rem; max-width: 1200px; margin: 0 auto;">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class(); ?> style="margin-bottom: 2rem;">
            <h1 style="color: var(--primary-color);"><?php the_title(); ?></h1>
            <div class="content" style="line-height: 1.6;">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; else : ?>
        <p>No content found.</p>
    <?php endif; ?>
</main>

<?php get_footer(); ?>

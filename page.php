<?php get_header(); ?>

<div style="height: 120px; background-color: var(--bg-dark);"></div>

<main class="container" style="margin-top: 40px;">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <h1 style="color: var(--neon-blue); margin-bottom: 40px; text-align: center; text-shadow: 0 0 10px rgba(0, 229, 255, 0.3);">
            <?php the_title(); ?>
        </h1>
        
        <div class="page-content">
            <?php the_content(); ?>
        </div>

    <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
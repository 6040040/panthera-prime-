<?php get_header(); ?>

<section class="hero">
    <div class="hero-content">
        <h1>Unleash Your True Power</h1>
        <p>Verleg je grenzen. Train als een beest. Word onstuitbaar.</p>
        <button class="btn">Join The Pride</button>
    </div>
</section>

<main class="container">
    <div class="post-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <article class="card">
                <h2><?php the_title(); ?></h2>
                <div class="card-excerpt">
                    <?php the_excerpt(); ?>
                </div>
            </article>

        <?php endwhile; else: ?>
            <p>Er zijn nog geen berichten om te tonen.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
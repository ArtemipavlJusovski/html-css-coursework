<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
<?php if (is_singular()) : ?><h1><?php the_title(); ?></h1><?php else : ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php endif; ?>
<div class="entry-content"><?php if (is_singular()) { the_content(); } else { the_excerpt(); } ?></div>
</article>
<?php endwhile; the_posts_pagination(); else : ?><article><h1>Lehte ei leitud</h1><p>Palun vali menüüst teine leht.</p></article><?php endif; ?>
<?php get_footer(); ?>

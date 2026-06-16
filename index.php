<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @package Tropical_Agrifoods
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();
?>

<main id="primary" class="site-main container section">
	<?php if ( have_posts() ) : ?>

		<header class="page-header">
			<h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
		</header>

		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="post-thumbnail">
							<?php the_post_thumbnail( 'large' ); ?>
						</div>
					<?php endif; ?>

					<div class="post-card-content">
						<header class="entry-header">
							<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
						</header>

						<div class="entry-summary">
							<?php the_excerpt(); ?>
						</div>

						<footer class="entry-footer">
							<a href="<?php echo esc_url( get_permalink() ); ?>" class="read-more-link"><?php esc_html_e( 'Read More →', 'tropical-agrifoods' ); ?></a>
						</footer>
					</div>
				</article>
				<?php
			endwhile;

			the_posts_navigation();
			?>
		</div>

	<?php else : ?>

		<section class="no-results not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'tropical-agrifoods' ); ?></h1>
			</header>

			<div class="page-content">
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'tropical-agrifoods' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>

	<?php endif; ?>
</main>

<?php
get_sidebar();
get_footer();

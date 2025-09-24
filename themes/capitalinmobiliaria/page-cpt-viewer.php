<?php
/* --------------------------------------------------------------------------
 * Template Name: CPT Viewer & Inspector
 * Descripción  : Selecciona un CPT y muestra n posts con TODOS sus campos.
 * Autor        : Gustavo noriega
 * -------------------------------------------------------------------------- */
get_header();

/* --------------------------------------------------------------------------
 * 1) Recoge parámetros GET
 * -------------------------------------------------------------------------- */
$selected_cpt = isset( $_GET['cpt'] ) ? sanitize_key( $_GET['cpt'] ) : '';
$posts_to_show = isset( $_GET['n'] )   ? absint( $_GET['n'] )       : 3;
$posts_to_show = ( $posts_to_show > 0 ) ? $posts_to_show : 3;

/* --------------------------------------------------------------------------
 * 2) Obtiene lista de CPT (públicos + privados con UI)
 * -------------------------------------------------------------------------- */
$args_cpt = [
	'show_ui'  => true,
	'_builtin' => false,
];
$custom_post_types = get_post_types( $args_cpt, 'objects' );

/* También puedes incluir los nativos eliminando '_builtin' => false */
?>

<main id="primary" class="site-main max-w-5xl mx-auto px-6 py-10">

	<h1 class="text-3xl font-bold mb-6"><?php _e( 'Inspector de Custom Post Types', 'tu-textdomain' ); ?></h1>

	<!-- 3) SELECT para elegir CPT -->
	<form id="cpt-selector" method="get" class="mb-10">
		<label for="cpt" class="mr-2 font-semibold"><?php _e( 'Elegir CPT:', 'tu-textdomain' ); ?></label>

		<select name="cpt" id="cpt" class="border rounded p-2">
			<option value=""><?php _e( '— Selecciona —', 'tu-textdomain' ); ?></option>
			<?php foreach ( $custom_post_types as $cpt ) : ?>
				<option value="<?php echo esc_attr( $cpt->name ); ?>" <?php selected( $cpt->name, $selected_cpt ); ?>>
					<?php echo esc_html( $cpt->labels->singular_name ); ?> (<?php echo esc_html( $cpt->name ); ?>)
				</option>
			<?php endforeach; ?>
		</select>

		<label for="n" class="ml-6 mr-2 font-semibold"><?php _e( 'Cantidad:', 'tu-textdomain' ); ?></label>
		<input type="number" name="n" id="n" value="<?php echo esc_attr( $posts_to_show ); ?>" min="1" class="w-20 border rounded p-2">

		<button type="submit" class="ml-4 bg-blue-600 text-white px-4 py-2 rounded">
			<?php _e( 'Mostrar', 'tu-textdomain' ); ?>
		</button>
	</form>

<?php
/* --------------------------------------------------------------------------
 * 4) Si hay CPT seleccionado, consulta posts y los muestra
 * -------------------------------------------------------------------------- */
if ( $selected_cpt && post_type_exists( $selected_cpt ) ) :

	$query_args = [
		'post_type'      => $selected_cpt,
		'posts_per_page' => $posts_to_show,
		'post_status'    => 'publish',
	];
	$posts_query = new WP_Query( $query_args );

	if ( $posts_query->have_posts() ) :

		echo '<section class="space-y-12">';

		while ( $posts_query->have_posts() ) : $posts_query->the_post();
			$post_id = get_the_ID();
			?>

			<article id="post-<?php echo esc_attr( $post_id ); ?>" class="border p-6 rounded shadow-md">
				<h2 class="text-2xl font-bold mb-4">
					<?php the_title(); ?>
					<small class="text-gray-500"> (ID: <?php echo esc_html( $post_id ); ?>)</small>
				</h2>

				<!-- Datos básicos -------------------------------------------------->
				<div class="mb-4">
					<strong>post_title</strong>: <?php the_title(); ?><br>
					<strong>post_date</strong>: <?php echo esc_html( get_the_date( 'Y-m-d H:i:s' ) ); ?><br>
					<strong>post_author</strong>: <?php echo esc_html( get_the_author_meta( 'display_name' ) ); ?><br>
					<strong>post_status</strong>: <?php echo esc_html( get_post_status( $post_id ) ); ?><br>
					<strong>permalink</strong>: <a href="<?php the_permalink(); ?>" class="text-blue-600 underline"><?php the_permalink(); ?></a>
				</div>

				<!-- Imagen destacada ----------------------------------------------->
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="mb-4">
						<strong>_thumbnail_id</strong>: <?php echo esc_html( get_post_thumbnail_id( $post_id ) ); ?><br>
						<strong>_thumbnail_url</strong>: <?php echo esc_url( get_the_post_thumbnail_url( $post_id, 'large' ) ); ?>
						<div class="mt-2"><?php the_post_thumbnail( 'large', [ 'class' => 'max-w-full h-auto' ] ); ?></div>
					</div>
				<?php endif; ?>

				<!-- Metadatos WP estándar ------------------------------------------>
				<?php
				$all_meta = get_post_meta( $post_id );
				if ( ! empty( $all_meta ) ) :
				?>
					<div class="mb-4">
						<h3 class="font-semibold mb-2">Metadatos personalizados</h3>
						<ul class="list-disc pl-6 space-y-1">
							<?php
							foreach ( $all_meta as $meta_key => $meta_vals ) :
								// $meta_vals es un array; muestra todos sus valores
								foreach ( $meta_vals as $meta_val ) :
									echo '<li><code>' . esc_html( $meta_key ) . '</code> = ' . esc_html( maybe_serialize( $meta_val ) ) . '</li>';
								endforeach;
							endforeach;
							?>
						</ul>
					</div>
				<?php endif; ?>

				<!-- Campos ACF ------------------------------------------------------>
				<?php if ( function_exists( 'get_fields' ) ) :
					$acf_fields = get_fields( $post_id );
					if ( $acf_fields ) : ?>
						<div class="mb-4">
							<h3 class="font-semibold mb-2">Campos ACF</h3>
							<ul class="list-disc pl-6 space-y-1">
								<?php foreach ( $acf_fields as $acf_key => $acf_val ) : ?>
									<li><code><?php echo esc_html( $acf_key ); ?></code> = <?php echo esc_html( maybe_serialize( $acf_val ) ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
				<?php   endif;
				endif; ?>

				<!-- Taxonomías y términos ------------------------------------------>
				<?php
				$taxonomies = get_object_taxonomies( $selected_cpt, 'objects' );
				if ( $taxonomies ) :
				?>
					<div>
						<h3 class="font-semibold mb-2">Taxonomías / términos</h3>
						<ul class="list-disc pl-6 space-y-1">
							<?php foreach ( $taxonomies as $tax_slug => $tax_obj ) :
								$terms = get_the_terms( $post_id, $tax_slug );
								if ( $terms && ! is_wp_error( $terms ) ) :
									echo '<li><strong>' . esc_html( $tax_slug ) . '</strong>: ';
									$term_names = wp_list_pluck( $terms, 'name' );
									echo esc_html( implode( ', ', $term_names ) );
									echo '</li>';
								endif;
							endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

			</article>

			<?php
		endwhile;

		echo '</section>';

		wp_reset_postdata();

	else :
		echo '<p class="text-lg">' . __( 'No se encontraron posts para este CPT.', 'tu-textdomain' ) . '</p>';
	endif;

elseif ( $selected_cpt ) :
	echo '<p class="text-red-600">' . __( 'El CPT indicado no existe.', 'tu-textdomain' ) . '</p>';
endif;
?>

</main>

<?php get_footer();

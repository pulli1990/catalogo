<?php
if (! defined('WP_DEBUG')) {
	die( 'Direct access forbidden.' );
}
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});


// Shortcode para mostrar productos de FakeStoreAPI
function mostrar_productos_fakestore() {
    $api_url = 'https://fakestoreapi.com/products?limit=12';

    // Hacer la petición HTTP
    $response = wp_remote_get($api_url);

    if (is_wp_error($response)) {
        return '<p>No se pudieron cargar los productos.</p>';
    }

    $products = json_decode(wp_remote_retrieve_body($response));

    if (empty($products)) {
        return '<p>No hay productos disponibles.</p>';
    }

    // Empezar a construir la grilla
   $output = '<div class="custom-product-grid">';

	foreach ($products as $product) {
		$output .= '<div class="custom-product-item">';
		$output .= '<img src="' . esc_url($product->image) . '" alt="' . esc_attr($product->title) . '">';
		$output .= '<h4>' . esc_html($product->title) . '</h4>';
		$output .= '<p>$' . esc_html($product->price) . '</p>';
		$output .= '<button class="select-product" data-product-id="' . esc_attr($product->id) . '">Contactar</button>';
		$output .= ' <a href="' . esc_url(home_url('/detalle-producto/?id=' . $product->id)) . '" class="view-product" style="margin-left:5px;">Ver detalle</a>';

		$output .= '</div>';
	}

	$output .= '</div>';


    return $output;
}
add_shortcode('fakestore_products', 'mostrar_productos_fakestore');

/**START DETALLE DEL PRODUCT */

function product_detail_shortcode() {
    if (!isset($_GET['id'])) return 'Producto no especificado.';

    $id = intval($_GET['id']);
    $response = wp_remote_get("https://fakestoreapi.com/products/{$id}");
    if (is_wp_error($response)) return 'Error al obtener el producto';

    $product = json_decode(wp_remote_retrieve_body($response));
    if (!$product) return 'Producto no encontrado';

    $output = '<div class="product-detail">';
    $output .= '<h2>' . esc_html($product->title) . '</h2>';
    $output .= '<img src="' . esc_url($product->image) . '" alt="' . esc_attr($product->title) . '" style="max-width:300px;" />';
    $output .= '<p><strong>Precio:</strong> $' . esc_html($product->price) . '</p>';
    $output .= '<p><strong>Descripción:</strong> ' . esc_html($product->description) . '</p>';
    $output .= '<p><strong>Categoría:</strong> ' . esc_html($product->category) . '</p>';
    $output .= '</div>';

    return $output;
}
add_shortcode('product_detail', 'product_detail_shortcode');


function detail_page_product_id_script() {
    if (!is_page('detalle-producto')) return; // Solo en la página detalle-producto
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const params = new URLSearchParams(window.location.search);
        const productId = params.get('id'); // obtiene el ?id=5
        const productInput = document.querySelector('form.wpcf7-form input[name="product_id"]');
        const submitButton = document.querySelector('form.wpcf7-form [type="submit"]');

        if (productInput) {
            productInput.value = productId || '';
        }

        // Opcional: deshabilitar botón si no hay productId
        if (submitButton) {
            if (!productInput.value) {
                submitButton.disabled = true;
                submitButton.style.opacity = 0.6;
            } else {
                submitButton.disabled = false;
                submitButton.style.opacity = 1;
            }
        }
    });
    </script>
    <?php
}
add_action('wp_footer', 'detail_page_product_id_script');



function product_edit_page_shortcode() {
    if (!current_user_can('administrator')) {
        return 'No tienes permisos para editar productos.';
    }

    // Obtenemos el ID del producto desde query string
    $product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if (!$product_id) return 'No se especificó producto';

    // Obtener datos del producto desde la API
    $response = wp_remote_get("https://fakestoreapi.com/products/{$product_id}");
    if (is_wp_error($response)) return 'Error al obtener el producto';
    $product = json_decode(wp_remote_retrieve_body($response), true);
    if (!$product) return 'Producto no encontrado';

    // Formulario de edición
    $output = '<form method="POST">';
    $output .= '<input type="hidden" name="product_id" value="' . esc_attr($product_id) . '" />';
    $output .= '<p><label>Título: <input type="text" name="title" value="' . esc_attr($product['title']) . '" /></label></p>';
    $output .= '<p><label>Precio: <input type="number" step="0.01" name="price" value="' . esc_attr($product['price']) . '" /></label></p>';
    $output .= '<p><label>Descripción: <textarea name="description">' . esc_textarea($product['description']) . '</textarea></label></p>';
    $output .= '<p><label>Categoría: <input type="text" name="category" value="' . esc_attr($product['category']) . '" /></label></p>';
    $output .= '<p><label>Imagen URL: <input type="text" name="image" value="' . esc_attr($product['image']) . '" /></label></p>';
    $output .= '<p><input type="submit" name="update_product" value="Actualizar producto" /></p>';
    $output .= '</form>';

    return $output;
}
add_shortcode('edit_product_form', 'product_edit_page_shortcode');




/**END DETALLE DEL PRDUCT  */


/** Permite inhabilitar el btn de enviar (form del home) */
function blocksy_child_custom_footer_script() {
	if (!is_front_page()) return; // Solo en la página de inicio
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const productInput = document.querySelector('input[name="product_id"]');
        const submitButton = document.querySelector('form.wpcf7-form [type="submit"]');
		//const firstInput = document.querySelector('form.wpcf7-form input[name="your-name"]');
		//console.log(firstInput);
        if (productInput && submitButton ) {
            //  Deshabilitar el botón al cargar
            submitButton.disabled = true;
            submitButton.style.opacity = 0.6;

            // Función para habilitar/deshabilitar el botón según el value del input
            function toggleSubmit() {
                if (productInput.value.trim() !== '') {
                    submitButton.disabled = false;
                    submitButton.style.opacity = 1;
                } else {
                    submitButton.disabled = true;
                    submitButton.style.opacity = 0.6;
                }
            }

            //  Escuchar cambios directos en el input (por si se modifica manualmente)
            productInput.addEventListener('input', toggleSubmit);

			 function waitForFirstInput(callback) {
					const interval = setInterval(function() {
						const firstInput = document.querySelector('form.wpcf7-form input[name="your-name"]');
						if (firstInput) {
							clearInterval(interval);
							callback(firstInput);
						}
					}, 100); // revisa cada 100ms
				}

            //  Escuchar clicks en los botones de producto
            const productButtons = document.querySelectorAll('.select-product');
            productButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    if (productInput) {
                        productInput.value = productId;
                        productInput.scrollIntoView({behavior: "smooth"});
                        toggleSubmit(); // actualizar el estado del botón
						  // Focus en el primer input cuando exista
							waitForFirstInput(function(firstInput) {
								firstInput.focus({ preventScroll: false });
							});
                    }
                });
            });
        }
    });
    </script>
    <?php
}


//inyecta el script justo antes de </body> en el footer de todas las página
add_action('wp_footer', 'blocksy_child_custom_footer_script');


function blocksy_child_enqueue_styles() {
    wp_enqueue_style('custom-products-css', get_stylesheet_directory_uri() . '/css/custom-products.css');
}
add_action('wp_enqueue_scripts', 'blocksy_child_enqueue_styles');



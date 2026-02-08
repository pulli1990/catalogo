<?php
/**
 * Plugin Name: FakeStore Admin
 * Description: Permite a administradores editar productos de Fake Store desde el panel de WordPress.
 * Version: 1.0
 * Author: Rubens Diaz 
 */

//Protege contra accesos directos que podrian revelar informacion o permitir ataques
if (!defined('ABSPATH')) exit; // Seguridad

// Menú principal
add_action('admin_menu', 'fakestore_admin_menu');
function fakestore_admin_menu() {
    add_menu_page(
        'Editar Productos',           // Título
        'Editar Productos',           // Menú
        'manage_options',             // Solo admin
        'fakestore_edit_products',    // Slug
        'fakestore_admin_list_page',  // Callback para lista
        'dashicons-products', 6
    );

    // Subpágina para editar un producto
    add_submenu_page(
        null,                         // Sin menú visible
        'Editar Producto',            // Título
        'Editar Producto',            // Menú (invisible)
        'manage_options',
        'fakestore_edit_product',      // Slug único para edición
        'fakestore_admin_edit_page'   // Callback para formulario
    );

        // add_submenu_page(
        //     $parent_slug,
        //     $page_title,
        //     $menu_title,
        //     $capability,
        //     $menu_slug,
        //     $callback
        // );
}





function fakestore_admin_list_page() {
    $response = wp_remote_get('https://fakestoreapi.com/products?limit=20');
    $products = json_decode(wp_remote_retrieve_body($response), true);

    echo '<div class="wrap"><h1>Productos Fake Store</h1>';
    echo '<table class="widefat fixed striped">';
    echo '<thead><tr><th>ID</th><th>Título</th><th>Precio</th><th>Acciones</th></tr></thead><tbody>';

    foreach ($products as $p) {
        $edit_url = admin_url('admin.php?page=fakestore_edit_product&id=' . $p['id']);
        echo '<tr>';
        echo '<td>' . esc_html($p['id']) . '</td>';
        echo '<td>' . esc_html($p['title']) . '</td>';
        echo '<td>$' . esc_html($p['price']) . '</td>';
        echo '<td><a href="' . esc_url($edit_url) . '" class="button">Editar</a></td>';
        echo '</tr>';
    }

    echo '</tbody></table></div>';
}



function fakestore_admin_edit_page() {
    if (!isset($_GET['id'])) { echo 'No se indicó producto'; return; }
    $product_id = intval($_GET['id']);

    // Obtener producto
    $response = wp_remote_get("https://fakestoreapi.com/products/{$product_id}");
    $product = json_decode(wp_remote_retrieve_body($response), true);

    if (!$product) { echo 'Producto no encontrado'; return; }

    // Procesar actualización
    if (isset($_POST['update_product'])) {
        $data = [
            'title' => sanitize_text_field($_POST['title']),
            'price' => floatval($_POST['price']),
            'description' => sanitize_textarea_field($_POST['description']),
            'category' => sanitize_text_field($_POST['category']),
            'image' => esc_url_raw($_POST['image']),
        ];

        $update = wp_remote_request("https://fakestoreapi.com/products/{$product_id}", [
            'method' => 'PUT',
            'body' => json_encode($data),
            'headers' => ['Content-Type' => 'application/json']
        ]);

        if (is_wp_error($update)) {
            echo '<div class="notice notice-error"><p>Error al actualizar producto</p></div>';
        } else {
            echo '<div class="notice notice-success"><p>Producto actualizado correctamente</p></div>';
            $product = $data;
        }
    }

    // Mostrar formulario
    ?>
    <div class="wrap">
        <h1>Editar Producto ID <?php echo esc_html($product_id); ?></h1>
        <form method="POST">
            <p><label>Título: <input type="text" name="title" value="<?php echo esc_attr($product['title']); ?>" /></label></p>
            <p><label>Precio: <input type="number" step="0.01" name="price" value="<?php echo esc_attr($product['price']); ?>" /></label></p>
            <p><label>Descripción: <textarea name="description"><?php echo esc_textarea($product['description']); ?></textarea></label></p>
            <p><label>Categoría: <input readonly type="text" name="category" value="<?php echo esc_attr($product['category']); ?>" /></label></p>
            <p><label>Imagen URL: <input type="text" name="image" value="<?php echo esc_attr($product['image']); ?>" /></label></p>
            <p><input type="submit" name="update_product" class="button button-primary" value="Actualizar Producto" /></p>
             <?php
            // URL para volver al listado
            $list_url = admin_url('admin.php?page=fakestore_edit_products');
            ?>
            <a href="<?php echo esc_url($list_url); ?>" class="button">Volver al listado</a>
        </form>
    </div>
    <?php
}




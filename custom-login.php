// Redirigir el acceso de wp-login.php a una URL personalizada (ej: login-seguro)
// Recomendable utilizar el plugin "WPCode Lite" para un mayor orden. 

add_action('init', 'cambiar_url_login');
function cambiar_url_login() {
    // Cambia 'login-seguro' por la URL que desees usar como sustituta de wp-login.php
    if (strpos($_SERVER['REQUEST_URI'], 'login-seguro') !== false) {
        require_once(ABSPATH . 'wp-login.php');
        exit();
    }
}

// Cambiar todos los enlaces de login a la nueva URL
add_filter('site_url', 'nueva_url_login', 10, 3);
function nueva_url_login($url, $path, $scheme) {
    // Aquí también cambia 'login-seguro' por tu URL deseada
    if ($path === 'wp-login.php' || $path === 'wp-login.php?action=lostpassword') {
        return home_url('login-seguro/');
    }
    return $url;
}

// Evitar acceso directo a wp-login.php (opcional, devuelve error 404)
add_action('login_init', 'bloquear_acceso_directo');
function bloquear_acceso_directo() {
    if (isset($_SERVER['REQUEST_URI']) && basename($_SERVER['REQUEST_URI']) === 'wp-login.php') {
        wp_redirect(home_url('404'));
        exit();
    }
}

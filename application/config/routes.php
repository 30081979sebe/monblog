<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller']    = 'index';
$route['404_override']          = '';
$route['translate_uri_dashes']  = FALSE;

/**
 * Pages statiques (controllers dédiés ou un seul contrôleur de pages)
 * Existant : About, Contact, Categories comme contrôleurs séparés.
 */
$route['blog/about']            = 'about/index';
$route['blog/contact']          = 'contact/index';
$route['blog/categories']       = 'categories/index'; // rend la page catégories (vue + 1er lot d’articles)

/**
 * Blog public
 * - Article détaillé
 * - Création (si exposée côté public), sauvegarde, vue, commentaires
 * - Listing paginé/infinite scroll (home) + fetch par catégorie (page catégories)
 */
$route['blog/article/(:num)']   = 'blog/article/$1';

$route['blog/get_articles']     = 'blog/get_articles';        // AJAX home: page & per_page
$route['blog/categories/fetch'] = 'blog/fetch_by_category';   // AJAX catégories: category_id, page, per_page

$route['blog/create_article']   = 'blog/create_article';
$route['blog/save_article']     = 'blog/save_article';
$route['blog/view_article']     = 'blog/view_article';
$route['blog/add_comment']      = 'blog/add_comment';
$route['categories/json'] = 'categories/get_categories_json';

/**
 * Authentification
 * (ne JAMAIS mettre index.php dans la clé)
 */
$route['auth/login']            = 'auth/login';
$route['auth/logout']           = 'auth/logout';
$route['auth/load_login']       = 'auth/load_login'; // ta route dynamique

/**
 * Administration
 * - Dashboard
 * - Gestion utilisateurs
 * - Création d’articles / catégories (si gérées dans Admin)
 */
$route['admin']                 = 'admin/index';        // /index.php/admin → dashboard
$route['admin/dashboard']       = 'admin/index';        // alias

$route['admin/users']           = 'admin/users';
$route['admin/get_users']       = 'admin/get_users';
$route['admin/block_user']      = 'admin/block_user';
$route['admin/delete_user']     = 'admin/delete_user';

$route['admin/create_article']  = 'admin/create_article';
$route['admin/create_category'] = 'admin/create_category';

/**
 * Upload d’images
 */
$route['imageupload/upload']    = 'ImageUpload/upload';

/* ===================== */
/*  ALIAS DE COMPATIBILITÉ (temporaire) - pour ne rien casser tout de suite.
    À supprimer dès que les vues/JS utilisent site_url('...') proprement.
   ===================== */
$route['index.php/blog/article/(:num)']   = 'blog/article/$1';
$route['index.php/blog/create_article']   = 'blog/create_article';
$route['index.php/blog/save_article']     = 'blog/save_article';
$route['index.php/blog/view_article']     = 'blog/view_article';
$route['index.php/blog/add_comment']      = 'blog/add_comment';

$route['index.php/admin/dashboard']       = 'admin/index';
$route['index.php/admin/create_article']  = 'admin/create_article';
$route['index.php/admin/create_category'] = 'admin/create_category';

$route['index.php/auth/login']            = 'auth/login';
$route['index.php/auth/logout']           = 'auth/logout';

$route['index.php/imageupload/upload']    = 'ImageUpload/upload';



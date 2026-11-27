<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
// $routes->setAutoRoute(false);
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
// $routes->get('pages', 'Pages::index');
// $routes->get('(:any)', 'Pages::view/$1');

$routes->get('mocapi/(:any)', 'MOC_Get::$1');
$routes->get('moc-indexes/(:any)', 'MOC_Srv::indexes/$1');

if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}


//06-03-2569 เพิ่ม API Journal, Document 
// ── Journal Share ────────────────────────────────────────────
// GET /share/journal                           → รายการวารสาร (paginated)
// GET /share/journal/list                      → รายการทั้งหมด
// GET /share/journal/detail/{journalCode}      → รายละเอียดเอกสาร journalCode
$routes->group('share/journal', function ($routes) {
    $routes->get('/',             'Share_Journal::index');
    $routes->get('list',          'Share_Journal::list');
    $routes->get('detail/(:any)', 'Share_Journal::detail/$1');
});

// ── Document Share ────────────────────────────────────────────
// GET /share/document                        → รายการเอกสาร (paginated)
// GET /share/document/list                   → รายการทั้งหมด
// GET /share/document/detail/{documentCode}  → รายละเอียดเอกสาร documentCode
$routes->group('share/document', function ($routes) {
    $routes->get('/',               'Share_Document::index');
    $routes->get('list',            'Share_Document::list');
    $routes->get('detail/(:any)',   'Share_Document::detail/$1');
});
<?php

Route::get('/login',"ViewController@login")->Middleware([NoLoginMiddleware::class]);
Route::get('/logout',"UsuarioController@logout");

Route::get('/venta/comprobante/pdf/:venta',"ReportesVentaController@comprobanteVenta");
Route::get('/venta/comprobante/pdf/:venta/:nombre',"ReportesVentaController@comprobanteVenta");
Route::get('/guia/remision/pdf/:guia','ReportesVentaController@guiaRemision');
Route::get('/nota/electronica/pdf/:nota','ReportesVentaController@comprobanteNotaE');
Route::get('/guia/remision/pdf/:guia/:nombre','ReportesVentaController@guiaRemision');


//pdf para voucher de venta
/* Route::get('/venta/comprobante/pdf/:voucher',"ReportesVentaController@comprobanteVenta"); */
Route::get('/venta/pdf/voucher/:voucher',"ReportesVentaController@imprimirvoucher");



Route::baseStatic("ViewController@index",[LoginMiddleware::class]);

Route::postBase("/","FragmentController@home");
Route::postBase("/nota/electronica","FragmentController@notaElectronica");
Route::postBase("/nota/electronica/lista","FragmentController@notaElectronicaLista");

Route::postBase("/almacen/productos","FragmentController@almacenProductos");
Route::postBase("/almacen/productos/add","FragmentController@productoAdd");

Route::postBase("/calendario","FragmentController@calendarioCliente");
Route::postBase("/clientes","FragmentController@clientesLista");
Route::postBase("/ventas","FragmentController@ventas");
Route::postBase("/guias/remision","FragmentController@guiaRemision");
Route::postBase("/ventas/productos","FragmentController@ventasProductos");
Route::postBase("/ventas/servicios","FragmentController@ventasServicios");
Route::postBase("/guia/remision/registrar","FragmentController@guiaRemisionAdd");




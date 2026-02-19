<?php



Route::post("/ajs/admin/cliente/add","AdminDataController@agregarCliente");
Route::post("/ajs/admin/cliente/edt","AdminDataController@actualizarCliente");
Route::post("/ajs/admin/cliente/info","AdminDataController@infoCliemt");
Route::post("/ajs/admin/cliente/estado/edt","AdminDataController@guardarEstado");


Route::post("/ajs/data/producto/add","ProductosController@agregar");
Route::post("/ajs/data/producto/add/lista","ProductosController@agregarPorLista");
Route::post("/ajs/data/producto/edt","ProductosController@actualizar");
Route::post("/ajs/data/producto/info","ProductosController@informacion");
Route::post("/ajs/data/producto/restock","ProductosController@restock");
Route::post("/ajs/data/producto/add/exel","ProductosController@importarExel");
Route::post("/ajs/consulta/doc/venta/info","ConsultasController@functionbuscarDocumentoVentasSN");
Route::post("/ajs/nota/electronica/add","ConsultasController@guardarNotaElectronica");
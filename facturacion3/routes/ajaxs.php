<?php



Route::post('/ajs/ventas',"VentasController@listarVentas");
Route::post('/ajs/ventas/add',"VentasController@guardarVentas");
Route::get('/ajs/cargar/productos',"ConsultasController@buscarProducto");

Route::post('/login',"UsuarioController@login");
Route::post("/ajs/consulta/sn","ConsultasController@buscarSNdoc");
Route::post("/ajs/consulta/ruc","ConsultasController@consultaRuc");
Route::post("/ajs/venta/detalle","VentasController@detalleVenta");
Route::post("/ajs/venta/anular","VentasController@anularVenta");
Route::post("/ajs/consulta/lista/provincias","ConsultasController@listarProvincias");
Route::post("/ajs/consulta/lista/distrito","ConsultasController@listarDistri");
Route::post("/ajs/consulta/guia/documentofb","ConsultasController@consultvfb");

Route::post('/ajs/guia/remision/add',"GuiaRemisionController@insertar");

//CRUD AJAX PARA CLIENTES
Route::post("/ajs/clientes/add","ClientesController@insertar");
Route::post("/ajs/clientes/render","ClientesController@render");
Route::post("/ajs/clientes/getOne","ClientesController@getOne");
Route::post("/ajs/clientes/editar","ClientesController@editar");
Route::post("/ajs/clientes/borrar","ClientesController@borrar");



Route::post('/ajs/consulta/doc/cliente',"ConsultasController@buscarDocInfo");

Route::get('/ajs/buscar/cliente/datos',"ConsultasController@buscarDataCliente");
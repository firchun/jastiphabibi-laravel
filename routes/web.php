<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// Demo routes
Route::get('/datatables', 'PagesController@datatables');
Route::get('/ktdatatables', 'PagesController@ktDatatables');
Route::get('/select2', 'PagesController@select2');
Route::get('/jquerymask', 'PagesController@jQueryMask');
Route::get('/icons/custom-icons', 'PagesController@customIcons');
Route::get('/icons/flaticon', 'PagesController@flaticon');
Route::get('/icons/fontawesome', 'PagesController@fontawesome');
Route::get('/icons/lineawesome', 'PagesController@lineawesome');
Route::get('/icons/socicons', 'PagesController@socicons');
Route::get('/icons/svg', 'PagesController@svg');
Route::post('storeProofPayment', [App\Http\Controllers\ProofPaymentController::class, 'storeProofPayment']);
// Quick search dummy route to display html elements in search dropdown (header search)
Route::get('/quick-search', 'PagesController@quickSearch')->name('quick-search');
Route::get('order/grafik-udara-api', [App\Http\Controllers\OrderController::class, 'grafikUdaraApi']);
Route::get('order/grafik-laut-api', [App\Http\Controllers\OrderController::class, 'grafikLautApi']);
Route::get('customer/all', [App\Http\Controllers\CustomerController::class, 'allCustomers']);

Route::get('order/get-status-by-resi/{no_resi}', [App\Http\Controllers\OrderController::class, 'getStatusByResi']);
Route::get('order/get-status-by-resi2/{no_resi}', [App\Http\Controllers\OrderController::class, 'getStatusByResi2']);
Route::get('order/get-by-resi-api/{id}', [App\Http\Controllers\OrderController::class, 'getByResiApi']);

Route::get('order/cleanup-image-file', [App\Http\Controllers\OrderController::class, 'cleanupImageFile']);
Route::get('order/cleanup-order', [App\Http\Controllers\OrderController::class, 'cleanupOrder']);

Route::resource('resi', 'ResiController');
//tutorial
Route::get('tutor', [App\Http\Controllers\ResiController::class, 'tutor']);
Route::get('paket/{resi}', [App\Http\Controllers\ResiController::class, 'paket']);
Route::get('customer-order/{id_customer}', [App\Http\Controllers\ResiController::class, 'getCustomerOrder']);
Route::get('carton/print/{id}/', [App\Http\Controllers\CartonController::class, 'print']);

Route::get('/logout', 'Auth\LoginController@getLogout');
Auth::routes(['register' => false, 'verify' => false]);

Route::get('order/export/{carton_id}', [App\Http\Controllers\OrderController::class, 'export']);
Route::get('order/export-by-date/{date}/{type}/{transportation_type}/{subdivision}', [App\Http\Controllers\OrderController::class, 'exportByDate']);
//simpan order 
// Route::post('order/store-api', [App\Http\Controllers\OrderController::class, 'storeApi'])->name('order.store-api');


Route::group(['middleware' => ['web', 'auth', 'prevent-back-history', 'check.role:1,2,3,5']], function () {

    Route::get('/', 'PagesController@index');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/deleted', 'PagesController@deleted');

    Route::get('user/datatable', [App\Http\Controllers\UserController::class, 'datatable']);
    Route::get('user/change-password', [App\Http\Controllers\UserController::class, 'password']);
    Route::get('user/get-chart-day/{id}', [App\Http\Controllers\UserController::class, 'getChartDay']);
    Route::resource('user', 'UserController');


    /**
     * Transaction
     */
    Route::get('customer/datatable', [App\Http\Controllers\CustomerController::class, 'datatable']);
    Route::get('customer/show-datatable/{customer}/{status_sampai}/{status_ambil}', [App\Http\Controllers\CustomerController::class, 'showDatatable']);
    Route::get('customer/get-bill/{transfortasi_type}/{status_done}/{order_done}', [App\Http\Controllers\CustomerController::class, 'getBill']);
    Route::get('customer/get-order-active/{id}/{transfortasi_type}/{date_start}/{date_end}/{status}', [App\Http\Controllers\CustomerController::class, 'getOrderActive']);
    Route::get('customer/bill', [App\Http\Controllers\CustomerController::class, 'bill']);


    Route::get('subdivision/all', [App\Http\Controllers\SubdivisionController::class, 'getAll']);
    Route::get('subdivision/from', [App\Http\Controllers\SubdivisionController::class, 'getFrom']);
    Route::get('subdivision/by-user', [App\Http\Controllers\SubdivisionController::class, 'getByUser']);
    Route::get('subdivision/get-prices/{from}/{to}/{type}', [App\Http\Controllers\SubdivisionController::class, 'getPrice']);

    Route::get('status/all', [App\Http\Controllers\StatusController::class, 'getAll']);

    Route::get('transportation/all', [App\Http\Controllers\TransportationController::class, 'getAll']);

    Route::get('carton/datatable', [App\Http\Controllers\CartonController::class, 'datatable']);
    Route::get('carton/datatable2', [App\Http\Controllers\CartonController::class, 'datatable2']);
    Route::get('carton/get-carton-by-date/{date_start}/{date_end}/{type}/{status}', [App\Http\Controllers\CartonController::class, 'getCartonByDate']);
    Route::get('carton/get-by-id-api/{id}', [App\Http\Controllers\CartonController::class, 'getByIdApi']);
    Route::get('carton/get-byresi-api/{id}', [App\Http\Controllers\CartonController::class, 'getByResiApi']);
    Route::get('carton/get-summary', [App\Http\Controllers\CartonController::class, 'getSummary']);
    Route::get('carton/{id}/print', [App\Http\Controllers\CartonController::class, 'print']);

    Route::get('order/datatable/{date_start}/{date_end}/{status_ambil}/{transfortasi_type}/{status_carton}', [App\Http\Controllers\OrderController::class, 'datatable']);
    Route::get('order/get-not-mapping-carton/{transportation_id}/{orders}/{type}/{subdivision_id}', [App\Http\Controllers\OrderController::class, 'getNotMappingCarton']);
    Route::get('order/get-by-id-api/{id}', [App\Http\Controllers\OrderController::class, 'getByIdApi']);
    Route::get('order/get-by-id-api2/{id}', [App\Http\Controllers\OrderController::class, 'getByIdApi2']);
    Route::get('order/get-summary/{date_start}/{date_end}', [App\Http\Controllers\OrderController::class, 'getSummary']);
    Route::get('order/get-fees', [App\Http\Controllers\OrderController::class, 'getFees']);
    Route::get('order/send-wa/{id}', [App\Http\Controllers\OrderController::class, 'sendWa']);
    Route::get('order/send-bill/{id}', [App\Http\Controllers\OrderController::class, 'setSendBill']);
    Route::get('order/status', [App\Http\Controllers\OrderController::class, 'status']);
    Route::get('order/{id}/print', [App\Http\Controllers\OrderController::class, 'print']);
    Route::get('order/print/{id}', [App\Http\Controllers\OrderController::class, 'print_raw']);

    /** POST */
    Route::post('subdivision/store-price', [App\Http\Controllers\SubdivisionController::class, 'storePrice'])->name('subdivision.store-price');
    Route::delete('subdivision/destroy-price/{id}', [App\Http\Controllers\SubdivisionController::class, 'destroyPrice'])->name('subdivision.destroy-price');

    Route::post('customer/store-api', [App\Http\Controllers\CustomerController::class, 'storeApi']);

    Route::post('order/store-api', [App\Http\Controllers\OrderController::class, 'storeApi'])->name('order.store-api');
    Route::post('order/store-api2', [App\Http\Controllers\OrderController::class, 'storeApi'])->name('order.store-api2');
    Route::post('order/store-status', [App\Http\Controllers\OrderController::class, 'storeStatus'])->name('order.store_status');

    Route::post('order/update-api/{id}', [App\Http\Controllers\OrderController::class, 'updateApi']);
    Route::post('order/update-status-pembayaran/{id}', [App\Http\Controllers\OrderController::class, 'updateStatusBayar']);
    Route::post('order/update-status-ambil/{id}', [App\Http\Controllers\OrderController::class, 'updateStatusAmbil']);

    Route::post('carton/store-api', [App\Http\Controllers\CartonController::class, 'storeApi']);
    Route::post('carton/update-api/{id}', [App\Http\Controllers\CartonController::class, 'updateApi']);

    Route::delete('order/destroy-status/{id}', [App\Http\Controllers\OrderController::class, 'destroyStatus'])->name('order.destroy-status');


    /**
     * Page
     */

    Route::get('carton/list', [App\Http\Controllers\CartonController::class, 'list']);
    Route::get('carton/list/store', [App\Http\Controllers\CartonController::class, 'store'])->name('carton-simpan');

    Route::resource('order', 'OrderController');
    Route::resource('carton', 'CartonController');

    /**
     * Master
     */
    Route::resource('subdivision', 'SubdivisionController');
    Route::resource('transportation', 'TransportationController');
    Route::resource('status', 'StatusController');
    Route::resource('customer', 'CustomerController');

    Route::resource('fee', 'FeeController');


    Route::get('report/carton/{date}/{transportation_type}/{carton_type}/{subdivision_id}', [App\Http\Controllers\ReportController::class, 'carton']);
    Route::get('report/carton', [App\Http\Controllers\ReportController::class, 'cartonIndex']);
    Route::get('report/order-by-date', [App\Http\Controllers\ReportController::class, 'orderByDate']);

    Route::get('report/cartonreport', [App\Http\Controllers\ReportController::class, 'cartonreport']);
    Route::get('report/jastip', [App\Http\Controllers\ReportController::class, 'jastipreport']);
    Route::get('report/jastipdatatable', [App\Http\Controllers\ReportController::class, 'jastipdatatable']);
    Route::get('report/pembayaran', [App\Http\Controllers\ReportController::class, 'pembayaranreport']);
    Route::get('report/pembayarandatatable', [App\Http\Controllers\ReportController::class, 'pembayarandatatable']);
    //penerimaan dan pembayaran perhari
    Route::get('report/penerimaan', [App\Http\Controllers\ReportController::class, 'penerimaanreport']);
    Route::get('report/kurir', [App\Http\Controllers\ReportController::class, 'kurirreport']);

    Route::get('dashboard/get-chart-year-2021', [App\Http\Controllers\PagesController::class, 'getChartYear2021']);
    Route::get('dashboard/get-chart-year-2022', [App\Http\Controllers\PagesController::class, 'getChartYear2022']);
    Route::get('dashboard/get-chart-year-2023', [App\Http\Controllers\PagesController::class, 'getChartYear2023']);
    // Route::get('dashboard/get-chart-year', [App\Http\Controllers\PagesController::class, 'getChartYear']);
    Route::get('dashboard/get-chart-day', [App\Http\Controllers\PagesController::class, 'getChartDay']);
    Route::get('dashboard/get-chart-day-operator', [App\Http\Controllers\PagesController::class, 'getChartDayOperator']);
    Route::get('dashboard/get-chart-all-operator', [App\Http\Controllers\PagesController::class, 'getChartAllOperator']);

    /**
     * Status Barang dan Uang diterima
     */
    Route::get('getUpdateStatus/{resi}', [App\Http\Controllers\OrderController::class, 'getUpdateStatus']);
    // routes/web.php

    Route::get('/hapus-drive/{tanggal_awal}/{tanggal_akhir}', 'StatusController@HapusDrive')->name('hapus.drive');

    //opname
    Route::get('opname', [App\Http\Controllers\OrderOpnameController::class, 'index']);
    Route::post('opname/store', [App\Http\Controllers\OrderOpnameController::class, 'store']);
    Route::get('opname/data', [App\Http\Controllers\OrderOpnameController::class, 'data']);

    Route::get('sistem', [App\Http\Controllers\StatusController::class, 'sistem']);
    Route::get('total_drive', [App\Http\Controllers\StatusController::class, 'total_drive']);
    Route::get('total-storage', [App\Http\Controllers\StatusController::class, 'totalStorage']);
    Route::get('terimabarang', [App\Http\Controllers\StatusController::class, 'terimabarang']);
    Route::get('terimabarang_new', [App\Http\Controllers\StatusController::class, 'terimabarang_new']);
    Route::get('upload_drive_pembayaran', [App\Http\Controllers\StatusController::class, 'upload_drive_pembayaran']);
    Route::get('upload_drive_input', [App\Http\Controllers\StatusController::class, 'upload_drive_input']);
    Route::get('upload_drive_terima', [App\Http\Controllers\StatusController::class, 'upload_drive_terima']);
    Route::post('storeUpdateStatus', [App\Http\Controllers\OrderController::class, 'storeUpdateStatus']);
    Route::post('terimabarang/simpan', [App\Http\Controllers\StatusController::class, 'terimabarangstore'])->name('terimabarang.store');
    Route::post('storeMultiCarton', [App\Http\Controllers\CartonController::class, 'storeMultiCarton']);
    //proof payment
    Route::get('proof_payment', [App\Http\Controllers\ProofPaymentController::class, 'index']);
    Route::post('reset/point/{customer_id}', [App\Http\Controllers\ProofPaymentController::class, 'resetPoint'])->name('reset.point');
    Route::get('points', [App\Http\Controllers\ProofPaymentController::class, 'points']);
    Route::get('prood_payment/verifikasi/{id}', [App\Http\Controllers\ProofPaymentController::class, 'verifikasi']);
    Route::get('prood_payment/reject/{id}', [App\Http\Controllers\ProofPaymentController::class, 'reject']);
    // Route::post('storeProofPayment', [App\Http\Controllers\ProofPaymentController::class, 'storeProofPayment']);
});



Route::get('test-upload', function () {

    $path = public_path() . '/img/upload.jpg';
    Storage::disk('google')->put('upload.jpg', File::get($path));

    return response()->json(['success' => true]);
});

Route::get('test-getimage', function () {

    $imageName = '1686751633190_1.jpg';

    $contents = collect(Storage::disk('google')->listContents('1MaX_EnAOsVOyChAfMs8UM6b_3KB7_iB6/', false));
    $file = $contents
        ->where('type', '=', 'file')
        ->where('filename', '=', pathinfo($imageName, PATHINFO_FILENAME))
        ->where('extension', '=', pathinfo($imageName, PATHINFO_EXTENSION))
        ->first();

    dd($file);
});

Route::get('/dynamic-image/{path}', 'OrderController@getImage');
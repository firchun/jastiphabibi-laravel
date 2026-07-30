<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\Status;
use App\Models\Customer;
use App\Models\OrderDeleted;
use App\Models\Subdivision;
use App\Models\User;
use App\Models\Transportation;
use App\Models\Fee;
use App\Models\Carton;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;


// use App\Models\OrderStatus;



use App\Exports\OrdersExport;
use App\Exports\OrderByDateExport;
use App\Models\PaymentMethod;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\OrderFoto;
use App\Models\Orderstatus;

use App\Jobs\UploadImage;

use SweetAlert;
use DataTables;
use DB;
use Image;
use PDF;
use Carbon\Carbon;
use File;
use QrCode;
use Storage;

class OrderController extends Controller
{
    public function __construct()
    {
        // Ambil user yang sedang login
        $user = Auth::user();
    
        // Periksa jika user ada dan role tidak termasuk dalam 1, 2, atau 3
        if ($user && !in_array($user->role, [1, 2, 3])) {
            Auth::logout(); // Logout user
            return redirect('/login')->with('error', 'Anda tidak memiliki akses.'); // Redirect ke halaman login dengan pesan error
        }
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        //
        return view('pages/order/index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $arr_order_status = [];
        $statuses = Status::pluck('name', 'id');
        // if (\Auth::user()->subdivision->id==1){
        //      $methods = PaymentMethod::where('subdivision_id', 0)
        //     ->orWhere('subdivision_id', \Auth::user()->subdivision->id)
        //     ->pluck('name', 'id');
        // } else{
        //      $methods = PaymentMethod::pluck('name', 'id');
        // }
        
        //metode pembayaran sesuai cabang
        $methods = PaymentMethod::where('subdivision_id', 0)
            ->orWhere('subdivision_id', \Auth::user()->subdivision->id)
            ->pluck('name', 'id');
       

        //
        // jika administrator dan admin pengirim, jangan munculkan status 7, 6
        $order = Order::find($id);

        if ($order) {

            // jangan munculkan status yang sudah di miliki order
            $order_status = DB::table('order_status')
                ->select('status_id')
                ->where('order_id', $order->id)
                ->get();

            foreach ($order_status as $o_status) {
                array_push($arr_order_status, $o_status->status_id);
            }
            // batasan akses status paket

            if (User::isAdministrator() || (User::isAdmin() && \Auth::user()->subdivision->id != $order->subdivision_id)) {

                array_push($arr_order_status, 6);

                $statuses = Status::whereNotIn('id', $arr_order_status)->pluck('name', 'id');
            } else {

                array_push($arr_order_status, 1, 2,);

                $statuses = Status::whereNotIn('id', $arr_order_status)->pluck('name', 'id');
            }
        }

        // 1-4 kota pengirim paket
        // 5-7 kota penerima paket



        return view('pages/order/show', [
            'statuses' => $statuses,
            'methods' => $methods,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $data = $request->all();

        $save = Order::find($id)->update($data);

        return response()->json(['success' => $save, 'message' => '']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     
    public function destroy($id)
    {
        
        $model = Order::find($id);
        //hapus hanya untuk user adminisitrator
        if(\Auth::user()->role==1){
            $foto = Orderstatus::where('order_id',$model->id)->where('status_id',1)->first();
            
            $deleted = new OrderDeleted();
            $deleted->user_id = \Auth::id();
            $deleted->no_resi = $model->no_resi;
            $deleted->total_fee = $model->total_fee;
            $deleted->date = $model->date;
            $deleted->transportation_type = $model->transportation_type;
            $deleted->customer_id = $model->customer_id;
            $deleted->order_id = $model->id;
            $deleted->foto_url = $foto->foto_url;
            $deleted->foto2_url = $foto->foto2_url;
            //simpan ke dalam tabel order deleted sebelum hapus order
            if($deleted->save()){
                $model->delete();
                alert()->success('Data berhasil di hapus', 'Selamat');
            }else{
                
            alert()->danger('Gagal Menghapus data', 'Peringatan');
            }
            
        }else{
            alert()->danger('Maaf anda tidak bisa mengakses fitur ini', 'Peringatan');
            
        }

        return back();
        
        
    }



    /**
     * 
     */
    public function datatable($date_start, $date_end, $status_ambil, $transfortasi_type, $status_carton)
    {
        $orders = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('statuses');
        // ->with('orderFees');

        if ($status_ambil == '1') {

            // belum di ambil

            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        } elseif ($status_ambil == '2') {

            // sudah di ambil

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            });
        }
        //carton
        if ($status_carton == '1') {

            // belum masuk karton
            $orders = $orders->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('carton_order');
            });
        } elseif ($status_carton == '2') {

            // sudah masuk karton

            $orders = $orders->whereIn('id', function ($query) {
                $query->select('order_id')->from('carton_order');
            });
        }

        if ($date_start != null && $date_end != null) {
            $orders = $orders->whereBetween('date', [$date_start, $date_end]);
        }

        if ($transfortasi_type != 0) {
            $orders = $orders->where('transportation_type', $transfortasi_type);
        }

        $orders = $orders->orderBy('date', 'DESC')
            ->get();

        return Datatables::of($orders)->make(true);
    }

    public function storeApi(Request $request)
    {
        //
        $message = '';
        $success = false;
        $data = $request->all();

        if (!$request->has('input_foto1') || $request->input('input_foto1') == '') {
            return response()->json(['success' => false, 'message' => 'Foto 1 tidak dapat diproses!, silahkan foto lagi', 'data' => null]);
        }

        if (!$request->has('input_foto2') || $request->input('input_foto2') == '') {
            return response()->json(['success' => false, 'message' => 'Foto 2 tidak dapat diproses!, silahkan foto lagi', 'data' => null]);
        }



        // check optional photo
        if ($request->has('input_foto')) {

            $empty_photo = false;
            $empty_photo_message = '';

            foreach ($request->input('input_foto') as $key => $foto) {

                if ($foto == '') {
                    $empty_photo = true;

                    if ($empty_photo_message == '') {
                        $empty_photo_message .= '' . ($key + 3) . '';
                    } else {
                        $empty_photo_message .= ', ' . ($key + 3) . '';
                    }
                }
            }

            if ($empty_photo) {
                return response()->json(['success' => false, 'message' => 'Foto ' . $empty_photo_message . ' tidak dapat diproses!, silahkan foto lagi', 'data' => null]);
            }
        }



        if ($request->has('customer_id') && $request->input('customer_id') != null) {

            if (
                $request->has('subdivision_id') &&
                $request->input('subdivision_id') != null &&
                $request->has('subdivision_id_from') &&
                $request->input('subdivision_id_from') != null
            ) {

                if ($request->has('date') && $request->input('date') != null) {

                    if ($request->has('transportation_type') && $request->input('transportation_type') != null) {

                        $milliseconds = round(microtime(true) * 1000);

                        $data['no_resi'] = 'HBB' . $milliseconds;
                        $data['user_id'] = \Auth::user()->id;

                        $order = Order::create($data);


                        /**
                         * Fee
                         */
                        if ($order) {

                            if ($request->has('fee_type')) {

                                $fee_order = [];

                                foreach ($request->input('fee_type') as $key => $fee) {

                                    array_push($fee_order, [
                                        'order_id'  => $order->id,
                                        'fee_id'    => $fee,
                                        'fee'       => $request->input('fee')[$key]
                                    ]);
                                }

                                DB::table('fee_order')->insert($fee_order);
                            }
                        }

                        /**u
                         * Foto
                         */

                        if ($order) {

                            if ($request->has('input_foto')) {

                                $order_foto = [];

                                foreach ($request->input('input_foto') as $key => $foto) {

                                    $foto_name = $this->uploadImage2($foto, $milliseconds, ($key + 3), 'order_fotos');

                                    array_push($order_foto, [
                                        'order_id'  => $order->id,
                                        'foto'      => $foto_name,
                                    ]);
                                }

                                DB::table('order_fotos')->insert($order_foto);
                            }
                        }


                        /**
                         * Add status
                         */
                        $foto_name = '';
                        $foto_name2 = '';

                        if ($request->has('input_foto1') && $request->input('input_foto1') != '') {

                            $foto_name = $this->uploadImage2($request->input('input_foto1'), $milliseconds, 1, 'order_status');
                        }

                        if ($request->has('input_foto2') && $request->input('input_foto2') != '') {

                            $foto_name2 = $this->uploadImage2($request->input('input_foto2'), $milliseconds, 2, 'order_status');
                        }

                        $status = array(
                            array(
                                'user_id' => \Auth::user()->id,
                                'status_id' => 1,
                                'date' => $request->input('date'),
                                'description' => 'created by system',
                                'foto' => $foto_name,
                                'foto2' => $foto_name2
                            )
                        );
                        $order->statuses()->attach($status);

                        /**
                         * Whatsapp
                         */
                        $phone = '';
                        $customer_id = $request->input('customer_id');
                        $customer = Customer::find($customer_id);
                        if ($customer)
                            $phone = $customer->phone;

                        $text = 'No Resi: ' . $milliseconds;
                        $data = array(
                            'phone' => $phone,
                            'customer'  => $order->customer,
                            'order'  => $order,
                            'text'  => $text
                        );


                        /**  */
                        if ($order) {
                            // $message = 'No resi '. $order->no_resi;
                            $message = 'No resi <a href="' . url('/order/' . $order->id . '/print') . '" target="__blank">' . $order->no_resi . '</a>';
                            $success = true;
                        } else {

                            $message = 'Gagal simpan!';
                            $success = false;
                        }
                    } else {

                        $message = 'Pilih transportasi type (Udara / Laut)!';
                        $success = false;
                    }
                } else {

                    $message = 'Tanggal masih kosong!';
                    $success = false;
                }
            } else {

                $message = 'Tujuan masih kosong!';
                $success = false;
            }
        } else {

            $message = 'Pelanggan tidak terdeteksi! Coba pilih pelanggan lagi';
            $success = false;
        }


        return response()->json(['success' => $success, 'message' => $message, 'data' => $data]);
    }


    public function sendWa($id)
    {
        $order = Order::find($id);

        /**
         * Whatsapp
         */

        $text = 'No Resi: ' . $order->no_resi;
        $data = array(
            'phone' => $order->customer->phone,
            'customer'  => $order->customer,
            'order'  => $order,
            'text'  => $text
        );

        return response()->json(['success' => true, 'message' => '', 'data' => $data]);
    }

    public function updateApi(Request $request, $id)
    {
        //
        $success = true;
        $message = '';

        $data = $request->all();

        DB::beginTransaction();

        try {


            $update = Order::find($id)->update($data);



            /**
             * Fee
             */
            // remove first
            DB::table('fee_order')->where('order_id', $id)->delete();

            if ($request->has('fee_type')) {

                if ($update) {

                    $fee_order = [];

                    foreach ($request->input('fee_type') as $key => $fee) {

                        array_push($fee_order, [
                            'order_id'  => $id,
                            'fee_id'    => $fee,
                            'fee'       => $request->input('fee')[$key]
                        ]);
                    }

                    DB::table('fee_order')->insert($fee_order);
                }
            }

            DB::commit();
        } catch (\Exception $e) {

            $success = false;
            $message = $e->getMessage();

            DB::rollback();
        }

        /**
         * Add status
         */

        return response()->json(['success' => $success, 'message' => $message]);
    }

    public function getByIdApi($id)
    {
        $order = Order::with('subdivision')
            ->with('customer')
            ->with('statuses')
            ->with('orderFees')
            ->where('id', $id)
            ->first();

        return response()->json(['success' => true, 'data' => $order]);
    }
  public function getByIdApi2($id)
    {
        $order = Order::with('subdivision', 'customer', 'statuses', 'orderFees', 'orderFotos')->where('id', $id)->first();
    
        if ($order) {
            $statuses = $order->statuses;
    
            foreach ($statuses as $status) {
                $orderFotos = $order->orderFotos()->where('order_id', $id)->get();
                
                $status->fotos = $orderFotos;
            }
    
            // Berikan respons JSON
            return response()->json(['success' => true, 'data' => $order]);
        }
    
        // Jika order tidak ditemukan, berikan respons JSON bahwa order tidak ditemukan
        return response()->json(['success' => false, 'message' => 'Order not found'], 404);
    }

    public function getByResiApi($id)
    {
        $order = Order::with('subdivision')
            ->with('customer')
            ->with('statuses')
            ->with('orderFees')
            ->with('orderCartons')
            ->where('no_resi', $id)
            ->first();
        $qr = base64_encode(QrCode::format('svg')->size(80)->errorCorrection('H')->generate($order->no_resi));
        return response()->json(['success' => true, 'data' => $order, 'qr' => $qr]);
    }
   

    public function updateStatusBayar($id, $request)
    {
        $order = Order::find($id);

        $status = array(
            array(
                'user_id' => \Auth::user()->id,
                'status_id' => 5,
                'date' => date("Y-m-d"),
                'method_id' => $request->input('method_id'),
                'bank' => $request->input('bank'),
                'description' => 'Sudah di bayarkan',
                'foto' => ''
            )
        );

        $order->statuses()->attach($status);

        return response()->json(['success' => true]);
    }


    public function updateStatusAmbil($id)
    {
        $order = Order::find($id);

        $status = array(
            array(
                'user_id' => \Auth::user()->id,
                'status_id' => 7,
                'date' => date("Y-m-d"),
                'description' => 'Pengambilan',
                'foto' => ''
            )
        );

        $order->statuses()->attach($status);

        return response()->json(['success' => true]);
    }




    /**
     * For carton
     */
    public function getNotMappingCarton($transportation_id, $orders, $type, $subdivision_id)
    {

        if ($orders != 'null') {

            $orders = str_replace("[", "", $orders);
            $orders = str_replace("]", "", $orders);
            $orders = str_replace('"', '', $orders);

            $orders = explode(",", $orders);
        }

        $transportation = null;
        if ($transportation_id != 'null')
            $transportation = Transportation::find($transportation_id);

        $order = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('statuses')
            ->with('orderFees');

        if (User::isAdministrator()) {

            /**
             * Carton pusat 
             * Jika tidak ada di karton pusat
             */

            $order = $order->whereNotIn('id', function ($query) {

                $query->select('order_id')->from('carton_order');
            });
        } else {

            /**
             * Carton cabang
             * Jika tidak ada hanya di karton cabang
             */



            $order = $order->whereNotIn('id', function ($query) {

                // order not in carton cabang

                $query->select('carton_order.order_id')
                    ->from('carton_order')
                    ->join('cartons', 'cartons.id', '=', 'carton_order.carton_id')
                    ->whereIn('cartons.subdivision_id_from', [\Auth::user()->subdivision->id]);
            });

            if ($type == 2) { // carton cabang
                $order = $order->whereIn('id', function ($query) {

                    // order in carton pusat
                    $query->select('carton_order.order_id')
                        ->from('carton_order')
                        ->join('cartons', 'cartons.id', '=', 'carton_order.carton_id')
                        ->where('cartons.subdivision_id_from', '!=', \Auth::user()->subdivision->id);
                });

                $order = $order->where('orders.subdivision_id', \Auth::user()->subdivision->id);
            }

            // belum di karton (untuk karton pengirim) 
            // atau sudah di karton (pengirim) tapi udah sampai (untuk karton tujuan)

            $order = $order->where(function ($q) {
                $q->whereNotIn('id', function ($query) {

                    // order in carton pusat

                    $query->select('carton_order.order_id')
                        ->from('carton_order')
                        ->join('cartons', 'cartons.id', '=', 'carton_order.carton_id');
                    // ->where('cartons.subdivision_id_from', '!=', \Auth::user()->subdivision->id);

                })->orWhereIn('id', function ($query) {
                    $query->select('order_id')->from('order_status')->where('status_id', 4);
                });
            });



            // tapi belum di ambil
            $order = $order->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->where('status_id', 7);
            });
        }


        if ($transportation) {
            $order = $order->where('transportation_type', $transportation->type);
        }

        if ($orders != 'null' && is_array($orders) && count($orders) > 0) {
            $order = $order->whereNotIn('id', $orders);
        }

        if ($subdivision_id != 'null') {
            $order = $order->where('orders.subdivision_id', $subdivision_id);
        }

        $order = $order->orderBy('id', 'DESC')
            ->get();

        return Datatables::of($order)->make(true);
    }


    /**
     * For summery
     * 
     * - jumlah order belum di karton          
     * - jumlah order belum di ambil
     * - jumlah order belum di bayar
     */

    public function getSummary($date_start, $date_end)
    {
        $not_carton = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('carton_order');
        })
            ->whereBetween('date', [$date_start, $date_end])
            ->count();

        $not_taken = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 7);
        })
            ->whereBetween('date', [$date_start, $date_end])
            ->count();

        $not_paid = Order::whereNotIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 5);
        })
            ->whereBetween('date', [$date_start, $date_end])
            ->count();

        $data = [
            'not_carton'    => $not_carton,
            'not_taken'     => $not_taken,
            'not_paid'      => $not_paid
        ];
        return response()->json(['success' => true, 'data' => $data]);
    }


    // public function getStatusByResi($no_resi)
    // {
    //     $statuses = DB::table('orders')
    //         ->join('order_status', 'order_status.order_id', '=', 'orders.id')
    //         ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
    //         ->join('users', 'users.id', '=', 'order_status.user_id')
    //         ->select('order_status.*', 'users.name', 'statuses.name as status_name')
    //         ->where('orders.no_resi', $no_resi)
    //         ->orderBy('statuses.id', 'ASC')
    //         // ->orderBy('order_status.date')
    //         ->orderBy('order_status.id');

    //     /**
    //      * If customer | Status karton tidak dimunculkan di tracking pelanggan
    //      */
    //     // if(!\Auth::user()) {

    //     // $statuses = $statuses->where('order_status.description', 'not like', 'dimasukan ke karton, ID:%');
    //     // }

    //     $statuses = $statuses->get()
    //         ->map(function ($item) {

    //             if ($item->status_id == 1) {
    //                 $fotos = DB::table('order_fotos')->where('order_id', $item->order_id)->get();

    //                 $item->fotos = $fotos;
    //             }

    //             return $item;
    //         });

    //     return response()->json(['success' => true, 'data' => $statuses]);
    // }
    public function getStatusByResi2($no_resi)
        {
            $cacheKey = 'status_by_resi_' . $no_resi;
    
                // Mengambil data dari cache jika sudah ada
                if (Cache::has($cacheKey)) {
                    $statuses = Cache::get($cacheKey);
                    return response()->json(['success' => true, 'data' => $statuses]);
                }
            // Menggunakan query builder untuk join dan memuat data terkait
            $statuses = DB::table('orders')
                ->join('order_status', 'order_status.order_id', '=', 'orders.id')
                ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
                ->join('users', 'users.id', '=', 'order_status.user_id')
                ->select('order_status.*', 'users.name', 'statuses.name as status_name')
                ->where('orders.no_resi', $no_resi)
                ->orderBy('order_status.status_id')
                ->get();
        
            // Memproses setiap item dalam hasil query
           foreach ($statuses as $status) {
                $status->fotos = OrderFoto::where('order_id', $status->order_id)
                 ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)))
                ->get();
            }
        // Menyimpan data ke cache selama 1 jam (misalnya), dapat disesuaikan sesuai kebutuhan
                Cache::put($cacheKey, $statuses, now()->addHours(1));
            // Mengembalikan respons dalam format JSON
            return response()->json(['success' => true, 'data' => $statuses]);
        }
        
        // public function getStatusByResi($no_resi)
        //     {
                
                
        //         // Menggunakan query builder untuk join dan memuat data terkait
        //         $statuses = DB::table('orders')
        //             ->join('order_status', 'order_status.order_id', '=', 'orders.id')
        //             ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
        //             ->join('users', 'users.id', '=', 'order_status.user_id')
        //             ->select('order_status.*', 'users.name', 'statuses.name as status_name')
        //             ->where('orders.no_resi', $no_resi)
        //             ->orderBy('order_status.status_id')
        //             ->get();
            
               
        //         foreach ($statuses as $status) {
        //             $status->fotos = OrderFoto::where('order_id', $status->order_id)
        //              ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)))
        //             ->get();
        //         }
                
               
            
        //         // Mengembalikan respons dalam format JSON
        //         return response()->json(['success' => true, 'data' => $statuses]);
        //     }
            public function getStatusByResi($no_resi)
            {
                // Aktifkan query log untuk memantau kueri yang dieksekusi
                // DB::enableQueryLog();
            
                // Query untuk mendapatkan status berdasarkan no_resi
                $statuses = DB::table('orders')
                    ->join('order_status', 'order_status.order_id', '=', 'orders.id')
                    ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
                    ->join('users', 'users.id', '=', 'order_status.user_id')
                    ->leftJoin('order_fotos', 'order_fotos.order_id', '=', 'order_status.order_id')
                    
                    ->select('order_status.*', 'users.name', 'statuses.name as status_name')
                    ->where('orders.no_resi', $no_resi)
                    ->orderBy('order_status.status_id')
                    ->orderBy('order_status.updated_at', 'desc') // Urutkan berdasarkan updated_at terbaru
                    ->get();
            
                // Mengumpulkan order_id untuk eager loading OrderFoto
                $orderIds = $statuses->pluck('order_id')->unique();
            
                // Eager loading OrderFoto berdasarkan order_id yang unik
               $orderFotos = OrderFoto::whereIn('order_id', $orderIds)
                                        ->where(function ($query) use ($statuses) {
                                            foreach ($statuses as $status) {
                                                $query->orWhere(function ($q) use ($status) {
                                                    $q->where('order_id', $status->order_id)
                                                      ->whereDate('updated_at', '=', date('Y-m-d', strtotime($status->updated_at)));
                                                });
                                            }
                                        })
                                        ->get()
                                        ->groupBy('order_id');
            
                // Assign OrderFoto ke masing-masing status
                foreach ($statuses as $status) {
                    $status->fotos = $orderFotos[$status->order_id] ?? collect(); // Menggunakan collection kosong jika tidak ada OrderFoto
                }
            
                // Mengembalikan respons dalam format JSON
                return response()->json(['success' => true, 'data' => $statuses]);
            
                // Contoh untuk memantau query log jika diperlukan
                // $queries = DB::getQueryLog();
                // dd($queries);
            }
       

   





    /**
     * Price
     */
    public function getFees()
    {
        $prices = Fee::all();

        return response()->json(['success' => true, 'data' => $prices]);
    }








    /**
     * Status
     */
    public function storeStatus(Request $request)
    {

        $message = '';
        $success = true;

        $order = Order::find($request->input('order_id'));

        if ($order && $request->has('status_id')) {

            foreach ($request->input('status_id') as $idx => $status_id) {

                $milliseconds = round(microtime(true) * 1000);

                $foto_name = '';
                $foto_name2 = '';

                if ($idx == 0) {

                    if ($request->has('input_foto1') && $request->input('input_foto1') != '') {

                        $foto_name = $this->uploadImage2($request->input('input_foto1'), $milliseconds, 1, 'order_status');
                    }

                    if ($request->has('input_foto2') && $request->input('input_foto2') != '') {

                        $foto_name2 = $this->uploadImage2($request->input('input_foto2'), $milliseconds, 2, 'order_status');
                    }
                }
                 if(\auth::user()->role==5){ 
                    $penyerahan = ' Barang telah diantar oleh kurir';
                 }else{
                     $penyerahan = ' Barang telah diberikan oleh karyawan';
                 }
                $status = array(
                    array(
                        'user_id' => \Auth::user()->id,
                        'status_id' => $status_id, // $request->input('status_id'),
                        'date' => $request->input('date'),
                        'method_id' => $request->input('method_id'),
                        'bank' => $request->input('bank'),
                        'description' => $request->input('description') . $penyerahan,
                        'foto' => $foto_name,
                        'foto2' => $foto_name2
                    )
                );

                $order->statuses()->attach($status);
            }
            // alert()->success('Data berhasil di tambah', 'Selamat');

            // return back();

        } else {

            // alert()->error('Data Gagal di tambah', 'Oops!');

            // return back();

            $message = 'Tidak ada status yang dipilih';
            $success = false;
        }


        return response()->json(['success' => $success, 'message' => $message]);
    }


    public function destroyStatus($id)
    {
        //
        $model = DB::table('order_status')->where('id', $id);
        $model->delete();

        return response()->json(['success' => true]);
    }


    public function setSendBill($id)
    {
        $order = Order::find($id);
        $order->is_send_bill = 1;
        $save = $order->save();

        return response()->json(['success' => $save]);
    }




    public function status()
    {
        //
        return view('pages/order/status');
    }


    /**
     * 
     */
    public function uploadImage2($img, $milliseconds, $urutan, $table)
    {
        $ext = '';

        if (strpos($img, 'data:image/jpeg;base64,') === 0) {
            $img = str_replace('data:image/jpeg;base64,', '', $img);
            $ext = '.jpg';
        }

        if (strpos($img, 'data:image/png;base64,') === 0) {
            $img = str_replace('data:image/png;base64,', '', $img);
            $ext = '.png';
        }

        $img = str_replace(' ', '+', $img);
        $img_data = base64_decode($img);

        $foto_name = $milliseconds . '_' . $urutan . '' . $ext;
        $file = 'img/fotos/' . $foto_name;


        // upload to gooleDrive
        UploadImage::dispatch($foto_name, $img, $table)->delay(now()->addSeconds(2));

        // upload to server
        // if (file_put_contents($file, $img_data)) {
        //     $message = 'Foto gagal disimpan';
        // }
        if (!file_put_contents($file, $img_data)) {
            throw new \Exception('Gagal menyimpan gambar di server lokal.');
        }

        return $foto_name;
    }


    public function export($carton_id)
    {
        $carton = Carton::find($carton_id);

        return Excel::download(new OrdersExport($carton_id), 'laporan_karton_' . $carton->name . '_' . $carton->date . '.xlsx');
    }

    public function exportByDate($date, $type, $transportation_type, $subdivision_id)
    {
        $type_name = '';

        if ($type == 1) {
            $type_name = 'tanggal_diinput';
        } elseif ($type == 2) {
            $type_name = 'tanggal_diambil';
        } elseif ($type == 3) {
            $type_name = 'tanggal_dibayar';
        }

        return Excel::download(new OrderByDateExport($date, $type, $transportation_type, $subdivision_id), 'laporan_jastip_' . $date . '_' . $type_name . '.xlsx');
    }



    public function print($id)
    {
        //
        $order = Order::with('subdivision')
            ->with('customer')
            ->with('statuses')
            ->with('orderFees')
            ->where('id', $id)
            ->first();
        $qr = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate($order->no_resi));
        $pdf = PDF::loadview('pages/order/print', ['order' => $order, 'qr' => $qr])->setPaper(array(0, 0, 160, 370));
        // return $pdf->download('order_'.$id);
        return $pdf->stream('order_' . $id . '.pdf');
    }


    /**
     * 
     */
    public function getImage($imageName)
    {
        $contents = collect(Storage::disk('google')->listContents('1MaX_EnAOsVOyChAfMs8UM6b_3KB7_iB6/', false));
        $file = $contents
            ->where('type', '=', 'file')
            ->where('filename', '=', pathinfo($imageName, PATHINFO_FILENAME))
            ->where('extension', '=', pathinfo($imageName, PATHINFO_EXTENSION))
            ->first();

        $image = Storage::disk('google')->get($file['path']);

        return response($image)->header('Content-Type', 'image/png');
    }
    






    /**
     * Cleanup
     */
    // 3 month
    public function cleanupImageFile()
    {
        $dateOneMonth = Carbon::now()->subMonths(3);
        $destinationPath = public_path('/img/fotos');
        $countImage = 0;

        $doneOneMonthOrders = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 7);
        })
            ->where('created_at', '<', $dateOneMonth)
            ->get();

        foreach ($doneOneMonthOrders as $order) {

            $statuses = DB::table('order_status')
                ->where('order_id', $order->id)
                ->get();;

            $fotos = DB::table('order_fotos')
                ->where('order_id', $order->id)
                ->get();

            foreach ($statuses as $statuse) {
                File::delete($destinationPath . '/' . $statuse->foto);
                File::delete($destinationPath . '/' . $statuse->foto2);

                $countImage++;
            }

            foreach ($fotos as $foto) {
                File::delete($destinationPath . '/' . $foto->foto);

                $countImage++;
            }
        }

        $message = $countImage . ' Image has been deleted';

        return response()->json(['success' => true, 'message' => $message]);
    }

    // 3 month
    public function cleanupOrder()
    {
        $dateMonth = Carbon::now()->subMonths(3);

        $doneMonthOrders = Order::whereIn('id', function ($query) {
            $query->select('order_id')->from('order_status')->where('status_id', 7);
        })
            ->where('created_at', '<', $dateMonth)
            ->delete();

        $message = 'Data berhasil di delete';


        // check carton empty
        $cartons = Carton::whereNotIn('id', function ($query) {
            $query->select('carton_id')->from('carton_order');
        })
            ->where('created_at', '<', $dateMonth)
            ->delete();

        return response()->json(['success' => true, 'message' => $message]);
    }
    public function grafikUdaraApi()
    {
        $dateS = Carbon::now()->startOfMonth()->subMonth(12);
        $dateE = Carbon::now();


        $data_sudah_udara = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_sudah_udara'))
            ->where('transportation_type', '1')
            ->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->whereBetween('date',[$dateS,$dateE])
            ->groupBy('date')
            ->get();

        $data_belum_udara = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_belum_udara'))
            ->where('transportation_type', '1')
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->whereBetween('date',[$dateS,$dateE])
            ->groupBy('date')
            ->get();
            
        $data_sudah_laut = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_sudah_laut'))
            ->where('transportation_type', '2')
            ->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->whereBetween('date',[$dateS,$dateE])
            ->groupBy('date')
            ->get();

        $data_belum_laut = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_belum_laut'))
            ->where('transportation_type', '2')
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->whereBetween('date',[$dateS,$dateE])
            ->groupBy('date')
            ->get();

        $data = [$data_belum_udara, $data_sudah_udara,$data_belum_laut,$data_sudah_laut];

        return response()->json($data);
    }
    public function grafikLautApi()
    {


        $data_sudah = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_sudah'))
            ->where('transportation_type', '2')
            ->whereIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->groupBy('date')
            ->get();

        $data_belum = DB::table('orders')
            ->select(DB::raw('date ,count(*) as jumlah_belum'))
            ->where('transportation_type', '2')
            ->whereNotIn('id', function ($query) {
                $query->select('order_id')->from('order_status')->whereIn('status_id', [7]);
            })
            ->groupBy('date')
            ->get();

        $data = [$data_belum, $data_sudah];

        return response()->json($data);
    }
    public function getUpdateStatus($resi)
    {
        $order = Order::with('subdivision')
            ->with('customer')
            ->with('orderCartons')
            ->with('statuses')
            ->with('orderFees')
            ->where('no_resi', $resi);

        // $order = $order->whereNotIn('id', function ($query) {

        //     // order not in carton cabang

        //     $query->select('carton_order.order_id')
        //         ->from('carton_order')
        //         ->join('cartons', 'cartons.id', '=', 'carton_order.carton_id')
        //         ->whereIn('cartons.subdivision_id_from', [\Auth::user()->subdivision->id]);
        // });

        $order = $order->orderBy('id', 'DESC')
            ->first();

        return response()->json(['success' => true, 'data' => $order]);
    }
    public function simpanFoto($img, $milliseconds, $urutan)
        {
            // Mendapatkan ekstensi file
            $ext = $img->getClientOriginalExtension();
        
            // Membaca data file gambar sebagai base64
            $imgData = base64_encode(file_get_contents($img));
        
            // Menyimpan file gambar ke direktori lokal
            $namaFile =  $milliseconds . '_' . $urutan . '.' . $ext;
            $img->move(public_path('img/fotos'), $namaFile);
        
            // Mengirimkan tugas ke antrian dengan data yang sudah di-decode
            UploadImage::dispatch($namaFile, $imgData, 'order_status')->delay(now()->addSeconds(2));
            
            return $namaFile;
        }
    public function simpanFoto2($img, $milliseconds, $urutan)
    {
        $img_data = file_get_contents($img->getPathname());
        $namaFile =  $milliseconds . '_' . $urutan . '.' . $img->getClientOriginalExtension();

        $file = 'img/fotos/' . $namaFile;

        if (file_put_contents($file, $img_data)) {

            $message = 'Foto gagal disimpan';
        }
         // upload to gooleDrive
        UploadImage::dispatch($foto_name, $img, 'order_status')->delay(now()->addSeconds(2));
        return $namaFile;
    }
    public function storeUpdateStatus(Request $request)
    {
        $milliseconds = round(microtime(true) * 1000);
        $message = 'Gagal menyimpan data';
        $alert  = 'alert-danger';
        $foto_terima  = $request->file('foto_terima');
        $foto_bayar = $request->file('foto_bayar');
        $method_id = $request->input('method_id');
        $bank = $request->input('bank');
        $orders = $request->input('id_order');
        $foto_pembayaran = null;
        $foto_diterima = null;
        if ($foto_bayar !== null) {
             $foto_pembayaran = $this->simpanFoto($foto_bayar, $milliseconds, 2);
        }
         if ($foto_terima !== null) {
            $foto_diterima = $this->simpanFoto($foto_terima, $milliseconds, 1);
        }
        if (isset($orders)) {
            foreach ($orders as $order_id) {
                $cek_diterima = Orderstatus::where('order_id', $order_id)->whereIn('status_id', [7])->count();
                $cek_sampai = Orderstatus::where('order_id', $order_id)->whereIn('status_id', [4])->count();
                $cek_siap_diambil = Orderstatus::where('order_id', $order_id)->whereIn('status_id', [6])->count();
                $cek_pembayaran = Orderstatus::where('order_id', $order_id)->whereIn('status_id', [5])->count();
                // foto
                if ($request->hasFile('foto_bayar') != null) {
                    $order_fotos = new OrderFoto();
                    $order_fotos->order_id = $order_id;
                    $order_fotos->foto =  $foto_pembayaran;
                }
                if ($request->hasFile('foto_terima') != null) {
                    $order_fotos = new OrderFoto();
                    $order_fotos->order_id = $order_id;
                    $order_fotos->foto =  $foto_diterima;
                }
                 if ($request->input('pemabayaran_only') == 'on'   ) {
                     if($cek_pembayaran == 0){
                         
                        $order_status = new Orderstatus();
                        $order_status->user_id = Auth::user()->id;
                        $order_status->order_id = $order_id;
                        $order_status->status_id = 5;
                        $order_status->method_id = $method_id;
                        $order_status->bank = $bank;
                        if ($request->hasFile('foto_bayar') != null) {
                            $order_status->foto =  $foto_pembayaran;
                        }
                        $order_status->date = date('Y-m-d');
                        $order_status->description = 'Pembayaran telah diterima';
                        $order_status->save();
                     }
                } else {
                    if ($cek_sampai == 0) {
                        $order_status = new Orderstatus();
                        $order_status->user_id = Auth::user()->id;
                        $order_status->order_id = $order_id;
                        $order_status->status_id = 4;
                        $order_status->date = date('Y-m-d');
                        $order_status->description = 'Telah sampai cabang tujuan';
                        $order_status->save();
                    }
                    if ($cek_pembayaran == 0) {
                        $order_status = new Orderstatus();
                        $order_status->user_id = Auth::user()->id;
                        $order_status->order_id = $order_id;
                        $order_status->status_id = 5;
                        $order_status->method_id = $method_id;
                        $order_status->bank = $bank;
                        if ($request->hasFile('foto_bayar') != null) {
                            $order_status->foto =  $foto_pembayaran;
                        }
                        $order_status->date = date('Y-m-d');
                        $order_status->description = 'Pembayaran diterima saat pengambilan';
                        $order_status->save();
                    }
                    if ($cek_siap_diambil == 0) {
                        $order_status = new Orderstatus();
                        $order_status->user_id = Auth::user()->id;
                        $order_status->order_id = $order_id;
                        $order_status->status_id = 6;
                        $order_status->date = date('Y-m-d');
                        $order_status->description = 'Barang siap di ambil';
                        $order_status->save();
                    }
                    if ($cek_diterima == 0) {
                        $order_status = new Orderstatus();
                        $order_status->user_id = Auth::user()->id;
                        $order_status->order_id = $order_id;
                        $order_status->status_id = 7;
                        $order_status->method_id = $method_id;
                        $order_status->bank = $bank;
                        if ($request->hasFile('foto_terima') != null) {
                            $order_status->foto =  $foto_diterima;
                        }
                        $order_status->date = date('Y-m-d');
                        $order_status->description = 'Peket telah diterima';
                        $order_status->save();
                    }
                }
                     $alert  = 'alert-success';
                     $message = 'berhasil menyimpan data paket';
            }
           
        }
        return response()->json(['alert' => $alert, 'message' => $message]);
    }
}

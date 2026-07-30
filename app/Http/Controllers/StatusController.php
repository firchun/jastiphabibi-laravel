<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Status;
use App\Models\Orderstatus;
use App\Models\OrderFoto;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
// use Illuminate\Support\Facades\Storage;

use App\Jobs\UploadImage;

use SweetAlert;
use DataTables;
use Image;
use Storage;
use Carbon\Carbon;

use function PHPUnit\Framework\at;

class StatusController extends Controller
{
     public function __construct()
    {
        // Ambil user yang sedang login
        $user = Auth::user();
    
        // Periksa jika user ada dan role tidak termasuk dalam 1, 2, 3, 4, atau 5
        if ($user && !in_array($user->role, [1, 2, 3])) {
            Auth::logout(); // Logout user
            redirect('/login')->with('error', 'Anda tidak memiliki akses.'); // Redirect ke halaman login dengan pesan error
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
        $statuses = Status::all();

        return view('pages/status/index', ["statuses" => $statuses]);
    }
    public function sistem()
    {
         //cek upload foto
        $oneWeekAgo = Carbon::now()->subWeek()->format('Y-m-d');
         $gagal_upload_tambahan = OrderFoto::whereNotNull('foto')
                                        ->whereNull('foto_url')
                                         ->orderBy('id', 'asc')
                                        ->where('updated_at', '>=', $oneWeekAgo);
         $gagal_upload_pembayaran = Orderstatus::where('status_id', 5)
                                        ->whereNotNull('foto')
                                        ->whereNull('foto_url')
                                         ->orderBy('id', 'asc')
                                        ->where('date', '>=', $oneWeekAgo);
         $gagal_upload = Orderstatus::where('status_id', 7)
                                        ->whereNotNull('foto')
                                        ->whereNull('foto_url')
                                         ->orderBy('id', 'asc')
                                        ->where('date', '>=', $oneWeekAgo);
         $gagal_upload_input = Orderstatus::where('status_id', 1)
                                        ->whereNotNull('foto')
                                        ->whereNull('foto_url')
                                         ->orderBy('id', 'asc')
                                        ->where('date', '>=', $oneWeekAgo);
         $berhasil_upload_tambahan = OrderFoto::whereNotNull('foto_url')
                                        ->where('updated_at', '>=', $oneWeekAgo)
                                        ->count();
         $berhasil_upload_pembayaran = Orderstatus::where('status_id', 5)
                                        ->whereNotNull('foto_url')
                                        ->where('date', '>=', $oneWeekAgo)
                                        ->count();
         $berhasil_upload = Orderstatus::where('status_id', 7)
                                        ->whereNotNull('foto_url')
                                        ->where('date', '>=', $oneWeekAgo)
                                        ->count();
         $berhasil_upload_input = Orderstatus::where('status_id', 1)
                                        ->whereNotNull('foto_url')
                                        ->where('date', '>=', $oneWeekAgo)
                                        ->count();
        $gagal_upload_size_tambahan = 0;
        //hitung size pada server
        foreach ($gagal_upload_tambahan->get() as $item) {
            $foto_path = public_path('img/fotos/' . $item->foto);
            if (file_exists($foto_path)) {
                $gagal_upload_size_tambahan += File::size($foto_path);
            }
            
        }
        $gagal_upload_size_pembayaran = 0;
        //hitung size pada server
        foreach ($gagal_upload_pembayaran->get() as $item) {
            $foto_path = public_path('img/fotos/' . $item->foto);
            if (file_exists($foto_path)) {
                $gagal_upload_size_pembayaran += File::size($foto_path);
            }
            $foto_path2 = public_path('img/fotos/' . $item->foto2);
            if (file_exists($foto_path2)) {
                $gagal_upload_size_pembayaran += File::size($foto_path2);
            }
        }
        $gagal_upload_size_input = 0;
        //hitung size pada server
        foreach ($gagal_upload_input->get() as $item) {
            $foto_path = public_path('img/fotos/' . $item->foto);
            if (file_exists($foto_path)) {
                $gagal_upload_size_input += File::size($foto_path);
            }
            $foto_path2 = public_path('img/fotos/' . $item->foto2);
            if (file_exists($foto_path2)) {
                $gagal_upload_size_input += File::size($foto_path2);
            }
        }
        $gagal_upload_size = 0;
        //hitung size pada server
        foreach ($gagal_upload->get() as $item) {
            $foto_path = public_path('img/fotos/' . $item->foto);
            if (file_exists($foto_path)) {
                $gagal_upload_size += File::size($foto_path);
            }
            $foto_path2 = public_path('img/fotos/' . $item->foto2);
            if (file_exists($foto_path2)) {
                $gagal_upload_size += File::size($foto_path2);
            }
        }


        return view('pages/sistem/index', [
            "gagal_upload"=> $gagal_upload->count(),
            "gagal_upload_pembayaran"=>  $gagal_upload_pembayaran->count(),
            "gagal_upload_size_pembayaran" => $gagal_upload_size_pembayaran,
            "gagal_upload_tambahan"=>  $gagal_upload_tambahan->count(),
            "gagal_upload_size_tambahan" => $gagal_upload_size_tambahan,
            "gagal_upload_input"=>  $gagal_upload_input->count(),
            "gagal_upload_size_input" => $gagal_upload_size_input,
            "gagal_upload_size" => $gagal_upload_size,
            "berhasil_upload"=> $berhasil_upload,
            "berhasil_upload_input"=> $berhasil_upload_input,
            "berhasil_upload_tambahan"=> $berhasil_upload_tambahan,
            "berhasil_upload_pembayaran"=> $berhasil_upload_pembayaran,
            ]);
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
        $data = $request->all();
        Status::create($data);

        alert()->success('Data berhasil di tambah', 'Selamat');

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        $status = Status::find($id);

        return view('pages/status/edit', ["status" => $status]);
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
        Status::find($id)->update($request->all());

        alert()->success('Data berhasil di update', 'Selamat');

        // return back();
        return redirect('/status');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $model = Status::find($id);
        $model->delete();

        alert()->success('Data berhasil di hapus', 'Selamat');

        return back();
    }

    /**
     * 
     */
    public function getAll()
    {
        $statuses = Status::all();

        return response()->json(['success' => true, 'data' => $statuses]);
    }


    public function terimabarang()
    {
        // $methods = PaymentMethod::pluck('name', 'id');
        $methods = PaymentMethod::where('subdivision_id', 0)
            ->orWhere('subdivision_id', \Auth::user()->subdivision->id)
            ->pluck('name', 'id');
        return view('pages/status/terimabarang', [
            "methods" => $methods,
        ]);
    }  
    public function upload_drive_pembayaran()
        {
            $limit = 30;
            $max_limit = 450; // Batas maksimal jumlah foto yang bisa diupdate
        
            // Lakukan iterasi hingga mencapai batas maksimal atau tidak ada lagi file yang bisa diupload
            while ($limit <= $max_limit) {
                $gagal_upload = Orderstatus::where('status_id', 5)
                                            ->whereNotNull('foto')
                                            ->whereNull('foto_url')
                                             ->orderBy('id', 'asc')
                                            ->limit($limit)
                                            ->get();
                                            
                $berhasil_upload = Orderstatus::where('status_id', 5)
                                        ->whereNotNull('foto_url')
                                        ->limit($limit)
                                         ->orderBy('id', 'asc')
                                        ->get();
        
                // Jika tidak ada lagi file yang bisa diupload, keluar dari loop
                if ($gagal_upload->isEmpty()) {
                    break;
                }
        
                // Jumlah update berhasil
                $jumlah_berhasil_diupdate = 0;
        
                // Hapus foto pada server untuk yang berhasil diupload
                foreach ($berhasil_upload as $item) {
                    if ($item->foto_url) {
                        $foto_name = basename($item->foto_url);
                        $foto_path = public_path('img/fotos/' . $foto_name);
                        if (file_exists($foto_path)) {
                            unlink($foto_path);
                        }
                    }
                    if ($item->foto2_url) {
                        $foto_name2 = basename($item->foto2_url);
                        $foto_path2 = public_path('img/fotos/' . $foto_name2);
                        if (file_exists($foto_path2)) {
                            unlink($foto_path2);
                        }
                    }
                }
        
                // Upload ulang untuk yang gagal
                foreach ($gagal_upload as $item) {
                    $foto_path = public_path('img/fotos/' . $item->foto);
                    $foto_path2 = public_path('img/fotos/' . $item->foto2);
        
                    try {
                        if (file_exists($foto_path)) {
                            $img_data = file_get_contents($foto_path);
                            Storage::disk('google')->put($item->foto, $img_data, 'public');
                            $url = Storage::disk('google')->url($item->foto);
                            $item->foto_url = $url;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                        if (file_exists($foto_path2)) {
                            $img_data2 = file_get_contents($foto_path2);
                            Storage::disk('google')->put($item->foto2, $img_data2, 'public');
                            $url2 = Storage::disk('google')->url($item->foto2);
                            $item->foto2_url = $url2;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                    } catch (\Exception $e) {
                        // Tangani error jika terjadi
                        // Misalnya, catat log error
                        \Log::error('Gagal mengupload foto dengan ID ' . $item->id . ' ke Google Drive: ' . $e->getMessage());
                        // Lanjutkan dengan item berikutnya
                        continue;
                    }
                }
        
                // Jika sudah mencapai batas maksimal, keluar dari loop
                if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
                    break;
                }
        
                // Naikkan batas limit untuk iterasi berikutnya
                $limit += 30;
            }
        
            // Jika jumlah berhasil diupdate sama dengan 0 dan limit sudah maksimal (500), tampilkan pesan
            if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
                return response()->json(['message' => 'File foto pembayaran telah kosong pada server']);
            }
        
            return response()->json(['message' => 'Berhasil Upload ulang foto pembayaran sebanyak : ' . $jumlah_berhasil_diupdate . ' Items Foto', 'limit' => $limit]);
        }
    public function upload_drive_input()
        {
            $limit = 30;
            $max_limit = 450; // Batas maksimal jumlah foto yang bisa diupdate
        
            // Lakukan iterasi hingga mencapai batas maksimal atau tidak ada lagi file yang bisa diupload
            while ($limit <= $max_limit) {
                $gagal_upload = Orderstatus::where('status_id', 1)
                                            ->whereNotNull('foto')
                                            ->whereNull('foto_url')
                                             ->orderBy('id', 'asc')
                                            ->limit($limit)
                                            ->get();
                                            
                $berhasil_upload = Orderstatus::where('status_id', 1)
                                        ->whereNotNull('foto_url')
                                        ->limit($limit)
                                         ->orderBy('id', 'asc')
                                        ->get();
        
                // Jika tidak ada lagi file yang bisa diupload, keluar dari loop
                if ($gagal_upload->isEmpty()) {
                    break;
                }
        
                // Jumlah update berhasil
                $jumlah_berhasil_diupdate = 0;
        
                // Hapus foto pada server untuk yang berhasil diupload
                foreach ($berhasil_upload as $item) {
                    if ($item->foto_url) {
                        $foto_name = basename($item->foto_url);
                        $foto_path = public_path('img/fotos/' . $foto_name);
                        if (file_exists($foto_path)) {
                            unlink($foto_path);
                        }
                    }
                    if ($item->foto2_url) {
                        $foto_name2 = basename($item->foto2_url);
                        $foto_path2 = public_path('img/fotos/' . $foto_name2);
                        if (file_exists($foto_path2)) {
                            unlink($foto_path2);
                        }
                    }
                }
        
                // Upload ulang untuk yang gagal
                foreach ($gagal_upload as $item) {
                    $foto_path = public_path('img/fotos/' . $item->foto);
                    $foto_path2 = public_path('img/fotos/' . $item->foto2);
        
                    try {
                        if (file_exists($foto_path)) {
                            $img_data = file_get_contents($foto_path);
                            Storage::disk('google')->put($item->foto, $img_data, 'public');
                            $url = Storage::disk('google')->url($item->foto);
                            $item->foto_url = $url;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                        if (file_exists($foto_path2)) {
                            $img_data2 = file_get_contents($foto_path2);
                            Storage::disk('google')->put($item->foto2, $img_data2, 'public');
                            $url2 = Storage::disk('google')->url($item->foto2);
                            $item->foto2_url = $url2;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                    } catch (\Exception $e) {
                        // Tangani error jika terjadi
                        // Misalnya, catat log error
                        \Log::error('Gagal mengupload foto dengan ID ' . $item->id . ' ke Google Drive: ' . $e->getMessage());
                        // Lanjutkan dengan item berikutnya
                        continue;
                    }
                }
        
                // Jika sudah mencapai batas maksimal, keluar dari loop
                if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
                    break;
                }
        
                // Naikkan batas limit untuk iterasi berikutnya
                $limit += 30;
            }
        
            // Jika jumlah berhasil diupdate sama dengan 0 dan limit sudah maksimal (500), tampilkan pesan
            if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
                return response()->json(['message' => 'File foto input telah kosong pada server']);
            }
        
            return response()->json(['message' => 'Berhasil Upload ulang foto inputan sebanyak : ' . $jumlah_berhasil_diupdate . ' Items Foto', 'limit' => $limit]);
        }
    public function upload_drive_terima()
        {
                $limit = 50;
            // $max_limit = 450; // Batas maksimal jumlah foto yang bisa diupdate
        
            // // Lakukan iterasi hingga mencapai batas maksimal atau tidak ada lagi file yang bisa diupload
            // while ($limit <= $max_limit) {
                $gagal_upload = Orderstatus::where('status_id', 7)
                                            ->whereNotNull('foto')
                                            ->whereNull('foto_url')
                                             ->orderBy('id', 'asc')
                                            ->limit($limit)
                                            ->get();
                                            
                $berhasil_upload = Orderstatus::where('status_id', 7)
                                        ->whereNotNull('foto_url')
                                        ->limit($limit)
                                         ->orderBy('id', 'asc')
                                        ->get();
        
                // Jika tidak ada lagi file yang bisa diupload, keluar dari loop
                // if ($gagal_upload->isEmpty()) {
                //     break;
                // }
        
                // Jumlah update berhasil
                $jumlah_berhasil_diupdate = 0;
        
                // Hapus foto pada server untuk yang berhasil diupload
                foreach ($berhasil_upload as $item) {
                    if ($item->foto_url) {
                        $foto_name = basename($item->foto_url);
                        $foto_path = public_path('img/fotos/' . $foto_name);
                        if (file_exists($foto_path)) {
                            unlink($foto_path);
                        }
                    }
                    if ($item->foto2_url) {
                        $foto_name2 = basename($item->foto2_url);
                        $foto_path2 = public_path('img/fotos/' . $foto_name2);
                        if (file_exists($foto_path2)) {
                            unlink($foto_path2);
                        }
                    }
                }
        
                // Upload ulang untuk yang gagal
                foreach ($gagal_upload as $item) {
                    $foto_path = public_path('img/fotos/' . $item->foto);
                    $foto_path2 = public_path('img/fotos/' . $item->foto2);
        
                    try {
                        if (file_exists($foto_path)) {
                            $img_data = file_get_contents($foto_path);
                            Storage::disk('google')->put($item->foto, $img_data, 'public');
                            $url = Storage::disk('google')->url($item->foto);
                            $item->foto_url = $url;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                        if (file_exists($foto_path2)) {
                            $img_data2 = file_get_contents($foto_path2);
                            Storage::disk('google')->put($item->foto2, $img_data2, 'public');
                            $url2 = Storage::disk('google')->url($item->foto2);
                            $item->foto2_url = $url2;
                            $item->save();
                            $jumlah_berhasil_diupdate++;
                        }
                    } catch (\Exception $e) {
                        // Tangani error jika terjadi
                        // Misalnya, catat log error
                        \Log::error('Gagal mengupload foto dengan ID ' . $item->id . ' ke Google Drive: ' . $e->getMessage());
                        // Lanjutkan dengan item berikutnya
                        continue;
                    }
                }
        
                // Jika sudah mencapai batas maksimal, keluar dari loop
            //     if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
            //         break;
            //     }
        
            //     // Naikkan batas limit untuk iterasi berikutnya
            //     $limit += 30;
            // }
        
            // // Jika jumlah berhasil diupdate sama dengan 0 dan limit sudah maksimal (500), tampilkan pesan
            // if ($jumlah_berhasil_diupdate == 0 && $limit >= $max_limit) {
            //     return response()->json(['message' => 'File foto penerimaan telah kosong pada server']);
            // }
        
            return response()->json(['message' => 'Berhasil Upload ulang foto penerimaan sebanyak : ' . $jumlah_berhasil_diupdate . ' Items Foto', 'limit' => $limit]);
        }
       public function HapusDrive($tanggal_awal, $tanggal_akhir)
            {
                try {
                    $orderStatus = Orderstatus::where('status_id', '=', 1)
                        ->whereNotNull('foto_url')
                        ->where('date', '>=', $tanggal_awal)
                        ->where('date', '<=', $tanggal_akhir)
                        ->latest()
                        ->limit(500)
                        ->get();
            
                    foreach ($orderStatus as $item) {
                        $fileName = $item->foto;
                        $this->hapusFotoGoogleDrive($fileName);
                    }
            
                    return response()->json(['message' => 'Berhasil menghapus foto dari Google Drive']);
                } catch (\Exception $e) {
                    // \Log::error('Error saat menghapus foto dari Google Drive: ' . $e->getMessage());
                    return response()->json(['message' => 'Terjadi kesalahan saat menghapus foto dari Google Drive'], 500);
                }
            }

        
        public function hapusFotoGoogleDrive($fileName)
            {
                try {
                    // Hapus file dari Google Drive
                    Storage::disk('google')->delete($fileName);
            
                    return true; // Berhasil menghapus file
                } catch (\Exception $e) {
                    // Tangani error jika terjadi
                    \Log::error('Gagal menghapus file ' . $fileName . ' dari Google Drive: ' . $e->getMessage());
                    return false; // Gagal menghapus file
                }
            }
     public function total_drive()
        {
            // Coba dulu mendapatkan hasil dari cache
            $totalDrive = Cache::remember('total_drive_size', now()->addHours(1), function () {
                // Ambil daftar semua file di direktori root disk 'google'
                $files = Storage::disk('google')->allFiles('');
        
                $totalBytes = 0;
        
                // Menghitung total ukuran semua file
                foreach ($files as $file) {
                    $totalBytes += Storage::disk('google')->size($file);
                }
        
                // Konversi total bytes ke gigabytes
                return $totalBytes / (1024 * 1024 * 1024);
            });
        
            return response()->json(['total' => $totalDrive]);
        }
       public function totalStorage()
        {
            $directory = public_path('img/fotos');
            $directory2 = 'img/fotos';
            $totalBytes = 0;
            $totalBytes2 = 0;
        
            // Mendapatkan daftar file dalam direktori
            $files = scandir($directory);
            $files2 = scandir($directory2);
        
            // Iterasi semua file dalam direktori
            foreach ($files as $file) {
                // Jika file adalah file biasa (bukan . atau ..)
                if ($file !== '.' && $file !== '..') {
                    $filePath = $directory . DIRECTORY_SEPARATOR . $file;
        
                    // Cek apakah file bisa diakses dan punya size
                    if (is_file($filePath) && is_readable($filePath)) {
                        // Ambil ekstensi file
                        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
        
                        // Cek apakah ekstensi file adalah jpg, jpeg, atau png
                        if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png'])) {
                            // Menambahkan ukuran file ke total bytes
                            $totalBytes += filesize($filePath);
                        }
                    }
                }
            }
            foreach ($files2 as $file) {
                // Jika file adalah file biasa (bukan . atau ..)
                if ($file !== '.' && $file !== '..') {
                    $filePath = $directory2 . DIRECTORY_SEPARATOR . $file;
        
                    // Cek apakah file bisa diakses dan punya size
                    if (is_file($filePath) && is_readable($filePath)) {
                        // Ambil ekstensi file
                        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
        
                        // Cek apakah ekstensi file adalah jpg, jpeg, atau png
                        if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png'])) {
                            // Menambahkan ukuran file ke total bytes
                            $totalBytes2 += filesize($filePath);
                        }
                    }
                }
            }
        
            // Konversi total bytes ke megabytes
            $totalStorageMB = $totalBytes / (1024 * 1024);
            $totalStorageMB2 = $totalBytes2 / (1024 * 1024);
        
            // Bulatkan hasil totalStorageMB menjadi dua angka di belakang koma
            $totalStorageMB = round($totalStorageMB, 2);
            $totalStorageMB2 = round($totalStorageMB2, 2);
        
            return response()->json(['total_storage' => $totalStorageMB,'total_storage2' => $totalStorageMB2]);
        }

      public function terimabarang_new()

    {
      
       
        // $methods = PaymentMethod::pluck('name', 'id');

        $methods = PaymentMethod::where('subdivision_id', 0)

            ->orWhere('subdivision_id', \Auth::user()->subdivision->id)

            ->pluck('name', 'id');

        return view('pages/status/terimabarang_new', [
            
            "methods" => $methods,

        ]);
    }

     public function terimabarangstore(Request $request)
    {
        $resi = $request->resi;
        $order = Order::where('no_resi', $resi)->first();
        $keterangan =  $request->description == null ? ' - ' : $request->description;
        if ($request->has('fotobarang')) {
           
            $img = $request->input('fotobarang');
            // $filename= date('YmdHi').$file->getClientOriginalName();
            // $file-> move(public_path('img/fotos'), $filename);
            $milliseconds = round(microtime(true) * 1000);
            $foto_name = $this->uploadImage3($img, $milliseconds, 'order_status');

            $status = new Orderstatus();
            $status->user_id = auth()->user()->id;
            $status->order_id = $order->id;
            $status->date = date('Y-m-d');
            $status->foto = $foto_name;
            $status->status_id = 7;
            if (\Auth::user()->role == 5) {
                $status->description = 'Diantar Oleh KURIR dengan keterangan : ' . $keterangan;
            } else {
                $status->description = 'Diterima di KANTOR dengan Keterangan : ' . $keterangan;
            }
            $status->save();
        }
        if ($request->method_id > 0) {
            $status = new Orderstatus();
            $status->user_id = auth()->user()->id;
            $status->order_id = $order->id;
            $status->date = date('Y-m-d');
            $status->status_id = 5;
            $status->method_id = $request->method_id;
            $status->description = 'Pembayaran telah diterima';
            $status->save();
        }
        return redirect()->back()->with('message', 'Resi nomor : ' . $resi . ' berhasil disimpan');
    }
    
    /**
     * 
     */
    public function uploadImage2($img, $milliseconds, $table)
    {
        $ext = '';

     
        if (strpos($img, 'data:image/jpeg;base64,') === 0) {
            $img = str_replace('data:image/jpeg;base64,', '', $img);
            $ext = '.jpg';
        } else if (strpos($img, 'data:image/png;base64,') === 0) {
            $img = str_replace('data:image/png;base64,', '', $img);
            $ext = '.png';
        } else {
            // Ekstensi default jika format tidak dikenali
            $ext = '.jpg';
        }

        $img = str_replace(' ', '+', $img);
        $img_data = base64_decode($img);

        $foto_name = $milliseconds . $ext;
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
    public function uploadImage3($img, $milliseconds, $table)
        {
            $ext = '';
        
            // Identifikasi format gambar
            if (strpos($img, 'data:image/jpeg;base64,') === 0) {
                $img = str_replace('data:image/jpeg;base64,', '', $img);
                $ext = '.jpg';
            } elseif (strpos($img, 'data:image/png;base64,') === 0) {
                $img = str_replace('data:image/png;base64,', '', $img);
                $ext = '.png';
            } else {
                // Ekstensi default jika format tidak dikenali
                $ext = '.jpg';
            }
        
            // Ganti spasi dengan '+' untuk format Base64
            $img = str_replace(' ', '+', $img);
        
            // Decode Base64 menjadi data binary
            $img_data = base64_decode($img);
        
            // Penentuan nama file
            $foto_name = $milliseconds . $ext;
            $file = 'img/fotos/' . $foto_name;
        
            // Upload ke Google Drive
            // Pastikan data yang dikirim adalah data dalam format Base64 asli
            UploadImage::dispatch($foto_name, 'data:image/jpeg;base64,' . base64_encode($img_data), $table)
                ->delay(now()->addSeconds(2));
        
            // Simpan ke server lokal
            if (!file_put_contents($file, $img_data)) {
                throw new \Exception('Gagal menyimpan gambar di server lokal.');
            }
        
            return $foto_name;
        }
    
    /**
     * Status
     */

    public function getStatusByResi($no_resi)
    {
        $statuses = DB::table('orders')
            ->join('order_status', 'order_status.order_id', '=', 'orders.id')
            ->join('statuses', 'statuses.id', '=', 'order_status.status_id')
            ->join('users', 'users.id', '=', 'order_status.user_id')
            ->select('order_status.*', 'users.name', 'statuses.name as status_name')
            ->where('orders.no_resi', $no_resi)
            ->orderBy('statuses.id', 'ASC')
            // ->orderBy('order_status.date')
            ->orderBy('order_status.id');

        /**
         * If customer | Status karton tidak dimunculkan di tracking pelanggan
         */
        // if(!\Auth::user()) {

        // $statuses = $statuses->where('order_status.description', 'not like', 'dimasukan ke karton, ID:%');
        // }

        $statuses = $statuses->get()
            ->map(function ($item) {

                if ($item->status_id == 1) {
                    $fotos = DB::table('order_fotos')->where('order_id', $item->order_id)->get();

                    $item->fotos = $fotos;
                }

                return $item;
            });

        return response()->json(['success' => true, 'data' => $statuses]);
    }
}

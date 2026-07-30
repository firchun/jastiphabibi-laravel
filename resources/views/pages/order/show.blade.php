{{-- Extends layout --}}

@extends('layout.default')



{{-- Content --}}

@section('content')
    <div class="float-right">

        <a href="{{ url('/order') }}" type="button" class="btn btn-success btn-sm">

            <span class="fas fa-arrow-left"></span> Back

        </a>

    </div>

    <ul class="nav nav-tabs" id="myTab" role="tablist">

        <li class="nav-item">

            <a class="nav-link active" id="status-tab" data-toggle="tab" href="#status">

                <span class="nav-icon">

                    <i class="flaticon2-chat-1"></i>

                </span>

                <span class="nav-text">Status</span>

            </a>

        </li>

        <li class="nav-item">

            <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" aria-controls="invoice">

                <span class="nav-icon">

                    <i class="flaticon2-layers-1"></i>

                </span>

                <span class="nav-text">Invoice</span>

            </a>

        </li>

    </ul>

    <div class="tab-content mt-5" id="myTabContent">

        <div class="tab-pane fade show active" id="status" role="tabpanel" aria-labelledby="status-tab">







            <div class="card card-custom">

                <div class="card-header flex-wrap border-0 pt-6 pb-0">

                    <div class="card-title">

                        <h3 class="card-label">Tracking Status

                            <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                        </h3>

                    </div>

                    <div class="card-toolbar">



                        <button type="button" class="btn btn-primary font-weight-bolder" data-toggle="modal"
                            data-target="#addModal" id="btn-add-status">

                            <i class="fa fa-plus"></i>Tambah

                        </button>



                    </div>

                </div>



                <div class="card-body">



                    <div class="table-responsive">



                        <table class="table table-bordered table-hover" id="list-status">

                            <thead>

                                <tr>

                                    <th>Date</th>

                                    <th>Status</th>

                                    <th>Description</th>

                                    <th>Petugas</th>

                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody></tbody>

                        </table>



                    </div>



                </div>



            </div>







        </div>

        <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">



            <div class="card card-custom" style="margin-bottom:10px;">

                <div class="card-header flex-wrap border-0 pt-6 pb-0">

                    <div class="card-title">

                        <h3 class="card-label">Invoice

                            <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                        </h3>

                    </div>



                </div>



                <div class="card-body">

                    @php
                        
                        $parts = explode('/', $_SERVER['REQUEST_URI']);
                        
                        $last = end($parts);
                        
                        $order = \App\Models\Order::find($last);
                        
                        $resi = isset($order->no_resi) ? $order->no_resi : 1;
                        
                    @endphp

                    {!! QrCode::size(100)->generate($resi) !!}<br><br>

                    <table class="table table-bordered table-hover" id="table-invoice">

                        <thead>

                            <tr>

                                <th colspan='2' style="text-align:center;">Invoice</th>

                            </tr>

                        </thead>

                        <tbody></tbody>

                    </table>

                </div>



            </div>







            <div class="card card-custom">

                <div class="card-header flex-wrap border-0 pt-6 pb-0">

                    <div class="card-title">

                        <h3 class="card-label">Info

                        </h3>

                    </div>



                    <div class="card-toolbar">

                        <button type="button" class="btn btn-primary font-weight-bolder" onclick="setInfo()">

                            <i class="far fa-save"></i> Simpan

                        </button>

                    </div>



                </div>



                <div class="card-body">

                    {!! Form::textarea('info', null, ['class' => 'form-control', 'rows' => '4', 'id' => 'input-info']) !!}

                </div>



            </div>







        </div>

    </div>















    <!-- Modal-->

    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-scrollable" role="document">



            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title" id="addModalLabel">Tambah Status</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <i aria-hidden="true" class="ki ki-close"></i>

                    </button>

                </div>

                <div class="modal-body">

                    <div class="box-custom">

                        <div class="form-group">

                            <label>Foto</label>

                            <input name="foto" type="file" class="form-control" id="file_foto1">

                        </div>

                        <div class="form-group">

                            <label>Foto</label>

                            <input name="foto2" type="file" class="form-control" id="file_foto2">

                        </div>

                    </div>

                    <form method="POST" action="{{ route('order.store_status') }}" enctype="multipart/form-data"
                        id="myform">

                        @csrf



                        {!! Form::hidden('order_id', null, ['class' => 'form-control', 'placeholder' => '', 'id' => 'txt_order_id']) !!}



                        <div class="form-group">

                            <label>Status <span class="text-danger">*</span></label>

                            {!! Form::select('status_id', $statuses, null, [
                                'class' => 'form-control',
                            
                                'multiple' => 'multiple',
                            
                                'name' => 'status_id[]',
                            
                                'id' => 'select_status_id',
                            ]) !!}

                        </div>

                        {{-- metode pembayaran  --}}



                        <div class="form-group pembayaran">

                            <label>Metode Pembayaran </label>

                            {!! Form::select('method_id', $methods, null, [
                                'class' => 'form-control',
                            
                                'name' => 'method_id',
                            
                                'id' => 'select_method_id',
                            
                                'placeholder' => 'Pilih Metode Pembayaran',
                            ]) !!}

                        </div>

                        <div class="form-group bank">

                            <label>Bank </label>

                            {!! Form::select('bank', ['0' => 'None', 1 => 'BRI', 2 => 'Mandiri', 3 => 'BCA', 4 => 'BNI', 5 => 'QRIS'], 0, [
                                'class' => 'form-control',
                            
                                'name' => 'bank',
                            
                                'id' => 'select_bank',
                            
                                'placeholder' => 'Pilih Bank',
                            ]) !!}

                        </div>





                        <div class="form-group">

                            <label>Date<span class="text-danger">*</span></label>
                                {!! Form::text('date', null, [
                                    'class' => 'form-control',
                                
                                    'placeholder' => 'Date',
                                
                                    'id' => 'txt_date',
                                
                                    'data-date-format' => 'yyyy-mm-dd',
                                
                                    'autocomplete' => 'off',
                                ]) !!}
                            {{-- @if (Auth::user()->subdivision_id == 1)
                            @else
                                {!! Form::text('date', null, [
                                    'class' => 'form-control',
                                
                                    'placeholder' => 'Date',
                                
                                    'id' => 'txt_date',
                                
                                    'data-date-format' => 'yyyy-mm-dd',
                                
                                    'autocomplete' => 'off',
                                    'disabled' => 'disabled',
                                ]) !!}
                            @endif --}}

                        </div>



                        <div class="form-group">

                            <label>Description</label>

                            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '3', 'id' => 'txt_description']) !!}

                        </div>





                        <input type="hidden" id="input_foto1" name="input_foto1" value="">

                        <input type="hidden" id="input_foto2" name="input_foto2" value="">







                        <div>



                            <button type="button" class="btn btn-light-primary font-weight-bold"
                                data-dismiss="modal">Close</button>

                            <button type="submit" class="btn btn-primary font-weight-bold"
                                id="save-status">Save</button>



                            <div class="spinner-border spinner-border-sm add-save-loading" role="status">

                                <span class="sr-only">Loading...</span>

                            </div>



                        </div>



                    </form>





                </div>



            </div>

        </div>

    </div>

                                        
                                                        <div id="frame"></div>
                                                   
                                        
                                                        <div id="frame2"></div>
                                                   

    @include('pages/preview_image')
@endsection







{{-- Scripts Section --}}

@section('scripts')
    <script src="{{ asset('js/compressimage.js') }}" type="text/javascript"></script>

    <script>
        $(function() {



            getData();

        });



        function getData() {







            var id = {{ Request::segment(2) }}; // $('#no-resi').val();



            $('#txt_order_id').val(id);



            $.getJSON("{{ url('/') }}/order/get-by-id-api/" + id, function(data) {



                var no = data['data'].no_resi;



                $('#list-status tbody').html('');
                  $.getJSON("{{ url('/') }}/order/get-status-by-resi/" + no, function(data) {
            var items = [];
    
            $.each(data['data'], function(key, val) {
                var image = val.foto ? `<br/>
                    <div class="symbol symbol-50 symbol-lg-120">
                        <a href="${val.foto_url || '{{ {{ url('/') }}/img/fotos/' + val.foto}" class="btn btn-sm btn-primary" target="__blank">
                            View Image 1
                        </a>
                    </div>` : '';
    
                var image2 = val.foto2 ? `<br/>
                    <div class="symbol symbol-50 symbol-lg-120">
                        <a href="${val.foto2_url || '{{ url('/') }}/img/fotos/' + val.foto2}" class="btn btn-sm btn-primary mt-3" target="__blank">
                            View Image 2
                        </a>
                    </div>` : '';
    
                var images = '';
                $.each(val.fotos, function(keyFoto, valFoto) {
                    var imgSrc = valFoto.foto_url || '{{ url('/') }}/img/fotos/' + valFoto.foto;
                    images += `<br/>
                        <div class="symbol symbol-50 symbol-lg-120">
                            <a href="${imgSrc}" class="btn btn-sm btn-success mt-3" target="__blank">
                                View Image ${keyFoto + 1}
                            </a>
                        </div>`;
                });
    
                var description = `${val.description} ${image} ${image2} ${images}`;
    
                items.push(`<tr>
                <td>${val.date}</td>
                <td>${val.status_name}</td>
                <td>${description}</td>
                <td>${val.name}</td>
                <td>
                    <button class="btn btn-sm btn-clean btn-icon" onclick="removeStatusById(${val.id})">
                        <i class="la la-trash"></i>
                    </button>
                </td>
            </tr>`);

            });
    
            $('#list-status tbody').html('').append(items);
        });



                // $.getJSON("{{ url('/') }}/order/get-status-by-resi/" + no, function(data) {



                //     var items = [];

                //     // console.log(data);

                //     $.each(data['data'], function(key, val) {

                //         console.log(val);

                //         var image = val.foto;

                //         if (image == null || image == '') {

                //             image = '';
                //         } else {

                //             if (val.foto_url == null)

                //                 image =
                //                 `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image}" height="100" /></div>`;

                //             else

                //                 // image =
                //                 // `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto_url}\')"><img class="custom-img-thumbnail" src="${val.foto_url}" height="100" /></div>`;
                //           var imgSrc = (val.foto_url == null) ? `{{ url('/') }}/img/fotos/${image}` : val.foto_url;
                //                 image = `
                //                     <br/>
                //                     <div class="symbol symbol-50 symbol-lg-120">
                //                         <a href="${imgSrc}" class="btn btn-sm btn-primary" target="__blank">
                //                             View Image
                //                         </a>
                //                     </div>
                //                 `;

                //         }
                        

                        



                //         var image2 = val.foto2;
                //         var imaged2 = val.foto2;

                //         if (image2 == null || image2 == '') {

                //             image2 = '';

                //         } else {

                //             if (val.foto2_url == null){

                //                 image2 =
                //                 `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image2}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image2}" height="100" /></div>`;

                //             }else{

                //                 // image2 =
                //                 // `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto2_url}\')"><img class="custom-img-thumbnail" src="${val.foto2_url}" height="100" /></div>`;
                //                 var img2Src = (val.foto2_url == null) ? `{{ url('/') }}/img/fotos/${image2}` : val.foto2_url;
                //                 image2 = `
                //                     <br/>
                //                     <div class="symbol symbol-50 symbol-lg-120">
                //                         <a href="${img2Src}" class="btn btn-sm btn-primary mt-3" target="__blank">
                //                             View Image 2
                //                         </a>
                //                     </div>
                //                 `;
                                
                               
                //             }
                //         }

                //         // console.log('foto : '+val.order_fotos);


                //         var images = ``;
                //         $.each( val.fotos, function( keyFoto, valFoto ) {
                //             if(valFoto.foto_url == null)
                //                 images += `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${valFoto.foto}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${valFoto.foto}" height="100" /></div>`;
                //             else
                //                 // images +=`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${valFoto.foto_url}\')"><img class="custom-img-thumbnail" src="${valFoto.foto_url}" height="100" /></div>`;
                //                 var imgsSrc = (valFoto.foto_url == null) ? `{{ url('/') }}/img/fotos/${valFoto.foto_url}` : valFoto.foto_url;
                //                 images = `
                //                     <br/>
                //                     <div class="symbol symbol-50 symbol-lg-120">
                //                         <a href="${imgsSrc}" class="btn btn-sm btn-primary mt-3" target="__blank">
                //                             View Image
                //                         </a>
                //                     </div>
                //                 `;
                //         })
                           
                        
                           






                //         items.push("<tr><td>" + val.date + "</td><td>" + val.status_name +

                //             "</td><td>" + val.description + " " + image + " " + image2 + " " +

                //             images + "</td><td>" + val.name +

                //             "</td><td><button class='btn btn-sm btn-clean btn-icon' onclick='removeStatusById(" +

                //             val.id + ")'><i class='la la-trash'></i></button></td></tr>");

                //     });



                //     $('#list-status tbody').html('').append(items);



                // });















                /**

                 * get by id with...

                 */

                $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {



                    items = [];

                    items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");

                    items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +

                        "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");

                    items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");

                    items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] +

                        "</td></tr>");



                    items.push("<tr><td>Berat</td><td>" + (data['data']['weight_item'] != null ? data[

                        'data']['weight_item'] : '0') + "</td></tr>");

                    items.push("<tr><td>Volume</td><td>" + (data['data']['weight_volume'] != null ? data[

                        'data']['weight_volume'] : '0') + "</td></tr>");



                    items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] +

                        "</td></tr>");



                    /**

                     * Other fee

                     */



                    $.each(data['data']['order_fees'], function(key, val) {



                        items.push("<tr><td>- " + val.name + "</td><td>" + val.pivot.fee +

                            "</td></tr>");



                    });



                    /** End */



                    items.push("<tr><td>Total Harga</td><td><strong>" + data['data']['total_fee'] +

                        "</strong></td></tr>");

                    items.push("<tr><td>Deskripsi</td><td>" + data['data']['description'] + "</td></tr>");

                    items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ?

                        'Udara' : 'Laut') + "</td></tr>");



                    $.each(data['data']['order_cartons'], function(key, val) {



                        items.push("<tr><td>Karton</td><td><strong>" + val.name +

                            "</strong></td></tr>");

                        items.push("<tr><td>Estimasi</td><td>" + val.date_estimation +

                            "</td></tr>");



                    });





                    $('#table-invoice tbody').html('').append(items);

                    img.setAttribute('src', "data:image/png;base64, " + data['qr']);

                    $('#input-info').val(data['data']['info']);





                });



            });



        }









        function removeStatusById(id) {



            var token = $("meta[name='csrf-token']").attr("content");



            Swal.fire({

                title: "Are you sure?",

                text: "You will not be able to recover this imaginary file!",

                icon: "warning",

                buttons: [

                    'No, cancel it!',

                    'Yes, I am sure!'

                ],

                dangerMode: true,

                showCancelButton: true,

            }).then(function(isConfirm) {

                if (isConfirm.value) {



                    $.ajax({

                        url: "{{ url('/') }}/order/destroy-status/" + id,

                        type: 'POST',

                        data: {

                            _method: 'delete',

                            _token: "{{ csrf_token() }}"

                        },

                        success: function() {

                            Swal.fire("Deleted", "Data sudah di hapus", "success");



                            getData();

                        }

                    });



                } else {

                    // swal("Cancelled", "Your imaginary file is safe :)", "error");

                }

            });

        }







        /*

        $('#save-status').click(function() {

            $('#save-status').text('Loading...');

        });

        */



        /**

         * -------------------------------------

         * Save Order..

         * -------------------------------------

         */

        // $('#save').click(function() {

        $('#myform').on('submit', (function(e) {



            $('.add-save-loading').addClass('active');

            $('#save').attr("disabled", true);



            e.preventDefault();

            var formData = new FormData(this);



            var url = '';

            var message = '';







            // Save...



            url = '{{ url('/') }}/order/store-status';

            message = 'Data berhasil di tambah';

            // send_whatsapp = true;





            $.ajax({

                url: url,

                type: 'post',

                data: formData,

                contentType: false,

                processData: false,

                success: function(data) {



                    $('.add-save-loading').removeClass('active');

                    $('#save').attr("disabled", false);



                    if (data['success'] == true) {



                        Swal.fire("Save", message, "success");

                        $("#addModal .close").click();



                        resetForm();



                        getData();



                    } else {



                        Swal.fire("Save", "Data gagal di process: " + data['message'], "error");

                    }

                },

                error: function(XMLHttpRequest, textStatus, errorThrown) {

                    Swal.fire("Save", "Data gagal di process. Error Server " + errorThrown,

                        "error");



                    $('.add-save-loading').removeClass('active');

                    $('#save').attr("disabled", false);

                }

            });



        }));



        $('#btn-add-status').click(function() {



            resetForm();

        });



        function resetForm() {



            var today = new Date();

            var dd = String(today.getDate()).padStart(2, '0');

            var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!

            var yyyy = today.getFullYear();



            today = yyyy + '-' + mm + '-' + dd;







            // $('#txt_order_id').val('');

            $('#select_status_id').val('');

            $('#select_method_id').val('');

            $('#select_bank').val('');

            $('#txt_date').val(today);

            $('#txt_description').val('');





            $('#file_foto1').val('');

            $('#file_foto2').val('');

        }

















        function setInfo() {



            var id = {{ Request::segment(2) }}; // $('#no-resi').val();

            var url = '{{ url('/') }}/order/update-api/' + id;

            var message = 'Data berhasil di update';

            var info = $('#input-info').val();



            $.ajax({

                url: url,

                type: 'POST',

                data: {

                    info: info,

                    _token: "{{ csrf_token() }}"

                },

                success: function(data) {



                    if (data['success'] == true) {



                        Swal.fire("Save", message + ' ' + data['message'], "success");



                    } else {



                        Swal.fire("Save", "Data gagal di process: " + data['message'], "error");

                    }

                },

                error: function(XMLHttpRequest, textStatus, errorThrown) {

                    Swal.fire("Save", "Data gagal di process. Error Server " + errorThrown, "error");

                }

            });

        }
    </script>
@endsection

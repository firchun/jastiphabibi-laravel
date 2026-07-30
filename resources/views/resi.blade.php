<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }}
    {{ Metronic::printClasses('html') }}>

<head>
    <meta charset="utf-8" />
    {{-- Title Section --}}
    <title>{{ config('app.name') }} @yield('title', $page_title ?? '')</title>

    {{-- Meta Data --}}
    <meta name="description" content="@yield('page_description', $page_description ?? '')" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    {{-- Favicon --}}
    <!-- <link rel="shortcut icon" href="{{ asset('media/logos/favicon.ico') }}" /> -->
    <link rel="shortcut icon" href="{{ asset('img/crop-logo.png') }}" />

    {{-- Fonts --}}
    {{ Metronic::getGoogleFontsInclude() }}

    {{-- Global Theme Styles (used by all pages) --}}
    @foreach (config('layout.resources.css') as $style)
        <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}"
            rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Layout Themes (used by all pages) --}}
    @foreach (Metronic::initThemes( ) as $theme)
        <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}"
            rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Includable CSS --}}
    @yield('styles')
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Login-->
        <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white"
            id="kt_login">
            <!--begin::Aside-->
            <div class="login-aside d-flex flex-column flex-row-auto"
                style="background-color: #fff; border-right:1px solid #efefef;">
                <!--begin::Aside Top-->
                <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">

                    <a href="#" class="text-center mb-10" style="margin:0 20px;">
                        <img src="{{ asset('img/habibiotravel.jpeg') }}" class="max-h-70px" alt="" />
                    </a>


                    <!--begin::Aside header-->
                    <!--
      <a href="#" class="text-center mb-10">
       <img src="{{ asset('media/logos/logo-letter-1.png') }}" class="max-h-70px" alt="" />
      </a>
      -->
                    <!--end::Aside header-->
                    <!--begin::Aside title-->
                    <!--
      <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #986923;">HabibiTravel
      <br />with great build tools</h3>
      -->
                    <!--end::Aside title-->




                </div>
                <!--end::Aside Top-->
                <!--begin::Aside Bottom-->
                <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center"
                    style="background-image: url(assets/media/svg/illustrations/login-visual-1.svg)"></div>
                <!--end::Aside Bottom-->
            </div>
            <!--begin::Aside-->
            <!--begin::Content-->
            <div
                class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
                <!--begin::Content body-->
                <div class="d-flex flex-column-fluid flex-center">
                    <!--begin::Signin-->
                    <div class="login-form login-signin">
                        <!--begin::Form-->
                        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5675511598676876"
                            crossorigin="anonymous"></script>
                        <!-- test -->
                        <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5675511598676876"
                            data-ad-slot="3666702984" data-ad-format="auto" data-full-width-responsive="true"></ins>
                        <script>
                            (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                        <div class="form-group">
                            <label>Cari by Resi</label>
                            <div class="form-group">
                                <div id="loadingMessage">🎥 Tidak dapat mengakses kamera (Mohon untuk mengaktifkan
                                    pengaturan kamera)</div>
                                <canvas id="canvas" hidden></canvas>
                                <div id="output" hidden>
                                    <div id="outputMessage">No QR code detected.</div>
                                    <div hidden><b>Data:</b> <span id="outputData"></span></div>
                                </div>
                            </div>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="No Resi..." id="no-resi" />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="button" id="btn-search">Go!</button>
                                </div>
                            </div>
                        </div>

                        <span id="span-info"></span>

                        <table class="table table-bordered table-hover" id="table-invoice">
                            <thead>
                                <tr>
                                    <th colspan='2' style="text-align:center;">Invoice</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>

                        <hr />

                        <table class="table table-bordered table-hover" id="list-status">
                            <thead>
                                <tr>
                                    <th colspan='4' style="text-align:center;">Status</th>
                                </tr>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>


                    </div>
                    <!--end::Signin-->

                </div>
                <!--end::Content body-->
                <!--begin::Content footer-->
                <div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
                    <div class="text-dark-50 font-size-lg font-weight-bolder mr-10">
                        <span class="mr-1">@2020</span>
                        <a href="#" target="_blank" class="text-dark-75 text-hover-primary">HabibiTravel</a>
                    </div>
                    <!-- <a href="#" class="text-primary font-weight-bolder font-size-lg">Terms</a>
      <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Plans</a>
      <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Contact Us</a> -->
                </div>
                <!--end::Content footer-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Login-->
    </div>
    <!--end::Main-->





    <!-- Modal-->
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <div id="image-place"></div>

                </div>
            </div>
        </div>
    </div>





    <script>
        var HOST_URL = "{{ route('quick-search') }}";
    </script>

    {{-- Global Config (global config for global JS scripts) --}}
    <script>
        var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!};
    </script>

    {{-- Global Theme JS Bundle (used by all pages)  --}}
    @foreach (config('layout.resources.js') as $script)
        <script src="{{ asset($script) }}" type="text/javascript"></script>
    @endforeach

    {{-- Includable JS --}}
    @yield('scripts')

    <script>
        $('#btn-search').click(function() {

            var no = $('#no-resi').val();

            $('#list-status tbody').html('');

            $.getJSON("{{ url('/') }}/order/get-status-by-resi/" + no, function(data) {
                var items = [];

                $.each(data['data'], function(key, val) {
                    var image = val.foto ? `<br/>
                    <div class="symbol symbol-50 symbol-lg-120">
                        <a href="${val.foto_url || '{{ url('/') }}/img/fotos/' + val.foto}" class="btn btn-sm btn-primary" target="__blank">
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
                    if (val.status_id == 1) {
                        $.each(val.fotos, function(keyFoto, valFoto) {
                            var imgSrc = valFoto.foto_url ||
                                '{{ url('/') }}/img/fotos/' + valFoto.foto;
                            images += `<br/>
                            <div class="symbol symbol-50 symbol-lg-120">
                                <a href="${imgSrc}" class="btn btn-sm btn-success mt-3" target="__blank">
                                    View Image ${keyFoto + 1}
                                </a>
                            </div>`;
                        });
                    }

                    var description = `${val.description} ${image} ${image2} ${images}`;

                    items.push(
                        `<tr><td>${val.date}</td><td>${val.status_name}</td><td>${description}</td><td>${val.name}</td></tr>`
                        );
                });

                $('#list-status tbody').html('').append(items);
            });








            // 1622552697485, 1622550086076

            /**
             * get by id with...
             */
            $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {

                items = [];

                items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");
                items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +
                    "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");
                items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");
                items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] + "</td></tr>");

                items.push("<tr><td>Berat</td><td>" + data['data']['weight_item'] + "</td></tr>");
                items.push("<tr><td>Volume</td><td>" + data['data']['weight_volume'] + "</td></tr>");
                items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] + "</td></tr>");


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
                items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ? 'Udara' :
                    'Laut') + "</td></tr>");

                $.each(data['data']['order_cartons'], function(key, val) {

                    items.push("<tr><td>Estimasi</td><td>" + val.date_estimation + "</td></tr>");

                });


                $('#table-invoice tbody').html('').append(items);

                $('#span-info').html(`
						<div class="alert alert-custom alert-notice alert-light-primary fade show" role="alert">
							<div class="alert-icon"><i class="flaticon-warning"></i></div>
							<div class="alert-text">${data['data']['info']}</div>
							<div class="alert-close">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true"><i class="ki ki-close"></i></span>
								</button>
							</div>
						</div>
					`);


            });

        });

        function previewImage(image) {

            $('#imageModal').modal('show');
            $('#image-place').html('').append(`<img style="width:100%;" id="image" src="${image}">`);
        }
    </script>

    <script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>


    <script>
        var video = document.createElement("video");
        var canvasElement = document.getElementById("canvas");
        var canvas = canvasElement.getContext("2d");
        var loadingMessage = document.getElementById("loadingMessage");
        var outputContainer = document.getElementById("output");
        var outputMessage = document.getElementById("outputMessage");
        var outputData = document.getElementById("outputData");
        var outputDatas = document.getElementById("no-resi");

        function drawLine(begin, end, color) {
            canvas.beginPath();
            canvas.moveTo(begin.x, begin.y);
            canvas.lineTo(end.x, end.y);
            canvas.lineWidth = 4;
            canvas.strokeStyle = color;
            canvas.stroke();
        }

        // Use facingMode: environment to attemt to get the front camera on phones
        navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: "environment"
            }
        }).then(function(stream) {
            video.srcObject = stream;
            video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen
            video.play();
            requestAnimationFrame(tick);
        });

        function tick() {
            loadingMessage.innerText = "⌛ Loading video..."
            if (video.readyState === video.HAVE_ENOUGH_DATA) {
                loadingMessage.hidden = true;
                canvasElement.hidden = false;
                outputContainer.hidden = false;

                canvasElement.height = 180;
                canvasElement.width = 320;
                canvas.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);
                var imageData = canvas.getImageData(0, 0, canvasElement.width, canvasElement.height);
                var code = jsQR(imageData.data, imageData.width, imageData.height, {
                    inversionAttempts: "dontInvert",
                });
                if (code) {
                    drawLine(code.location.topLeftCorner, code.location.topRightCorner, "#FF3B58");
                    drawLine(code.location.topRightCorner, code.location.bottomRightCorner, "#FF3B58");
                    drawLine(code.location.bottomRightCorner, code.location.bottomLeftCorner, "#FF3B58");
                    drawLine(code.location.bottomLeftCorner, code.location.topLeftCorner, "#FF3B58");
                    outputMessage.hidden = true;
                    outputData.parentElement.hidden = false;
                    outputData.innerText = code.data;
                    outputDatas.value = code.data;
                } else {
                    outputMessage.hidden = false;
                    outputData.parentElement.hidden = true;
                }
            }
            requestAnimationFrame(tick);
        }
    </script>
</body>
<!--end::Body-->

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jastip</title>

    <style>


        @page {
            margin: 5px;
            /* size: 165pt 100vh; */
        }

        body {
            margin: 5px 5px 0px 5px;
        }

        * {
            font-family: Verdana, Arial, sans-serif;
        }

        h5, p {
            margin: 2px 0;
        }

        p {
            font-size: 8px;
        }

        .container {
            width: 170px;
        }

        table {
            font-size: 8px;
        }

        thead, tbody {
            border-bottom: .5px solid #000;
            margin-bottom: 10px;
        }

        td {
            padding-bottom: 5px;
            padding-right: 5px;
        }

        thead, tfoot {
            font-weight: bold;
            font-size: 8px;
        }

        header {
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            font-size: 10px;
        }

        table {
            font-family: sans-serif;
            color: #232323;
            border-collapse: collapse;
        }
        
        table, th, td {
            border: 1px solid #999;
            padding: 4px 10px;
        }
    </style>
</head>
<body>
        <center>
            
        <!--<img src="{{ public_path() }}/img/habibiotravel.jpeg" alt="" width="100" />-->
        <img src="https://new.jastiphabibi.id/img/habibiotravel.jpeg" alt="" width="70" />
        </center>

        <table class="table table-bordered table-hover" id="table-order">
            
            <!--<thead>-->
            <!--    <tr><th colspan='2' style="text-align:center;">Invoice</th></tr>-->
            <!--</thead>-->
                           
            <tbody>

                <tr>
                    <td align="center" colspan="2"><img src="data:image/png;base64, {!! $qr !!}" style="margin-top:7px;">
                        <br>
                        {{ $order->no_resi }}</td></tr>
                <tr><td colspan="2" style="text-align:center;"><strong style="font-size:14px;">{{ $order->customer->name }}</strong><br/>{{ $order->customer->phone }}</td></tr>
                <tr><td>Tanggal Timbang</td><td>{{ $order->date }}</td></tr>
                <tr><td>Tujuan</td><td>{{ $order->subdivision->name }}</td></tr>

                @if ($order->weight != null)
                <tr>
                    <td>Berat</td>
                    <td>{{ $order->weight_item != null ? $order->weight_item : '0' }}</td>
                </tr>
            @endif
            @if ($order->weight_volume != null)
                <tr>
                    <td>Volume</td>
                    <td>{{ $order->weight_volume != null ? $order->weight_volume : '0' }}</td>
                </tr>
            @endif

                <tr><td>Harga Pengiriman</td><td>{{ number_format($order->postal_fee,0) }}</td></tr>
            
                @foreach ($order->orderFees as $fee)

                    <tr><td>- {{ $fee->name }}</td><td>{{ number_format($fee->pivot->fee) }}</td></tr>
                @endforeach
                

                <tr><td>Total Harga</td><td>Rp <strong>{{ number_format($order->total_fee,0) }}</strong></td></tr>
                <tr><td colspan="2"><small style="font-size:8px; text-align:center;">Deskripsi:<br></small>{{ $order->description }}</td></tr>"
            </tbody>
        </table>
        
        <center>
        <strong style="font-size:12px;">HARAP CEK PAKET ANDA SEBELUM DI BAWA!!
        </strong><br>
        </center>
        <!--<hr>-->
        <!--<center>-->
            
        <!--<span style="font-size:7px;">-->
        <!--Terimakasih telah mempercayakan paket anda pada jasa kami<br> salam hormat JASTIP HABIBI-->
        <!--</span>-->
        <!--</center>-->

</body>
</html>
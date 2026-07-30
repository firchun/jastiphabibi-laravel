<?php
// Aside menu
return [

    'items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'media/svg/icons/Design/Layers.svg', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
        ],


        // Master


        [
            'section' => 'Master'
        ],
        [
            'title' => 'Cabang',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Building.svg',
            'page' => 'subdivision',
            'visible' => 'preview',
        ],
        [
            'title' => 'Karyawan',
            'root' => true,
            'icon' => 'media/svg/icons/General/User.svg',
            'page' => 'user',
            'visible' => 'preview',
        ],
        [
            'title' => 'Transportasi',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Wood-horse.svg',
            'page' => 'transportation',
            'visible' => 'preview',
        ],
        //        [
        //            'title' => 'Status',
        //            'root' => true,
        //            'icon' => 'media/svg/icons/Home/Stairs.svg',
        //            'page' => 'status',
        //            'visible' => 'preview',
        //        ],
        [
            'title' => 'Pelanggan',
            'root' => true,
            'icon' => 'media/svg/icons/General/Smile.svg',
            'page' => 'customer',
            'visible' => 'preview',
        ],
        [
            'title' => 'Jenis Pembayaran',
            'root' => true,
            'icon' => 'media/svg/icons/Shopping/Money.svg',
            'page' => 'fee',
            'visible' => 'preview',
        ],

        // pont

        [
            'section' => 'Reward Point',
        ],
        [

            'title' => 'Point Customer &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'points',

            'visible' => 'preview',

        ],
        [
            'section' => 'Opname Paket',
        ],
        [

            'title' => 'Opname &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'opname',

            'visible' => 'preview',

        ],
        // Transaction
        [
            'section' => 'Transaction',
        ],
        [
            'title' => 'Input Jastip',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Flower3.svg',
            'page' => 'order',
            'visible' => 'preview',
        ],
        [
            'title' => 'Karton',
            'icon' => 'media/svg/icons/Home/Commode2.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Card',
                    'page' => 'carton/list'
                ],
                [
                    'title' => 'Tabel',
                    'page' => 'carton'
                ],
            ]
        ],
        [
            'title' => 'Kirim Tagihan',
            'root' => true,
            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',
            'page' => 'customer/bill',
            'visible' => 'preview',
        ],
        [

            'title' => 'Bukti Pembayaran &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'proof_payment',

            'visible' => 'preview',

        ],
        // [
        //     'title' => 'Update Status',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'order/status',
        //     'visible' => 'preview',
        // ],
        // [
        //     'title' => 'Penerimaan Barang',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'terimabarang',
        //     'visible' => 'preview',
        // ],
        [

            'title' => 'Penerimaan Barang &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Communication/Chat5.svg',

            'page' => 'terimabarang_new',

            'visible' => 'preview',

        ],
        [
            'title' => 'Laporan',
            'icon' => 'media/svg/icons/Communication/Archive.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Karton',
                    'page' => 'report/cartonreport'
                ],

                [
                    'title' => 'Jastip',
                    'page' => 'report/jastip'
                ],

                [
                    'title' => 'Pembayaran',
                    'page' => 'report/pembayaran'
                ],
                [
                    'title' => 'Penerimaan',
                    'page' => 'report/penerimaan'
                ],
                [
                    'title' => 'Kurir',
                    'page' => 'report/kurir'
                ],
            ]
        ],
        [
            'section' => 'Settings'
        ],
        [
            'title' => 'Sistem',
            'root' => true,
            'icon' => 'media/svg/icons/Tools/Tools.svg',
            'page' => 'sistem',
            'visible' => 'preview',
        ],
        [
            'title' => 'Ubah Password',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Key.svg',
            'page' => 'user/change-password',
            'visible' => 'preview',
        ],


    ],
    'disabled_items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'media/svg/icons/Design/Layers.svg', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
        ],

    ],

    //menu kurir
    'kurir_items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'media/svg/icons/Design/Layers.svg', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
        ],
        [
            'section' => 'Transaksi',
        ],
        // [
        //     'title' => 'Update Status',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'order/status',
        //     'visible' => 'preview',
        // ],
        [

            'title' => 'Penerimaan Barang &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Communication/Chat5.svg',

            'page' => 'terimabarang_new',

            'visible' => 'preview',

        ],
        [
            'section' => 'Laporan',
        ],
        [
            'title' => 'Pengantaran',
            'icon' => 'media/svg/icons/Communication/Archive.svg',
            'root' => true,
            'page' => 'report/penerimaan',
            'visible' => 'preview',
        ],
        [
            'section' => 'Settings'
        ],
        [
            'title' => 'Ubah Password',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Key.svg',
            'page' => 'user/change-password',
            'visible' => 'preview',
        ],

    ],


    'operator_items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'media/svg/icons/Design/Layers.svg', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
        ],
        //pelanggan
        [
            'section' => 'Pelanggan',
        ],
        [
            'title' => 'Pelanggan',
            'root' => true,
            'icon' => 'media/svg/icons/General/Smile.svg',
            'page' => 'customer',
            'visible' => 'preview',
        ],
        // pont

        [
            'section' => 'Reward Point',
        ],
        [

            'title' => 'Point Customer &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'points',

            'visible' => 'preview',

        ],
        [
            'section' => 'Opname Paket',
        ],
        [

            'title' => 'Opname &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'opname',

            'visible' => 'preview',

        ],

        // Transaction
        [
            'section' => 'Transaction',
        ],
        [
            'title' => 'Input Jastip',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Flower3.svg',
            'page' => 'order',
            'visible' => 'preview',
        ],
        [
            'title' => 'Karton',
            'icon' => 'media/svg/icons/Home/Commode2.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Card',
                    'page' => 'carton/list'
                ],
                [
                    'title' => 'Tabel',
                    'page' => 'carton'
                ],
            ]
        ],
        [
            'title' => 'Kirim Tagihan &nbsp;<span class="text-danger"> New</span>',
            'root' => true,
            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',
            'page' => 'customer/bill',
            'visible' => 'preview',
        ],
        [

            'title' => 'Bukti Pembayaran',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'proof_payment',

            'visible' => 'preview',

        ],
        // [
        //     'title' => 'Update Status',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'order/status',
        //     'visible' => 'preview',
        // ],
        // [
        //     'title' => 'Penerimaan Barang',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'terimabarang',
        //     'visible' => 'preview',
        // ],
        [

            'title' => 'Penerimaan Barang &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Communication/Chat5.svg',

            'page' => 'terimabarang_new',

            'visible' => 'preview',

        ],
        [
            'title' => 'Laporan',
            'icon' => 'media/svg/icons/Communication/Archive.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Karton',
                    'page' => 'report/carton'
                ],
                [
                    'title' => 'Penerimaan',
                    'page' => 'report/penerimaan'
                ],

                [
                    'title' => 'Kurir',
                    'page' => 'report/kurir'
                ],
            ]
        ],
        [
            'section' => 'Settings'
        ],
        [
            'title' => 'Ubah Password',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Key.svg',
            'page' => 'user/change-password',
            'visible' => 'preview',
        ],
    ],



    'admin_items' => [
        // Dashboard
        [
            'title' => 'Dashboard',
            'root' => true,
            'icon' => 'media/svg/icons/Design/Layers.svg', // or can be 'flaticon-home' or any flaticon-*
            'page' => '/',
            'new-tab' => false,
        ],

        // Master
        [
            'section' => 'Master'
        ],
        [
            'title' => 'Pelanggan',
            'root' => true,
            'icon' => 'media/svg/icons/General/Smile.svg',
            'page' => 'customer',
            'visible' => 'preview',
        ],
        // pont

        [
            'section' => 'Reward Point',
        ],
        [

            'title' => 'Point Customer &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'points',

            'visible' => 'preview',

        ],
        [
            'section' => 'Opname Paket',
        ],
        [

            'title' => 'Opname &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'opname',

            'visible' => 'preview',

        ],

        // Transaction
        [
            'section' => 'Transaction',
        ],
        [
            'title' => 'Input Jastip',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Flower3.svg',
            'page' => 'order',
            'visible' => 'preview',
        ],
        //        [
        //            'title' => 'Karton',
        //            'root' => true,
        //            'icon' => 'media/svg/icons/Home/Commode2.svg',
        //            'page' => 'carton',
        //            'visible' => 'preview',
        //        ],
        [
            'title' => 'Karton',
            'icon' => 'media/svg/icons/Home/Commode2.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Card',
                    'page' => 'carton/list'
                ],
                [
                    'title' => 'Tabel',
                    'page' => 'carton'
                ],
            ]
        ],
        [
            'title' => 'Kirim Tagihan',
            'root' => true,
            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',
            'page' => 'customer/bill',
            'visible' => 'preview',
        ],
        [

            'title' => 'Bukti Pembayaran &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Shopping/Credit-card.svg',

            'page' => 'proof_payment',

            'visible' => 'preview',

        ],
        // [
        //     'title' => 'Update Status',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'order/status',
        //     'visible' => 'preview',
        // ],
        // [
        //     'title' => 'Penerimaan Barang',
        //     'root' => true,
        //     'icon' => 'media/svg/icons/Communication/Chat5.svg',
        //     'page' => 'terimabarang',
        //     'visible' => 'preview',
        // ],
        [

            'title' => 'Penerimaan Barang &nbsp;<span class="text-danger"> New</span>',

            'root' => true,

            'icon' => 'media/svg/icons/Communication/Chat5.svg',

            'page' => 'terimabarang_new',

            'visible' => 'preview',

        ],
        [
            'title' => 'Laporan',
            'icon' => 'media/svg/icons/Communication/Archive.svg',
            'root' => true,
            'bullet' => 'dot',
            'submenu' => [
                [
                    'title' => 'Karton',
                    'page' => 'report/carton'
                ],
                [
                    'title' => 'Penerimaan',
                    'page' => 'report/penerimaan'
                ],
            ]
        ],
        [
            'section' => 'Settings'
        ],
        [
            'title' => 'Sistem',
            'root' => true,
            'icon' => 'media/svg/icons/Home/gear.svg',
            'page' => 'sistem',
            'visible' => 'preview',
        ],
        [
            'title' => 'Ubah Password',
            'root' => true,
            'icon' => 'media/svg/icons/Home/Key.svg',
            'page' => 'user/change-password',
            'visible' => 'preview',
        ],
    ],







];
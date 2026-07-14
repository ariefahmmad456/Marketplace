<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Dashboard Admin Marketplace';

?>


<div class="container-fluid">

    <h2 class="mb-4 fw-bold">
        🛒 Dashboard Admin Marketplace
    </h2>


    <!-- Statistik -->
    <div class="row">


        <div class="col-md-3 mb-3">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total User
                    </h6>

                    <h2 class="fw-bold text-primary">
                        1.250
                    </h2>

                    <p>
                        Pembeli & Penjual
                    </p>

                </div>

            </div>

        </div>



        <div class="col-md-3 mb-3">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Produk
                    </h6>

                    <h2 class="fw-bold text-success">
                        560
                    </h2>

                    <p>
                        Produk aktif
                    </p>

                </div>

            </div>

        </div>




        <div class="col-md-3 mb-3">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Transaksi
                    </h6>

                    <h2 class="fw-bold text-warning">
                        850
                    </h2>

                    <p>
                        Pesanan masuk
                    </p>

                </div>

            </div>

        </div>



        <div class="col-md-3 mb-3">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h6 class="text-muted">
                        Pendapatan
                    </h6>

                    <h2 class="fw-bold text-danger">
                        Rp 25jt
                    </h2>

                    <p>
                        Total penjualan
                    </p>

                </div>

            </div>

        </div>


    </div>



    <!-- Menu Admin -->


    <div class="row mt-4">


        <div class="col-md-4 mb-3">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    👥 Manajemen User

                </div>


                <div class="card-body">

                    <p>
                        Kelola akun pembeli, penjual dan admin.
                    </p>


                    <a href="<?= Url::to(['/user/index']) ?>"
                       class="btn btn-primary">

                        Kelola User

                    </a>

                </div>

            </div>

        </div>




        <div class="col-md-4 mb-3">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    📦 Manajemen Produk

                </div>


                <div class="card-body">

                    <p>
                        Tambah, edit dan hapus produk marketplace.
                    </p>


                    <a href="<?= Url::to(['/product/index']) ?>"
                       class="btn btn-success">

                        Kelola Produk

                    </a>

                </div>

            </div>

        </div>




        <div class="col-md-4 mb-3">

            <div class="card shadow">


                <div class="card-header bg-warning">

                    🏪 Data Penjual

                </div>


                <div class="card-body">

                    <p>
                        Verifikasi dan monitoring toko seller.
                    </p>


                    <a href="<?= Url::to(['/seller/index']) ?>"
                       class="btn btn-warning">

                        Kelola Seller

                    </a>


                </div>


            </div>

        </div>


    </div>




    <div class="row mt-3">


        <div class="col-md-4 mb-3">

            <div class="card shadow">


                <div class="card-header bg-danger text-white">

                    💳 Transaksi

                </div>


                <div class="card-body">


                    <p>
                        Melihat semua transaksi marketplace.
                    </p>


                    <a href="<?= Url::to(['/transaction/index']) ?>"
                       class="btn btn-danger">

                        Lihat Transaksi

                    </a>


                </div>


            </div>

        </div>





        <div class="col-md-4 mb-3">

            <div class="card shadow">


                <div class="card-header bg-info text-white">

                    📊 Laporan

                </div>


                <div class="card-body">


                    <p>
                        Statistik penjualan dan laporan sistem.
                    </p>


                    <a href="<?= Url::to(['/report/index']) ?>"
                       class="btn btn-info text-white">

                        Lihat Laporan

                    </a>


                </div>


            </div>

        </div>





        <div class="col-md-4 mb-3">

            <div class="card shadow">


                <div class="card-header bg-dark text-white">

                    ⚙️ Pengaturan

                </div>


                <div class="card-body">


                    <p>
                        Konfigurasi marketplace.
                    </p>


                    <a href="<?= Url::to(['/setting/index']) ?>"
                       class="btn btn-dark">

                        Pengaturan

                    </a>


                </div>


            </div>

        </div>



    </div>



</div>
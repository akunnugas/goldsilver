<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Quantum | Layout Detail in Managerial</title>

    <!-- style effect -->
    <link rel="stylesheet" href="./../../../assets/stylesheets/css/main.css" />
</head>

<body>
    <div class="layout-managerial">
        <!-- Sidebar Managerial -->
        <aside class="sidebar">
            <div class="sidebar__header">
                <div class="header__main">
                    <a href="./../../../pages/index.html">
                        <!-- [START] (Versi 1) logo only -->
                        <!-- <div class="header__logo-full">
                                <img class="logo__mini" src="./../../../assets/images/logo-kampus.png" />
                                <img class="logo__full" src="./../../../assets/images/example-photo-card.png" />
                            </div> -->
                        <!-- [END] (Versi 1) logo only -->
                        <!-- [START] (Versi 2) pakai text -->
                        <div class="header__logo">
                            <img src="./../../../assets/images/logo-kampus.png" />
                        </div>
                        <h3 class="header__title">
                            LSPR Communication & Business Institute
                        </h3>
                        <!-- [END] (Versi 2) pakai text -->
                    </a>
                    <button class="sidebar__toggle">
                        <span class="icon icon-arrows-right-left"> </span>
                    </button>
                </div>
                <div class="header__user" data-toggle="modal" data-target="#module">
                    <div class="user__title-wrapper">
                        <h4 class="user__title">SIM Keuangan</h4>
                        <p class="user__desc">Super Administrator</p>
                    </div>
                    <div class="avatar avatar_sm" data-name="SIM Keuangan"></div>
                </div>
            </div>
            <nav class="nav">
                <div class="nav__wrapper">
                    <ul class="nav__items-wrapper">
                        <h4 class="nav__title">Main Menu</h4>
                        <li class="nav__item">
                            <a href="#" class="nav__item-action">
                                <div class="item__titles-wrapper">
                                    <span class="icon icon_default icon-home"></span>
                                    <span class="icon icon_active icon-home-solid"></span>
                                    <p class="item__title">Home</p>
                                </div>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#" class="nav__item-action">
                                <div class="item__titles-wrapper">
                                    <span class="icon icon_default icon-bell"></span>
                                    <span class="icon icon_active icon-bell-solid"></span>
                                    <p class="item__title">
                                        Notification
                                    </p>
                                    <span class="badge badge-indicator">999+</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#" class="nav__item-action">
                                <div class="item__titles-wrapper">
                                    <span class="icon icon_default icon-home"></span>
                                    <span class="icon icon_active icon-home-solid"></span>
                                    <p class="item__title">Activity</p>
                                    <span class="badge">New</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav__items-wrapper">
                        <h4 class="nav__title">Example Layouts</h4>
                        <li class="nav__item">
                            <div class="dropdown-menu">
                                <div class="dropdown-menu__toggle">
                                    <div class="toggle__titles-wrapper">
                                        <span class="icon icon_default icon-document-plus"></span>
                                        <span class="icon icon_active icon-document-plus-solid"></span>
                                        <p>Managerial</p>
                                    </div>
                                </div>
                                <div class="dropdown-menu__float-wrapper">
                                    <ul class="dropdown-menu__items-wrapper">
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/examples/managerial/table.html">Layout Table</a>
                                        </li>
                                        <li class="dropdown-menu__item active">
                                            <a href="./../../../pages/examples/managerial/detail.html">Layout Data
                                                Detail</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/examples/managerial/form.html">Layout Form</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="nav__item">
                            <div class="dropdown-menu">
                                <div class="dropdown-menu__toggle">
                                    <div class="toggle__titles-wrapper">
                                        <span class="icon icon_default icon-document-chart-bar"></span>
                                        <span class="icon icon_active icon-document-chart-bar-solid"></span>
                                        <p>Non Managerial</p>
                                    </div>
                                </div>
                                <div class="dropdown-menu__float-wrapper">
                                    <ul class="dropdown-menu__items-wrapper">
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/examples/non-managerial/table.html">Layout
                                                Table</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/examples/non-managerial/detail.html">Layout Data
                                                Detail</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/examples/non-managerial/form.html">Layout Form</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                        <li class="nav__item">
                            <div class="dropdown-menu">
                                <div class="dropdown-menu__toggle">
                                    <div class="toggle__titles-wrapper">
                                        <span class="icon icon_default icon-document"></span>
                                        <span class="icon icon_active icon-document-solid"></span>
                                        <p>General User</p>
                                    </div>
                                </div>
                                <div class="dropdown-menu__float-wrapper">
                                    <ul class="dropdown-menu__items-wrapper">
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/layouts/login.html">Layout Login</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/layouts/register.html">Layout Register</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/layouts/email-verify.html">Email Verification</a>
                                        </li>
                                        <li class="dropdown-menu__item">
                                            <a href="./../../../pages/layouts/handler.html">Layout Error Handling</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            <div class="sidebar__footer">
                <ul class="nav__items-wrapper">
                    <li class="nav__item">
                        <div class="dropdown-action">
                            <button class="nav__item-action" data-toggle="dropdown" aria-expanded="false">
                                <div class="item__titles-wrapper">
                                    <span class="icon icon_default icon-bars-3"></span>
                                    <span class="icon icon_active icon-bars-3-solid"></span>
                                    <p class="item__title">Lainnya</p>
                                </div>
                            </button>
                            <div class="dropdown-action__list">
                                <div class="dropdown-action__item">
                                    <a href="#">
                                        <span class="icon icon-cog-6-tooth"></span>
                                        Pengaturan
                                    </a>
                                </div>
                                <div class="dropdown-action__item">
                                    <button>
                                        <span class="icon icon-language-mini"></span>
                                        Bahasa Indonesia
                                    </button>
                                </div>
                                <hr />
                                <div class="dropdown-action__item">
                                    <button>
                                        <span class="icon icon-arrow-right-on-rectangle-mini"></span>
                                        Keluar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Content Managerial -->
        <div class="layout-managerial__wrapper">

            <!-- Header Managerial -->
            <header class="header">
                <div class="header__nav">
                    <a class="link" href="./../../../pages/examples/managerial/table.html">
                        <span class="icon icon-chevron-left-mini"></span>
                        <p>Kembali<span class="link__text-desktop"> ke halaman sebelumnya</span></p>
                    </a>
                    <ol class="breadcrumb">
                        <li class="breadcrumb__item">
                            <a href="./../../../index.html">Home</a>
                        </li>
                        <li class="breadcrumb__item">
                            <a href="./../../../pages/index.html">Library</a>
                        </li>
                        <li class="breadcrumb__item active">Data</li>
                    </ol>
                </div>
                <div class="header__content">
                    <div class="wrap-text">
                        <h1 class="title">Detail Pegawai</h1>
                        <p class="subtitle">
                            Short description / information
                        </p>
                    </div>
                    <div class="wrap-action">
                        <button class="btn btn_primary btn_small">
                            <span class="icon icon-plus-circle-solid"></span>
                            Tambah Baru
                        </button>
                        <button class="btn btn_outline-default btn_small">
                            Impor Data
                        </button>
                    </div>
                </div>
            </header>

            <!-- Main Managerial -->
            <main>
                <div class="container">
                    <div id="module" class="modal modal_module">
                        <div class="modal__overlay" data-dismiss="modal"></div>
                        <div class="modal__wrapper">
                            <div class="modal__header">
                                <div class="modal__header-wrapper">
                                    <h3 class="modal__title">Pilih Modul</h3>
                                </div>
                                <span class="icon icon-x-mark-mini" data-dismiss="modal"></span>
                            </div>
                            <form action="#">
                                <div class="modal__body">
                                    <div class="card">
                                        <div class="module">
                                            <div class="module__item">
                                                <input type="radio" name="mdl">
                                                <div class="module__icon-wrapper">
                                                    <img src="./../../../assets/images/flags/indonesia.svg"
                                                        alt="flag" />
                                                </div>
                                                <div class="module__content">
                                                    <h3>SIM Kepegawaian</h3>
                                                    <p>Super Administrator</p>
                                                </div>
                                            </div>
                                            <hr />
                                            <div class="module__item">
                                                <input type="radio" name="mdl">
                                                <div class="module__icon-wrapper">
                                                    <img src="./../../../assets/images/flags/malasya.svg" alt="flag" />
                                                </div>
                                                <div class="module__content">
                                                    <h3>SIM Administrasi Aplikasi</h3>
                                                    <p>Super Administrator</p>
                                                </div>
                                            </div>
                                            <hr />
                                            <div class="module__item">
                                                <input type="radio" name="mdl">
                                                <div class="module__icon-wrapper">
                                                    <img src="./../../../assets/images/flags/singapore.svg"
                                                        alt="flag" />
                                                </div>
                                                <div class="module__content">
                                                    <h3>SIM Keuangan</h3>
                                                    <p>Super Administrator</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal__footer">
                                    <button class="btn btn_outline-default btn_small" data-dismiss="modal">
                                        Batal
                                    </button>
                                    <button class="btn btn_primary btn_small" type="submit">Konfirmasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="filter-lain" class="modal">
                        <div class="modal__overlay" data-dismiss="modal"></div>
                        <div class="modal__wrapper">
                            <div class="modal__header">
                                <div class="modal__header-wrapper">
                                    <h3 class="modal__title">Filter Lain</h3>
                                </div>
                                <span class="icon icon-x-mark-mini" data-dismiss="modal"></span>
                            </div>
                            <form action="#">
                                <div class="modal__body">
                                    <div class="card">
                                        <div class="grid">
                                            <div class="col-12 col-md-6">
                                                <div class="form-control">
                                                    <label class="form-control__label" for="start-date">Tanggal
                                                        Mulai</label>
                                                    <input type="date" name="start_date" id="start-date">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-control">
                                                    <label class="form-control__label" for="end-date">Tanggal
                                                        Berakhir</label>
                                                    <input type="date" name="end_date" id="end-date">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-control">
                                                    <label class="form-control__label" for="select">Jenis</label>
                                                    <select name="Jenis" id="select">
                                                        <option value="1">Satu</option>
                                                        <option value="2">Dua</option>
                                                        <option value="3">Tiga</option>
                                                        <option value="4">Empat</option>
                                                        <option value="5">Lima</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-control">
                                                    <label class="form-control__label">Tanggal Mulai</label>
                                                    <div class="form-control__group">
                                                        <input type="radio" class="form-control__radio" id="label-1"
                                                            name="group">
                                                        <label for="label-1" class="form-control__label-radio">Radio
                                                            Basic</label>
                                                        <input type="radio" class="form-control__radio" id="label-2"
                                                            name="group">
                                                        <label for="label-2" class="form-control__label-radio">Radio
                                                            Basic</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal__footer">
                                    <button class="btn btn_outline-default btn_small" data-dismiss="modal">
                                        Batal
                                    </button>
                                    <button class="btn btn_primary btn_small" type="submit">Filter</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Biodata</h2>
                                <p class="card-subtitle">Informasi data diri pegawai</p>
                            </div>

                            <button class="btn btn_outline-default btn_outline-default">
                                <span class="icon icon-pencil-solid"></span> Ubah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <nav>
                                <ul class="nav-tabs nav-tabs_pills">
                                    <li class="tab__item active" data-toggle="tab" data-target="#menu1">
                                        Kepegawaian
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu2">
                                        Alamat & Domisili
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Kependudukan
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Rekening Bank
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Dokumen
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Lain - lain
                                    </li>
                                </ul>
                            </nav>

                            <div class="grid row-col-data">
                                <div class="col-sm-12 col-md-12 col-lg-2">
                                    <div class="avatar-profile avatar-profile_lg">
                                        <p>ml</p>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3 col-lg-2">
                                    <div class="col-data bordered">
                                        <div class="col-data__top">
                                            <h3 class="col-data__label">Nama Lengkap</h3>
                                            <p class="col-data__value">Mayang Larasati</p>
                                        </div>
                                        <div class="col-data__bottom">
                                            <h3 class="col-data__label">NIP</h3>
                                            <p class="col-data__value">0005117101</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3 col-lg-2">
                                    <div class="col-data bordered">
                                        <div class="col-data__top">
                                            <h3 class="col-data__label">Gelar Depan</h3>
                                            <p class="col-data__value">Prof. Dr.</p>
                                        </div>
                                        <div class="col-data__bottom">
                                            <h3 class="col-data__label">Gelar Belakang</h3>
                                            <p class="col-data__value">S.T.,M.Pd.</p>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-sm-6 col-md-3 col-lg-2">
                                    <div class="col-data bordered">
                                        <div class="col-data__top">
                                            <h3 class="col-data__label">Tempat Lahir</h3>
                                            <p class="col-data__value">Surabaya</p>
                                        </div>
                                        <div class="col-data__bottom">
                                            <h3 class="col-data__label">Tanggal Lahir</h3>
                                            <p class="col-data__value">26 September 1975</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3 col-lg-2">
                                    <div class="col-data bordered">
                                        <div class="col-data__top">
                                            <h3 class="col-data__label">Jenis Kelamin</h3>
                                            <p class="col-data__value">Perempuan</p>
                                        </div>
                                        <div class="col-data__bottom">
                                            <h3 class="col-data__label">Agama</h3>
                                            <p class="col-data__value">Islam</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-3 col-lg-2">
                                    <div class="col-data bordered">
                                        <div class="col-data__top">
                                            <h3 class="col-data__label">Tempat Lahir</h3>
                                            <p class="col-data__value">Surabaya</p>
                                        </div>
                                        <div class="col-data__bottom">
                                            <h3 class="col-data__label">Status Nikah</h3>
                                            <p class="col-data__value">Sudah Menikah</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a class="link" href="/#">
                                Lihat Lebih Banyak
                            </a>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Riwayat Kehadiran</h2>
                                <p class="card-subtitle">Informasi data kehadiran pegawai </p>
                            </div>

                            <button class="btn btn_outline-default btn_outline-default">
                                <span class="icon icon-pencil-solid"></span> Ubah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="card-table">
                                <div class="card-table__header">
                                    <div class="grid">
                                        <div class="col-12 col-sm-4 col-md-3">
                                            <div class="form-control">
                                                <select id="input-dropdown-2">
                                                    <option value="satu" data-alt="ID">
                                                        Periode 2023/2024
                                                    </option>
                                                    <option value="dua" data-alt="IDN INA AOWKAWOK">
                                                        Periode 2022/2023
                                                    </option>
                                                    <option value="tiga">
                                                        Periode 2021/2022
                                                    </option>
                                                    <option value="empat">
                                                        Periode 2020/2021
                                                    </option>
                                                    <option value="">Periode 2019/2020</option>
                                                    <option value="1">Periode 2018/2019</option>
                                                    <option value="2">Periode 2017/2018</option>
                                                    <option value="3">Periode 2016/2017</option>
                                                    <option value="4">Periode 2015/2016</option>
                                                    <option value="5">Periode 2014/2015</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-8 col-md-9">
                                            <div class="card-table__wrapper">
                                                <div class="card-table__header-left">
                                                    <button class="btn btn_outline-default" data-toggle="modal"
                                                        data-target="#filter-lain">
                                                        <span class="icon icon-adjustments-horizontal-solid"></span>
                                                        Filter Lain
                                                    </button>
                                                </div>
                                                <div class="card-table__header-right">
                                                    <div
                                                        class="form-control form-control_search form-control_expand-md">
                                                        <input type="text" placeholder="Cari data pegawai..." />
                                                        <span data-clear="input"></span>
                                                    </div>
                                                    <button class="btn btn_outline-default">
                                                        <span class="icon icon-printer-solid"></span>
                                                        Cetak
                                                    </button>
                                                    <div class="dropdown-action dropdown-action__end">
                                                        <button class="btn btn_outline-default" data-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <span class="icon icon-ellipsis-horizontal-solid"></span>
                                                            Lainnya
                                                        </button>
                                                        <div class="dropdown-action__list">
                                                            <div class="dropdown-action__item">
                                                                <a href="#">
                                                                    <span class="icon icon-cog-6-tooth"></span>
                                                                    Pengaturan
                                                                </a>
                                                            </div>
                                                            <div class="dropdown-action__item">
                                                                <button>
                                                                    <span class="icon icon-language-mini"></span>
                                                                    Bahasa Indonesia
                                                                </button>
                                                            </div>
                                                            <hr />
                                                            <div class="dropdown-action__item">
                                                                <button>
                                                                    <span
                                                                        class="icon icon-arrow-right-on-rectangle-mini"></span>
                                                                    Keluar
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-table__content">
                                    <div class="table-responsive">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th scope="col">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-all-item"
                                                                name="group">
                                                        </div>
                                                    </th>
                                                    <th scope="col" class="cell-sorting cell-sorting_active-asc">
                                                        Tanggal Presensi
                                                    </th>
                                                    <th scope="col" class="cell-sorting">
                                                        Hari Kerja ?
                                                    </th>
                                                    <th scope="col" class="cell-sorting">
                                                        Status
                                                    </th>
                                                    <th scope="col" class="cell-sorting">
                                                        Keterlambatan
                                                    </th>
                                                    <th scope="col" class="cell-sorting">
                                                        Keterangan
                                                    </th>
                                                    <th scope="col" class="cell__action">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td scope="row">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-item" id="check-1"
                                                                name="group">
                                                        </div>
                                                    </td>
                                                    <td>24 Nov 2023, 08:34</td>
                                                    <td>
                                                        <span class="icon icon-check-circle-solid"></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge_secondary-success">
                                                            Masuk Hari Kerja
                                                        </span>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>

                                                    <td>1 Jam 34 Menit</td>
                                                    <td scope="row" class="cell__action">
                                                        <div class="form-control">
                                                            <input type="checkbox" class="form-control__checkbox"
                                                                id="tolak-1" name="group">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td scope="row">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-item" id="check-2"
                                                                name="group">
                                                        </div>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>
                                                        <span class="icon icon-check-circle-solid"></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge_secondary-success">
                                                            Masuk Hari Kerja
                                                        </span>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>1 Jam 34 Menit</td>

                                                    <td scope="row" class="cell__action">
                                                        <div class="form-control">
                                                            <input type="checkbox" class="form-control__checkbox"
                                                                id="tolak-2" name="group">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td scope="row">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-item" id="check-3"
                                                                name="group">
                                                        </div>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>
                                                        <span class="icon icon-check-circle-solid"></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge_secondary-danger">
                                                            Tidak Masuk
                                                        </span>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>1 Jam 34 Menit</td>
                                                    <td scope="row" class="cell__action">
                                                        <div class="form-control">
                                                            <input type="checkbox" class="form-control__checkbox"
                                                                id="tolak-3" name="group">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td scope="row">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-item" id="check-3"
                                                                name="group">
                                                        </div>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>
                                                        <span class="icon icon-check-circle-solid"></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge_secondary-warning">
                                                            Sakit
                                                        </span>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>1 Jam 34 Menit</td>
                                                    <td scope="row" class="cell__action">
                                                        <div class="form-control">
                                                            <input type="checkbox" class="form-control__checkbox"
                                                                id="tolak-3" name="group">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr style="max-height: 20px; overflow: hidden;">
                                                    <td scope="row">
                                                        <div class="form-control">
                                                            <input type="checkbox"
                                                                class="form-control__checkbox check-item" id="check-3"
                                                                name="group">
                                                        </div>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>
                                                        <span class="icon icon-check-circle-solid"></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge_secondary-default">
                                                            Cuti
                                                        </span>
                                                    </td>
                                                    <td>23 Nov 2023, 09:00</td>
                                                    <td>1 Jam 34 Menit</td>
                                                    <td scope="row" class="cell__action">
                                                        <div class="form-control">
                                                            <input type="checkbox" class="form-control__checkbox"
                                                                id="tolak-3" name="group">
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="card-table__footer">
                                    <div class="card-table__footer-left">
                                        <p class="show-result">
                                            Menampilkan <b>1-10</b> dari Total 235 data
                                        </p>
                                    </div>
                                    <div class="card-table__footer-right">
                                        <div id="paginate-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Keluarga</h2>
                                <p class="card-subtitle">Informasi data keluarga pegawai</p>
                            </div>

                            <button class="btn btn_outline-default">
                                <span class="icon icon-plus-circle-solid"></span> Tambah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <nav>
                                <ul class="nav-tabs nav-tabs_pills">
                                    <li class="tab__item active" data-toggle="tab" data-target="#menu1">
                                        Pasangan
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu2">
                                        Anak
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Orang Tua
                                    </li>
                                </ul>
                            </nav>

                            <ul class="group-list">
                                <li class="list-item">
                                    <div class="list-item__info">
                                        <h3 class="list-item__label">
                                            Dony Mustafa Hamid S.Kom
                                            <span class="badge badge_secondary-success">
                                                Disetujui
                                            </span>
                                        </h3>
                                        <p class="list-item__value">25 Tahun • Wiraswasta</p>
                                    </div>
                                    <div class="list-item__action">
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-eye-solid"></span>
                                        </button>
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-ellipsis-vertical-solid"></span>
                                        </button>
                                    </div>
                                </li>
                                <li class="list-item">
                                    <div class="list-item__info">
                                        <h3 class="list-item__label">Mayang Larasati
                                            <span class="badge badge_secondary-warning">
                                                Proses Pengajuan
                                            </span>
                                        </h3>
                                        <p class="list-item__value">30 Tahun • CEO Plainthing Studio</p>

                                    </div>
                                    <div class="list-item__action">
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-eye-solid"></span>
                                        </button>
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-ellipsis-vertical-solid"></span>
                                        </button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer">
                            <a class="link" href="/#">
                                Lihat Lebih Banyak
                            </a>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Pendidikan</h2>
                                <p class="card-subtitle">Daftar pendidikan yang telah ditempuh</p>
                            </div>

                            <button class="btn btn_outline-default">
                                <span class="icon icon-plus-circle-solid"></span> Tambah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <ul class="group-list">
                                <li class="list-item">
                                    <div class="list-item__info">
                                        <h3 class="list-item__label">
                                            Universitas 17 Agustus
                                            <span class="badge badge_secondary-success">
                                                Disetujui
                                            </span>
                                        </h3>
                                        <p class="list-item__value">S1 - Teknik Informatika • Lulus Tahun 2018</p>
                                    </div>
                                    <div class="list-item__action">
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-eye-solid"></span>
                                        </button>
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-ellipsis-vertical-solid"></span>
                                        </button>
                                    </div>
                                </li>
                                <li class="list-item">
                                    <div class="list-item__info">
                                        <h3 class="list-item__label">Universitas indonesia
                                            <span class="badge badge_secondary-warning">
                                                Proses Pengajuan
                                            </span>
                                        </h3>
                                        <p class="list-item__value">S1 - Teknik Informatika • Lulus Tahun 2018</p>

                                    </div>
                                    <div class="list-item__action">
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-eye-solid"></span>
                                        </button>
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-ellipsis-vertical-solid"></span>
                                        </button>
                                    </div>
                                </li>
                                <li class="list-item">
                                    <div class="list-item__info">
                                        <h3 class="list-item__label">Universitas Surabaya
                                            <span class="badge badge_secondary-warning">
                                                Proses Pengajuan
                                            </span>
                                        </h3>
                                        <p class="list-item__value">S1 - Teknik Informatika • Lulus Tahun 2018</p>

                                    </div>
                                    <div class="list-item__action">
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-eye-solid"></span>
                                        </button>
                                        <button class="btn btn_outline-default btn_small">
                                            <span class="icon icon-ellipsis-vertical-solid"></span>
                                        </button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer">
                            <a class="link" href="/#">
                                Lihat Lebih Banyak
                            </a>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Keluarga</h2>
                                <p class="card-subtitle">Informasi data keluarga pegawai</p>
                            </div>

                            <button class="btn btn_outline-default">
                                <span class="icon icon-plus-circle-solid"></span> Tambah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <nav>
                                <ul class="nav-tabs nav-tabs_pills">
                                    <li class="tab__item active" data-toggle="tab" data-target="#menu1">
                                        Pasangan
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu2">
                                        Anak
                                    </li>
                                    <li class="tab__item" data-toggle="tab" data-target="#menu3">
                                        Orang Tua
                                    </li>
                                </ul>
                            </nav>

                            <div class="empty-detail">
                                <div class="empty-detail__wrapper">
                                    <div class="empty-detail__illustration">
                                        <img src="./../../../assets/images/empty-list-illustration.png"
                                            alt="illustration" />
                                    </div>
                                    <div class="empty-detail__content">
                                        <h1>Belum Ada Data</h1>
                                        <p>Silakan tambahkan data dengan cara klik tombol tambah baru</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-details">
                        <div class="card-header">
                            <div>
                                <h2 class="card-title">Pendidikan</h2>
                                <p class="card-subtitle">Daftar pendidikan yang telah ditempuh</p>
                            </div>

                            <button class="btn btn_outline-default">
                                <span class="icon icon-plus-circle-solid"></span> Tambah Data
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="empty-detail">
                                <div class="empty-detail__wrapper">
                                    <div class="empty-detail__illustration">
                                        <img src="./../../../assets/images/empty-list-illustration.png"
                                            alt="illustration" />
                                    </div>
                                    <div class="empty-detail__content">
                                        <h1>Belum Ada Data</h1>
                                        <p>Silakan tambahkan data dengan cara klik tombol tambah baru</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Footer Managerial -->
            <footer class="footer">
                <p>&copy; 2023 <b>&nbsp;SEVIMA&nbsp;</b> All Right Reserved, Powered by <b>&nbsp;SEVIMA Platform</b></p>
            </footer>
        </div>
    </div>

    <!-- [START] core script -->
    <script type="text/javascript" src="./../../../assets/jquery/jquery-3.6.1.min.js"></script>
    <!-- JQuery hanya untuk sementara ini -->
    <script type="text/javascript" src="./../../../assets/js/core/app.js"></script>
    <!-- [END] core script -->

    <!--[START] All script src-->
    <script type="text/javascript" src="./../../../assets/js/alert.js"></script>
    <script type="text/javascript" src="./../../../assets/js/avatar.js"></script>
    <script type="text/javascript" src="./../../../assets/js/collapse.js"></script>
    <script type="text/javascript" src="./../../../assets/js/dropdown-action.js"></script>
    <script type="text/javascript" src="./../../../assets/js/dropdown-menu.js"></script>
    <script type="text/javascript" src="./../../../assets/js/dropdown.js"></script>
    <script type="text/javascript" src="./../../../assets/js/modal.js"></script>
    <script type="text/javascript" src="./../../../assets/js/module.js"></script>
    <script type="text/javascript" src="./../../../assets/js/offcanvas.js"></script>
    <script type="text/javascript" src="./../../../assets/js/pagination.js"></script>
    <script type="text/javascript" src="./../../../assets/js/progress.js"></script>
    <script type="text/javascript" src="./../../../assets/js/tooltip.js"></script>
    <script type="text/javascript" src="./../../../assets/js/forms.js"></script>
    <script type="text/javascript" src="./../../../assets/js/slider.js"></script>
    <script type="text/javascript" src="./../../../assets/js/table.js"></script>
    <script type="text/javascript" src="./../../../assets/js/tabs.js"></script>
    <!--[END] All script src-->

    <script>
        let paginate = new Pagination(document.getElementById("paginate"), {
            url: "/pages/layouts/single-container.html?page=<<$page>>",
            total: 30,
            current: 5,
        });
    </script>
</body>

</html>
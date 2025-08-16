<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    
    <!-- theme meta -->
    <meta name="theme-name" content="App-EHM" />

    <title>App EHM-<?= $judul; ?></title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url(); ?>/_assets/theme/images/logoimg.png">
    <!-- Pignose Calender -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/pg-calendar/css/pignose.calendar.min.css" rel="stylesheet">
    <!-- Chartist -->
    <link rel="stylesheet" href="<?= base_url(); ?>/_assets/theme/plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>/_assets/theme/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css">
    <!-- Custom Stylesheet -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/tables/css/datatable/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>/_assets/theme/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url(); ?>/_assets/theme/css/sweetalert2.min.css">
    <script src="<?= base_url(); ?>/_assets/theme/js/jquery-3.7.1.min.js"></script>

    <!-- Custom Stylesheet -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/clockpicker/dist/jquery-clockpicker.min.css" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/jquery-asColorPicker-master/css/asColorPicker.css" rel="stylesheet">

    <!-- Date picker plugins css -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet">
    <!-- Daterange picker plugins css -->
    <link href="<?= base_url(); ?>/_assets/theme/plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>/_assets/theme/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">

    <link href="<?= base_url(); ?>/_assets/theme/css/style.css" rel="stylesheet">
    
        <!-- select 2 -->
    <!-- Tambahkan library Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

</head>

<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="loader">
            <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <div class="brand-logo">
                <a href="<?= base_url('home');?>">
                    <b class="logo-abbr"><img src="<?= base_url(); ?>/_assets/theme/images/logoimg.png" alt=""> </b>
                    <span class="logo-compact"><img src="<?= base_url(); ?>/_assets/theme/images/logoimg.png" alt=""></span>
                    <span class="brand-title">
                        <img src="<?= base_url(); ?>/_assets/theme/images/logo-text-ehm3.png" alt="">
                    </span>
                </a>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
              <div class="header">    
            <div class="header-content clearfix">

                <div class="nav-control">
                    <div class="hamburger">
                        <span class="toggle-icon"><i class="icon-menu"></i></span>
                    </div>
                </div>
                <div class="header-right">
                    <ul class="clearfix">
                        <li class="icons dropdown d-none d-md-flex">
                            <a href="javascript:void(0)" class="log-user"  data-toggle="dropdown">
                                <span><?= $this->session->userdata('name'); ?>
                            </a>
                        </li>
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative"   data-toggle="dropdown">
                                <span class="activity active"></span>
                                <img src="<?= base_url(); ?>/_assets/theme/images/user/form-user.png" height="40" width="40" alt="">
                            </div>
                            <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <!--<li>-->
                                        <!--    <a href="<?= base_url('Profile')?>"><i class="icon-user"></i> <span>Profile</span></a>-->
                                        <!--</li>-->
                                        <!--<hr class="my-2">-->
                                        <li><a href="<?= base_url('authentication/logout')?>"><i class="icon-key"></i> <span>Logout</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->
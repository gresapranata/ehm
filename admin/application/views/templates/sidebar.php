 <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="nk-sidebar">           
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <?php
                    if($this->session->userdata('role') == "PIC"){ ?>
                     <li class="nav-label">Dashboard</li>
                     <li>
                        <a class="has-arrow" href="<?= base_url('home');?>" aria-expanded="false">
                            <i class="fa fa-tachometer menu-icon"></i><span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-label">EHM</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-tags menu-icon" aria-hidden="true"></i> <span class="nav-text">Hours Meters</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= base_url('makejob');?>">Make Job</a></li>
                            <li><a href="<?= base_url('assigment');?>">Assigment</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-print menu-icon" aria-hidden="true"></i> <span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= base_url('report?d=u');?>">Usage Detail</a></li>
                        </ul>
                    </li>
                <?php }else{ ?>

                    <li class="nav-label">Dashboard</li>
                    <li>
                        <a class="has-arrow" href="<?= base_url('home');?>" aria-expanded="false">
                            <i class="fa fa-tachometer menu-icon"></i><span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-label">SYSTEM</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-cube menu-icon" aria-hidden="true"></i> <span class="nav-text">Data</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= base_url('job');?>">Job List</a></li>
                            <li><a href="<?= base_url('equipment');?>">Equipment</a></li>
                        </ul>
                    </li>
                    <li class="nav-label">EHM</li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-tags menu-icon" aria-hidden="true"></i> <span class="nav-text">Hours Meters</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= base_url('makejob');?>">Make Job</a></li>
                            <li><a href="<?= base_url('assigment');?>">Assigment</a></li>
                        </ul>
                    </li>
                    <li>
                        <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                            <i class="fa fa-print menu-icon" aria-hidden="true"></i> <span class="nav-text">Report</span>
                        </a>
                        <ul aria-expanded="false">
                            <li><a href="<?= base_url('report?d=u');?>">Usage Detail</a></li>
                        </ul>
                    </li>
                    <li class="nav-label">USER INFORMATION</li>
                    <li>
                        <a class="has-arrow" href="<?= base_url('userdata');?>" aria-expanded="false">
                            <i class="fa fa-cogs menu-icon"></i><span class="nav-text">User Data</span>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
        <!--**********************************
            Sidebar end
        ***********************************-->
                <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
<?php $directory = base_url('public/admin/')?>

<body>
<div id="app">
    <div id="sidebar" class="active">
        <div class="sidebar-wrapper active">
            <div class="sidebar-header">
                <div class="d-flex justify-content-between">
                    <div class="logo">
                        <a href="index.html"><img src="<?php echo $directory ?>assets/images/logo/logo.png" alt="Logo" srcset=""></a>
                    </div>
                    <div class="toggler">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
            <div class="sidebar-menu">
                <ul class="menu">
                    <li class="sidebar-title">Menu</li>

                    <li class="sidebar-item <?php if ($this->uri->segment(1) == 'dashboard'){echo 'active';} ?>">
                        <a href="<?php echo base_url('dashboard') ?>" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php if ($this->uri->segment(1) == 'laptop_list'){echo 'active';}elseif ($this->uri->segment(1) == 'laptop_add'){echo 'active';}elseif ($this->uri->segment(1) == 'laptop_view'){echo 'active';} ?>">
                        <a href="<?php echo base_url('laptop_list') ?>" class='sidebar-link'>
                            <i class="bi bi-laptop"></i>
                            <span>Laptops</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php if ($this->uri->segment(1) == 'phone_list'){echo 'active';}elseif ($this->uri->segment(1) == 'phone_add'){echo 'active';}elseif ($this->uri->segment(1) == 'phone_view'){echo 'active';} ?>">
                        <a href="<?php echo base_url('phone_list') ?>" class='sidebar-link'>
                            <i class="bi bi-phone"></i>
                            <span>Phones</span>
                        </a>
                    </li>

                </ul>
            </div>
            <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
        </div>
    </div>


<div id="main">
    <header class="mb-3">
        <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
        </a>
    </header>

    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>View</h3>
                    <p class="text-subtitle text-muted">The default layout </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard')?>">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">View</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="section">
            <div class="card" style="min-height: 600px">
                <div class="card-header">
                    <span style="font-size: 18px"><b>Laptop View</b></span>
                    <a href="<?php echo base_url('laptop_list') ?>" class="btn btn-outline-primary" style="float: right">Go back</a>
                </div>
                <div class="card-body">

                    <div id="carouselExampleFade" class="carousel slide carousel-fade"
                         data-bs-ride="carouselfade">

                        <ol class="carousel-indicators">
                            <li data-bs-target="#carouselExampleFade" data-bs-slide-to="0"
                                class="active"></li>

                            <?php if ($laptop_data['photo_2']){ ?>
                                <li data-bs-target="#carouselExampleFade" data-bs-slide-to="1"></li>
                            <?php } ?>

                            <?php if ($laptop_data['photo_3']){ ?>
                                <li data-bs-target="#carouselExampleFade" data-bs-slide-to="2"></li>
                            <?php } ?>

                            <?php if ($laptop_data['photo_4']){ ?>
                                <li data-bs-target="#carouselExampleFade" data-bs-slide-to="3"></li>
                            <?php } ?>
                        </ol>

                        <div class="carousel-inner">

                            <div class="carousel-item active">
                                <?php if ($laptop_data['photo']){ ?>
                                    <img src="<?php echo base_url('uploads/laptops/'.$laptop_data['photo'])?>" class="d-block w-100" alt="...">
                                <?php }else{ ?>
                                    <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" class="d-block w-100" alt="...">
                                <?php } ?>
                            </div>

                            <?php if ($laptop_data['photo_2']){ ?>
                                <div class="carousel-item">
                                    <img src="<?php echo base_url('uploads/laptops/'.$laptop_data['photo_2'])?>" class="d-block w-100" alt="...">
                                </div>
                            <?php } ?>

                            <?php if ($laptop_data['photo_3']){ ?>
                                <div class="carousel-item">
                                    <img src="<?php echo base_url('uploads/laptops/'.$laptop_data['photo_3'])?>" class="d-block w-100" alt="...">
                                </div>
                            <?php } ?>

                            <?php if ($laptop_data['photo_4']){ ?>
                                <div class="carousel-item">
                                    <img src="<?php echo base_url('uploads/laptops/'.$laptop_data['photo_4'])?>" class="d-block w-100" alt="...">
                                </div>
                            <?php } ?>


                        </div>
                        <a class="carousel-control-prev" href="#carouselExampleFade" role="button"
                           data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleFade" role="button"
                           data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </a>
                    </div>

                    <br>
                    <h3><?php echo $laptop_data['name'] ?></h3>
                    <br>
                    <h4><?php echo $laptop_data['description'] ?></h4>
                    <br>
                    <h4><?php echo $laptop_data['details'] ?></h4>
                    <br>





                    </div>
                </div>
            </div>
        </section>
    </div>

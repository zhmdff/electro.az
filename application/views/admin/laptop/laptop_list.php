<link rel="stylesheet" href="<?php echo base_url('public/admin/')?>assets/vendors/simple-datatables/style.css">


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
                        <h3>Laptops</h3>
                        <p class="text-subtitle text-muted">See all laptops</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Laptops</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <span>All Laptops</span>
                        <a href="<?php echo base_url('laptop_add') ?>" class="btn btn-outline-success" style="float: right">Add Laptop</a>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="table1">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Brand</th>
                                <th>Color</th>
                                <th>Status</th>
                                <th>Current Price</th>
                                <th>Old Price</th>
                                <th>Img</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($laptop_data as $item) { ?>
                                    <tr>
                                        <td><?php echo $item['name'] ?></td>
                                        <td><?php echo $item['brand'] ?></td>
                                        <td><?php echo $item['color'] ?></td>
                                        <td>
                                            <?php if ($item['status'] == 'in_stock'){ ?>
                                                <span class="badge bg-success">In Stock</span>
                                            <?php }else{ ?>
                                                <span class="badge bg-danger">Out Of Stock</span>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo $item['current_price'].'₼' ?></td>
                                        <td>
                                            <?php if ($item['old_price']){
                                                echo $item['old_price'].'₼';
                                            }else{
                                                echo 'No Discount';} ?>
                                        </td>
                                        <td>
                                            <?php if ($item['photo']){ ?>
                                                <img src="<?php echo base_url('uploads/laptops/').$item['photo'] ?>" style="width: 40px;height: 40px;object-fit: cover;border-radius: 5px">
                                            <?php }else{ ?>
                                                <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" style="width: 40px;height: 40px;object-fit: cover;border-radius: 5px">
                                            <?php } ?>
                                        </td>
                                        <td style="padding-left: 40px; font-size: 20px;">
                                            <a href="<?php echo base_url('laptop_view/'.$item['id']); ?>" class="text-secondary font-weight-bold text-xs">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            /
                                            <a href="<?php echo base_url('laptop_edit/'.$item['id']); ?>" class="text-secondary font-weight-bold text-xs">
                                                <i class="bi bi-pen"></i>
                                            </a>
                                            /
                                            <a href="<?php echo base_url('laptop_delete/'.$item['id']); ?>" onclick="return confirm('Məlumati Silmək İstədiyinizə Əminsiniz?')" class="text-secondary font-weight-bold text-xs">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>

                            </tbody>
                        </table>
                    </div>
                </div>

            </section>
        </div>


<script src="<?php echo base_url('public/admin/')?>assets/vendors/simple-datatables/simple-datatables.js"></script>
<script>
    // Simple Datatable
    let table1 = document.querySelector('#table1');
    let dataTable = new simpleDatatables.DataTable(table1);
</script>
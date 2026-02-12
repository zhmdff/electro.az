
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
                    <h3>Add Laptop</h3>
                    <p class="text-subtitle text-muted">The default layout </p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard')?>">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Laptop</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section id="multiple-column-form">
            <div class="row match-height">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <span style="font-size: 18px"><b>Edit Laptop</b></span>
                            <a href="<?php echo base_url('laptop_list') ?>" class="btn btn-outline-primary" style="float: right">Go back</a>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form action="<?php echo base_url('laptop_edit_act/'.$laptop_data['id']) ?>" class="form" method="post" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                <input type="text" id="name" class="form-control"
                                                       placeholder="Laptop Name" name="name" value="<?php echo $laptop_data['name'] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="brand">Brand</label>
                                                <input type="text" id="brand" class="form-control"
                                                       placeholder="Laptop Brand" name="brand" value="<?php echo $laptop_data['brand'] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea name="description" id="description"
                                                          cols="30" rows="10" class="form-control"><?php echo $laptop_data['description'] ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label for="details">Details</label>
                                                <textarea name="details" id="details" cols="30" rows="10" class="form-control"><?php echo $laptop_data['details'] ?></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="color">Color</label>
                                                <input type="text" id="color" class="form-control"
                                                       placeholder="Laptop Color" name="color" value="<?php echo $laptop_data['color'] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option <?php if ($laptop_data['status'] == ''){echo 'SELECTED';} ?> value="">Select Status</option>
                                                    <option <?php if ($laptop_data['status'] == 'in_stock'){echo 'SELECTED';} ?> value="in_stock">In Stock</option>
                                                    <option <?php if ($laptop_data['status'] == 'out_of_stock'){echo 'SELECTED';} ?> value="out_of_stock">Out Of Stock</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="price">Current Price</label>
                                                <input type="number" id="price" class="form-control"
                                                       name="current_price" placeholder="Current Laptop Price" value="<?php echo $laptop_data['current_price'] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="discount_price">Old Price</label>
                                                <input type="number" id="discount_price" class="form-control"
                                                       name="old_price" placeholder="Laptop Old Price" value="<?php echo $laptop_data['old_price'] ?>">
                                            </div>
                                        </div>

                                        <br>

                                        <div class="col-md-12 col-12">
                                            <fieldset class="form-group">

                                                <label for="img" style=" margin-top: 15px">
                                                    <span>Img</span>
                                                    <br>
                                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer;margin-right: 10px"></i>
                                                    <input type="file" id="img" name="file" hidden>
                                                    <br>
                                                    <?php if ($laptop_data['photo']){ ?>
                                                        <img src="<?php echo base_url('uploads/laptops/').$laptop_data['photo'] ?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php }else{ ?>
                                                        <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php } ?>
                                                </label>

                                                <label for="img_2" style=" margin-top: 15px">
                                                    <span>Img 2</span>
                                                    <br>
                                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer;margin-right: 10px"></i>
                                                    <input type="file" id="img_2" name="file_2" hidden>
                                                    <br>
                                                    <?php if ($laptop_data['photo_2']){ ?>
                                                        <img src="<?php echo base_url('uploads/laptops/').$laptop_data['photo_2'] ?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php }else{ ?>
                                                        <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php } ?>
                                                </label>

                                                <label for="img_3" style=" margin-top: 15px">
                                                    <span>Img 3</span>
                                                    <br>
                                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer;margin-right: 10px"></i>
                                                    <input type="file" id="img_3" name="file_3" hidden>
                                                    <br>
                                                    <?php if ($laptop_data['photo_3']){ ?>
                                                        <img src="<?php echo base_url('uploads/laptops/').$laptop_data['photo_3'] ?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php }else{ ?>
                                                        <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php } ?>
                                                </label>

                                                <label for="img_4" style=" margin-top: 15px">
                                                    <span>Img 4</span>
                                                    <br>
                                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer;margin-right: 10px"></i>
                                                    <input type="file" id="img_4" name="file_4" hidden>
                                                    <br>
                                                    <?php if ($laptop_data['photo_4']){ ?>
                                                        <img src="<?php echo base_url('uploads/laptops/').$laptop_data['photo_4'] ?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php }else{ ?>
                                                        <img src="<?php echo base_url('public/admin/assets/images/no-image.png')?>" style="width: 50px;height: 50px;object-fit: cover;border-radius: 5px">
                                                    <?php } ?>
                                                </label>

                                            </fieldset>
                                        </div>

                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit"
                                                    class="btn btn-primary me-1 mb-1">Submit</button>
                                            <button type="reset"
                                                    class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

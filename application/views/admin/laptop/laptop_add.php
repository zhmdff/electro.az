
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
                            <span style="font-size: 18px"><b>Add Laptop</b></span>
                            <a href="<?php echo base_url('laptop_list') ?>" class="btn btn-outline-primary" style="float: right">Go back</a>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <form action="<?php echo base_url('laptop_add_act')?>" class="form" method="post" enctype="multipart/form-data">
                                    <div class="row">

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                <input type="text" id="name" class="form-control"
                                                       placeholder="Laptop Name" name="name">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="brand">Brand</label>
                                                <input type="text" id="brand" class="form-control"
                                                       placeholder="Laptop Brand" name="brand">
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label for="description">Description</label>
                                                <textarea name="description" id="description"
                                                          cols="30" rows="10" class="form-control"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-12 col-12">
                                            <div class="form-group">
                                                <label for="details">Details</label>
                                                <textarea name="details" id="details" cols="30" rows="10" class="form-control"></textarea>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="color">Color</label>
                                                <input type="text" id="color" class="form-control"
                                                       placeholder="Laptop Color" name="color">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="">Select Status</option>
                                                    <option value="in_stock">In Stock</option>
                                                    <option value="out_of_stock">Out Of Stock</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="price">Price</label>
                                                <input type="number" id="price" class="form-control"
                                                       name="current_price" placeholder="Laptop Price">
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="discount_price">Discount Price</label>
                                                <input type="number" id="discount_price" class="form-control"
                                                       name="old_price" placeholder="Laptop Discount Price">
                                            </div>
                                        </div>

                                        <br>

                                        <div class="col-md-12 col-12">
                                            <fieldset class="form-group">
                                                <p style="margin-bottom: 0">Images</p>
                                                <label for="img" style=" margin-top: 15px">
                                                    <i class="bi bi-image" style="font-size: 45px;cursor: pointer"></i>
                                                    <input type="file" id="img" name="file" hidden>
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

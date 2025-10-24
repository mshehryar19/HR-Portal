<div class="col-lg-12" style="margin-top: 20px;">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!--------------------- CONFIRMATION MESSAGE ------------------------------->
    <h4 class="mb-0">
        <?php 
             if($this->session->flashdata("error_msg") != ''){?>
        <div class="alert alert-danger">
            <button class="close" data-dismiss="alert"></button>
            <?php echo $this->session->flashdata("error_msg");?>
        </div>
        <?php
            }
          ?>
        <?php 
             if($this->session->flashdata("success") != ''){?>
        <div class="alert alert-success">
            <button class="close" data-dismiss="alert"></button>
            <?php echo $this->session->flashdata("success");?>
        </div>
        <?php
            }
          ?>

    </h4>
    <!--------------------- CONFIRMATION MESSAGE ------------------------------->

    <div class="container mt-5">


    <div class="shadow-lg p-5 bg-white rounded">
        
        <h3>Employee Feedback</h3>
        <div class="d-flex justify-content-end align-items-center mb-4">
            <!--<a href="<?= base_url('admin/feedback_form') ?>" class="btn btn-sm btn-success">Give Feedback</a>-->
            <!--<button id="download" onclick="submitDownloadForm()" class="btn btn-success btn-sm ms-2">Download All</button>-->
            <!--<a href="<?php echo base_url('admin/download_all') ?>" class="btn btn-success btn-sm ms-2">Download</a>-->
        </div>
        <div class="col-sm-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <?php echo form_open("admin/download_feedback", array('id' => 'list_all_filter', 'novalidate' => 'novalidate', 'enctype' => 'multipart/form-data' ));?>
                        <div class="row g-3 justify-content-center align-items-end">
                
                            <div class="col-md-3">
                                <label for="From" class="form-label">From</label>
                                <input type="date" class="form-control" name="from_date" id="from_date">
                            </div>

                            <div class="col-md-3">
                                <label for="To" class="form-label">To</label>
                                <input type="date" class="form-control" name="to_date" id="to_date">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" name = "submit" value="Download" class="btn btn-sm btn-success">Download</button>
                            </div> 
                        </div>
                        <?php echo form_close();?>
                    </div>
                </div>
            </div>
        </div>

        <table class="table table-striped table-bordered shadow-lg">
            <thead class="table text-center">
                <tr>
                    <th><strong>#</strong></th>
                    <th><strong>Date</strong></th>
                    <th><strong>Action</strong></th>
                    <!--<th>Action</th>-->
                </tr>
            </thead>

            <tbody class="text-center">
                <?php if (!empty($feedbacks)): ?>
                    <?php $i = 1; foreach ($feedbacks as $feedback): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $feedback->created_at ?></td>
                            <td>
                                <a href="<?= base_url('admin/download_feedback/'.$feedback->created_at) ?>" class="btn btn-sm btn-primary">Download</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3">No Record found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Bootstrap 5 JS (required for alert dismissible) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</div>
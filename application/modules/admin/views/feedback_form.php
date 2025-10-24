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
    <style>
        .heart-rating {
        font-size: 2.5rem;
        cursor: pointer;
        user-select: none;
        }

        .heart {
        transition: color 0.2s;
        }

        .color-red{
            color: red;
        }
    </style>

    <div class="container mt-4">
    <!-- Alert Messages -->
    <?php if ($this->session->flashdata("error_msg")): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata("error_msg"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata("success")): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata("success"); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Feedback Form -->
    <div class="container w-50 my-5">
        <form class="bg-white p-5 rounded shadow-sm" method="POST" action="<?= base_url('admin/submit_feedback') ?>">
            <input type="hidden" id="ein">
            <h2 class="mb-4 text-center">Employee Feedback Form</h2>
            <h5 class="color-red">* Indicates required question</h5>

            <div class="mb-4">
                <label for="name" class="form-label">Name <span class="color-red">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <!-- Enjoy Work -->
            <div class="mb-4">
                <label class="form-label">Q1. How much do you enjoy your daily work here? <span class="color-red">*</span></label>
                <div class="heart-rating text-center" data-input-id="rating_enjoyment">
                    <span class="heart" data-value="1">🤍</span>
                    <span class="heart" data-value="2">🤍</span>
                    <span class="heart" data-value="3">🤍</span>
                    <span class="heart" data-value="4">🤍</span>
                    <span class="heart" data-value="5">🤍</span>
                    <input type="hidden" name="rating_enjoyment" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Why did you give this rating? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="rating_reason" required>
            </div>

            <!-- Appreciation -->
            <div class="mb-4">
                <label class="form-label">Q2. Do you feel appreciated for your work? <span class="color-red">*</span></label>
                <div class="heart-rating text-center" data-input-id="rating_appreciation">
                    <span class="heart" data-value="1">🤍</span>
                    <span class="heart" data-value="2">🤍</span>
                    <span class="heart" data-value="3">🤍</span>
                    <span class="heart" data-value="4">🤍</span>
                    <span class="heart" data-value="5">🤍</span>
                    <input type="hidden" name="rating_appreciation" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">What kind of appreciation matters most to you? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="appreciation_type" required>
            </div>

            <!-- Learning -->
            <div class="mb-4">
                <label class="form-label">Q3. Do you feel you are learning new things? <span class="color-red">*</span></label>
                <div class="heart-rating text-center" data-input-id="rating_learning">
                    <span class="heart" data-value="1">🤍</span>
                    <span class="heart" data-value="2">🤍</span>
                    <span class="heart" data-value="3">🤍</span>
                    <span class="heart" data-value="4">🤍</span>
                    <span class="heart" data-value="5">🤍</span>
                    <input type="hidden" name="rating_learning" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Would you like more training or new challenges? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="training_needs" required>
            </div>

            <!-- Support -->
            <div class="mb-4">
                <label class="form-label">Q4. How supported do you feel by your manager or team? <span class="color-red">*</span></label>
                <div class="heart-rating text-center" data-input-id="rating_support">
                    <span class="heart" data-value="1">🤍</span>
                    <span class="heart" data-value="2">🤍</span>
                    <span class="heart" data-value="3">🤍</span>
                    <span class="heart" data-value="4">🤍</span>
                    <span class="heart" data-value="5">🤍</span>
                    <input type="hidden" name="rating_support" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Q5. Is there anything that would help you feel more supported? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="support_suggestions" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Q6. What is one thing we could improve that would help you do your job better? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="job_improvement" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Q7. What would make you excited to stay here for the next 1–2 years? <span class="color-red">*</span></label>
                <input type="text" class="form-control" name="stay_motivation" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap 5 JS for dismissible alerts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Heart Rating Script -->
<script>
    document.querySelectorAll('.heart-rating').forEach(group => {
        const hearts = group.querySelectorAll('.heart');
        const input  = group.querySelector('input[type="hidden"]');

        hearts.forEach(heart => {
            heart.addEventListener('click', () => {
                const selectedValue = parseInt(heart.getAttribute('data-value'));
                input.value = selectedValue;

                hearts.forEach(h => {
                    const value = parseInt(h.getAttribute('data-value'));
                    h.textContent = value <= selectedValue ? '❤️' : '🤍';
                });
            });
        });
    });
</script>
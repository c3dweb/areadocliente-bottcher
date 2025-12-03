<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title><?= $this->configsite->getTitle() ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="">

        <!-- Le styles -->
        <link href="<?= site_url('assets/css/core/bootstrap.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/css/core/bootstrap-responsive.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/css/app.css') ?>" rel="stylesheet">
        <link href="<?= site_url('assets/css/colors.css') ?>" rel="stylesheet">

        <!-- HTML5 shim, for IE6-8 support of HTML5 elements -->
        <!--[if lt IE 9]>
          <script src="<?= site_url('assets/js/core/html5shiv.js') ?>"></script>
        <![endif]-->

        <script src="<?= site_url('assets/js/core/jquery.js') ?>"></script>
    </head>

    <body>
        <?php if(isset($msg)){ ?>
        <section class="container">
            <div class="row-fluid">
                <div class="span6 offset3">
                    <p class="alert alert-<?= $msg_type ?>"><?= $msg ?></p>
                </div>
            </div>
        </section>
        <?php } ?>
        
        <?php $this->load->view($view) ?>
        
        <input type="hidden" id="site-url" value="<?= site_url() ?>" />
        <script src="<?= site_url('assets/js/core/bootstrap.min.js') ?>"></script>
        <script src="<?= site_url('assets/js/form.js') ?>"></script>
        <script src="<?= site_url('assets/js/app.js') ?>"></script>
        
    </body>
</html>




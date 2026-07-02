<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= base_url('static/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('static/admin/css/login.css') ?>">

    <title><?php echo( TITULO_SITE.' - Login' ); ?></title>
</head>

<body>

    <div class="container">

        <div class="d-flex justify-content-center h-100">

            <div class="card">

                <div class="carf-header d-flex justify-content-center p-3">
                    <img class="logo" src="<?= base_url('static/images/logos/logo-bombas-rowa.svg') ?>" alt="Bombas Rowa">
                </div>

                <div id="alert" class="p-2 alert alert-danger mr-4 ml-4" role="alert"></div>
                
                <div class="card-body pt-0">

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <svg width="16px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M12 1H4a1 1 0 0 0-1 1v10.755S4 11 8 11s5 1.755 5 1.755V2a1 1 0 0 0-1-1zM4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4z" />
                                    <path fill-rule="evenodd" d="M8 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                                </svg>
                            </span>
                        </div>
                        <input type="text" id="user-login" class="form-control" placeholder="login">
                    </div>

                    <div class="input-group form-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">
                                <svg width="16px" viewBox="-5 -5 25 25" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M8 0a1 1 0 0 1 1 1v5.268l4.562-2.634a1 1 0 1 1 1 1.732L10 8l4.562 2.634a1 1 0 1 1-1 1.732L9 9.732V15a1 1 0 1 1-2 0V9.732l-4.562 2.634a1 1 0 1 1-1-1.732L6 8 1.438 5.366a1 1 0 0 1 1-1.732L7 6.268V1a1 1 0 0 1 1-1z" />
                                </svg>
                            </span>
                        </div>
                        <input type="password" id="user-password" class="form-control" placeholder="senha" autocomplete="off">
                    </div>

                </div>

                <div class="card-footer">
                    <div class="form-group">
                        <button id="btn-login" class="btn btn-dark float-right">Entrar</button>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <script>var base_url = '<?= base_url(); ?>';</script>
    <script src="<?= base_url('static/js/jquery-3.5.1.min.js') ?>"></script>
    <script src="<?= base_url('static/admin/js/admin-login.js') ?>"></script>

</body>

</html>
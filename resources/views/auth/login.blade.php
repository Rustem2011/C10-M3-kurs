<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo e(__('messages.login_title')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('resources/css/app.css')); ?>" rel="stylesheet">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body class="d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-end mb-3 gap-2">
                            <a href="<?php echo e(route('lang.switch', 'tr')); ?>" class="btn btn-sm btn-outline-secondary">TR</a>
                            <a href="<?php echo e(route('lang.switch', 'en')); ?>" class="btn btn-sm btn-outline-secondary">EN</a>
                            <a href="<?php echo e(route('lang.switch', 'ru')); ?>" class="btn btn-sm btn-outline-secondary">RU</a>
                        </div>
                        <h3 class="text-center mb-4 font-weight-bold"><?php echo e(__('messages.login_title')); ?></h3>
                        
                        
                        @if($errors->has('login_error'))
                            <div class="alert alert-danger text-center py-2 text-sm">
                                {{ $errors->first('login_error') }}
                            </div>
                        @endif

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label"><?php echo e(__('messages.username')); ?></label>
                                <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?php echo e(__('messages.password')); ?></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 mt-2"><?php echo e(__('messages.login_button')); ?></button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="<?php echo e(route('home')); ?>" class="text-decoration-none"><?php echo e(__('messages.back_to_home')); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
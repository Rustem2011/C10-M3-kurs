<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo e(__('messages.edit_student')); ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow-sm border-0 p-4">
            <h3 class="mb-4"><?php echo e(__('messages.edit_student')); ?></h3>
            <form action="<?php echo e(route('admin.students.update', $student)); ?>" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label"><?php echo e(__('messages.name')); ?></label>
                    <input type="text" name="name" value="<?php echo e(old('name', $student->name)); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo e(__('messages.student_number')); ?></label>
                    <input type="text" name="student_number" value="<?php echo e(old('student_number', $student->student_number)); ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?php echo e(__('messages.email')); ?></label>
                    <input type="email" name="email" value="<?php echo e(old('email', $student->email)); ?>" class="form-control" required>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary"><?php echo e(__('messages.save')); ?></button>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-secondary"><?php echo e(__('messages.cancel')); ?></a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo e(__('messages.home_title')); ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('resources/css/app.css')); ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>"><?php echo e(__('messages.home_title')); ?></a>
            <div class="d-flex gap-2">
                <a href="<?php echo e(route('lang.switch', 'tr')); ?>" class="btn btn-sm btn-outline-light">TR</a>
                <a href="<?php echo e(route('lang.switch', 'en')); ?>" class="btn btn-sm btn-outline-light">EN</a>
                <a href="<?php echo e(route('lang.switch', 'ru')); ?>" class="btn btn-sm btn-outline-light">RU</a>
                <a href="<?php echo e(route('login')); ?>" class="btn btn-sm btn-light text-dark"><?php echo e(__('messages.login_button')); ?></a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold"><?php echo e(__('messages.home_welcome')); ?></h1>
            <p class="text-muted"><?php echo e(__('messages.home_intro')); ?></p>
        </div>

        <div class="row gy-4">
            <div class="col-md-3">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <h2 class="text-primary fw-bold"><?php echo e($teachers->count()); ?></h2>
                    <p class="mb-0"><?php echo e(__('messages.teachers')); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <h2 class="text-success fw-bold"><?php echo e($students->count()); ?></h2>
                    <p class="mb-0"><?php echo e(__('messages.students')); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <h2 class="text-warning fw-bold"><?php echo e($courses->count()); ?></h2>
                    <p class="mb-0"><?php echo e(__('messages.courses')); ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <h2 class="text-danger fw-bold"><?php echo e($events->count()); ?></h2>
                    <p class="mb-0"><?php echo e(__('messages.events')); ?></p>
                </div>
            </div>
        </div>

        <div class="row gy-4 mt-4">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><?php echo e(__('messages.teachers')); ?></h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.name')); ?></th><th><?php echo e(__('messages.branch')); ?></th></tr></thead>
                            <tbody>
                                @foreach($teachers as $teacher)
                                <tr><td>{{ $teacher->id }}</td><td>{{ $teacher->name }}</td><td>{{ $teacher->branch }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0 position-relative">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php echo e(__('messages.students')); ?></h5>
                            <span class="text-muted small"><?php echo e(__('messages.showing_students', ['shown' => $studentPreview->count(), 'total' => $students->count()])); ?></span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.name')); ?></th></tr></thead>
                            <tbody>
                                @foreach($students as $student)
                                <tr class="student-row {{ $loop->iteration > 30 ? 'd-none' : '' }}"><td>{{ $student->id }}</td><td>{{ $student->name }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="position-absolute bottom-0 end-0 p-3">
                        <button id="showAllStudents" class="btn btn-sm btn-primary">
                            <?php echo e(__('messages.show_all_students')); ?> →
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><?php echo e(__('messages.courses')); ?></h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.title')); ?></th></tr></thead>
                            <tbody>
                                @foreach($courses as $index => $course)
                                <tr class="course-row {{ $loop->iteration > 10 ? 'd-none' : '' }}"><td>{{ $course->id }}</td><td>{{ $course->title }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="position-absolute bottom-0 end-0 p-3">
                        <button id="showAllCourses" class="btn btn-sm btn-primary">
                            <?php echo e(__('messages.show_all_courses')); ?> →
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><?php echo e(__('messages.events')); ?></h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped mb-0">
                            <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.title')); ?></th><th><?php echo e(__('messages.location')); ?></th></tr></thead>
                            <tbody>
                                @foreach($events as $event)
                                <tr><td>{{ $event->id }}</td><td>{{ $event->title }}</td><td>{{ $event->location }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var button = document.getElementById('showAllStudents');
            if (!button) {
                return;
            }

            button.addEventListener('click', function () {
                document.querySelectorAll('.student-row.d-none').forEach(function (row) {
                    row.classList.remove('d-none');
                });
                button.classList.add('d-none');
            });
            var courseBtn = document.getElementById('showAllCourses');
            if (courseBtn) {
                courseBtn.addEventListener('click', function () {
                    document.querySelectorAll('.course-row.d-none').forEach(function (row) {
                        row.classList.remove('d-none');
                    });
                    courseBtn.classList.add('d-none');
                });
            }
        });
    </script>
</body>
</html>

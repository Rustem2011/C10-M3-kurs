<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo e(__('messages.categories')); ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('resources/css/app.css')); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><?php echo e(__('messages.categories')); ?></span>
        <div>
            <a href="<?php echo e(route('lang.switch', 'en')); ?>" class="btn btn-sm btn-outline-light">EN</a>
            <a href="<?php echo e(route('lang.switch', 'ru')); ?>" class="btn btn-sm btn-outline-light">RU</a>
            <a href="<?php echo e(route('lang.switch', 'tr')); ?>" class="btn btn-sm btn-outline-light">TR</a>
        </div>
        <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-light"><?php echo e(__('messages.logout')); ?></button>
        </form>
    </div>
</nav>

<div class="container my-5">
    <div class="row text-center mb-5">
        <div class="col-md-3">
            <div class="card bg-white border-0 shadow-sm p-3">
                <h2 class="text-primary fw-bold"><?php echo e($teachers->count()); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.teachers')); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white border-0 shadow-sm p-3">
                <h2 class="text-success fw-bold"><?php echo e($students->count()); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.students')); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white border-0 shadow-sm p-3">
                <h2 class="text-warning fw-bold"><?php echo e($courses->count()); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.courses')); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-white border-0 shadow-sm p-3">
                <h2 class="text-danger fw-bold"><?php echo e($events->count()); ?></h2>
                <p class="text-muted mb-0"><?php echo e(__('messages.events')); ?></p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item"><button class="nav-link active text-dark" id="t1" data-bs-toggle="tab" data-bs-target="#teachers" type="button"><?php echo e(__('messages.teachers')); ?></button></li>
            <li class="nav-item"><button class="nav-link text-dark" id="t2" data-bs-toggle="tab" data-bs-target="#students" type="button"><?php echo e(__('messages.students')); ?></button></li>
            <li class="nav-item"><button class="nav-link text-dark" id="t3" data-bs-toggle="tab" data-bs-target="#courses" type="button"><?php echo e(__('messages.courses')); ?></button></li>
            <li class="nav-item"><button class="nav-link text-dark" id="t4" data-bs-toggle="tab" data-bs-target="#events" type="button"><?php echo e(__('messages.events')); ?></button></li>
        </ul>

        <div class="tab-content mt-3" id="myTabContent">
            <div class="tab-pane fade show active" id="teachers">
                <table class="table table-striped align-middle">
                    <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.name')); ?></th><th><?php echo e(__('messages.branch')); ?></th><th><?php echo e(__('messages.email')); ?></th></tr></thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr><td><?php echo e($teacher->id); ?></td><td><?php echo e($teacher->name); ?></td><td><?php echo e($teacher->branch); ?></td><td><?php echo e($teacher->email); ?></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="students">
                <table class="table table-striped align-middle">
                    <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.name')); ?></th><th><?php echo e(__('messages.student_number')); ?></th><th><?php echo e(__('messages.email')); ?></th></tr></thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr><td><?php echo e($student->id); ?></td><td><?php echo e($student->name); ?></td><td><?php echo e($student->student_number); ?></td><td><?php echo e($student->email); ?></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="courses">
                <table class="table table-striped align-middle">
                    <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.title')); ?></th><th><?php echo e(__('messages.duration')); ?></th></tr></thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr><td><?php echo e($course->id); ?></td><td><?php echo e($course->title); ?></td><td><?php echo e($course->duration); ?></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="events">
                <table class="table table-striped align-middle">
                    <thead><tr><th><?php echo e(__('messages.id')); ?></th><th><?php echo e(__('messages.title')); ?></th><th><?php echo e(__('messages.event_date')); ?></th><th><?php echo e(__('messages.location')); ?></th></tr></thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr><td><?php echo e($event->id); ?></td><td><?php echo e($event->title); ?></td><td><?php echo e($event->event_date); ?></td><td><?php echo e($event->location); ?></td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

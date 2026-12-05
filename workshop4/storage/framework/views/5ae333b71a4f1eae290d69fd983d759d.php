<nav class="navbar">
<a href="<?php echo e(url('/')); ?>" class="brand">Training Institute</a>

<div>
<a href="<?php echo e(route('students.index')); ?>"
class="<?php echo e(request()->routeIs('students.*') ? 'active' : ''); ?>">
Students
</a>
<a href="<?php echo e(route('courses.index')); ?>"
class="<?php echo e(request()->routeIs('courses.*') ? 'active' : ''); ?>">
Courses
</a>
</div>
</nav><?php /**PATH /home/kashyap/advstack/projects/workshop4/resources/views/components/navbar.blade.php ENDPATH**/ ?>
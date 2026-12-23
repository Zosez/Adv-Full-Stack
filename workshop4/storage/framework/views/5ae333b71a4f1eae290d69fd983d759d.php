<nav>
    <?php if(auth()->guard()->guest()): ?>
        <a href="/register">Register</a>
        <a href="/login">Login</a>
    <?php endif; ?>

    <?php if(auth()->guard()->check()): ?>
        <a href="/courses">Courses</a>
        <a href="/students">Students</a>
        <form method="POST" action="/logout" style="display:inline;">
            <?php echo csrf_field(); ?>
            <button type="submit">Log Out</button>
        </form>
    <?php endif; ?>
</nav><?php /**PATH /home/kashyap/advstack/projects/workshop4/resources/views/components/navbar.blade.php ENDPATH**/ ?>
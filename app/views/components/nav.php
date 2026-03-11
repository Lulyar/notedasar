<nav class="navbar">
    <div class="nav-left">
        <a class="navbar-brand" href="index.php?act=dashboard">Notes App</a>
        <a href="index.php?act=kategori" class="nav-link">Kategori</a>
        <a href="index.php?act=catatan" class="nav-link">Catatan</a>
    </div>
    <div class="nav-right">
        <?php if (isset($_SESSION['username'])): ?>
            <span class="nav-user">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
        <?php endif; ?>
        <a href="index.php?act=logout" class="btn btn-danger">Logout</a>
    </div>
</nav>


<aside>
    <h3>Menu Navigasi</h3>
    <ul>
        <li><a href="/lab10_php_oop/artikel/index">Daftar Artikel</a></li>

        <?php if (Auth::check()): ?>
            <li><a href="/lab10_php_oop/dashboard/index">Dashboard</a></li>
            <li><a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a></li>

            <?php if (($_SESSION["user"]["role"] ?? "") === "admin"): ?>
                <li><a href="/lab10_php_oop/admin/index">Halaman Admin</a></li>
            <?php endif; ?>

            <li><a href="/lab10_php_oop/auth/logout">Logout</a></li>
        <?php else: ?>
            <li><a href="/lab10_php_oop/auth/login">Login</a></li>
            <li><a href="/lab10_php_oop/auth/register">Registrasi</a></li>
        <?php endif; ?>
    </ul>
</aside>

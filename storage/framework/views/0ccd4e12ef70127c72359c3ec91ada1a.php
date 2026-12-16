<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - Pengembangan Perangkat Lunak dan Gim</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #ffffff;
            color: #000000;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Sisi Kiri */
        .sidebar {
            width: 220px;
            background-color: #788B68;
            padding: 22px 16px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-brand {
            margin-bottom: 24px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 4px;
        }

        .sidebar-sub {
            font-size: 12px;
            line-height: 1.4;
            color: #111111;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-menu li {
            margin-bottom: 10px;
        }

        .nav-menu a,
        .nav-menu button.logout-btn {
            display: block;
            width: 100%;
            text-align: left;
            text-decoration: none;
            color: #000000;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 10px;
            border-radius: 4px;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .nav-menu a:hover,
        .nav-menu button.logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.25);
        }

        .sidebar-footer {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.4px;
            color: #000000;
            padding-top: 16px;
            border-top: 1px solid rgba(0, 0, 0, 0.15);
        }

        /* Area Utama */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background-color: #97B082;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .topbar-nav {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .topbar-nav a {
            text-decoration: none;
            color: #000000;
        }

        .topbar-nav a:hover {
            text-decoration: underline;
        }

        .hamburger {
            display: none;
            background: none;
            border: 1px solid #000000;
            border-radius: 4px;
            padding: 5px 9px;
            font-size: 15px;
            cursor: pointer;
            color: #000000;
        }

        .content {
            padding: 28px 24px;
            flex: 1;
        }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 998;
        }

        @media (max-width: 768px) {
            .hamburger {
                display: inline-block;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: -240px;
                height: 100vh;
                z-index: 999;
                transition: left 0.25s ease;
            }

            .sidebar.open {
                left: 0;
            }

            .overlay.show {
                display: block;
            }

            .content {
                padding: 22px 16px;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="wrapper">
        <aside class="sidebar" id="sidebar">
            <div>
                <div class="sidebar-brand">
                    <div class="sidebar-title">PPLG</div>
                    <div class="sidebar-sub">Pengembangan Perangkat Lunak dan Gim</div>
                </div>

                <ul class="nav-menu">
                    <li><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                    <li><a href="<?php echo e(route('data-guru')); ?>">Data Guru</a></li>
                    <li><a href="<?php echo e(route('about')); ?>">About</a></li>

                    <?php if(auth()->guard()->check()): ?>
                        <li><a href="<?php echo e(route('guru.index')); ?>">Kelola Guru</a></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="logout-btn">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li><a href="<?php echo e(route('login')); ?>">Login Admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div class="sidebar-footer">
                SMKN 4 TASIKMALAYA
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div class="topbar-nav">
                    <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a href="<?php echo e(route('data-guru')); ?>">Data Guru</a>
                    <a href="<?php echo e(route('about')); ?>">About</a>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('guru.index')); ?>">Kelola Guru</a>
                    <?php endif; ?>
                </div>

                <button type="button" class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Buka Menu">
                    &#9776;
                </button>
            </header>

            <main class="content">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('show');
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\project-devani1-laravel13\resources\views/layouts/pplg.blade.php ENDPATH**/ ?>
<?php

$pageTitle = "SMS-Dashboard";

include_once(__DIR__ . "./auth/check-auth.php");
include_once(__DIR__ . "./top-header/main-header.php");

?>
<body class="min-h-screen bg-slate-100 text-slate-800">

    <!-- Top navigation -->
    <?php include_once("header/header.php"); ?>

    <div class="mx-auto flex max-w-[1600px]">
        <!-- Sidebar -->
       <?php include_once("sidebar/sidebar.php"); ?>

        <!-- Main content -->
        <main class="min-w-0 flex-1 px-4 py-7 sm:px-6 lg:px-8 lg:py-9">
            <!-- Mobile user strip -->
            <div class="mb-6 flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 lg:hidden">
                <div class="flex items-center gap-2 text-sm font-semibold">
                    <i class="fa-solid fa-user text-green-600"></i> <?php echo $_SESSION['admin_username']; ?>
                </div>
                <span class="text-xs font-semibold text-green-700">Admin</span>
            </div>

            <!-- Welcome banner -->
            <section class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-r from-green-700 via-green-600 to-emerald-500 px-6 py-8 text-white shadow-lg sm:px-8">
                <div class="relative z-10 max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-green-100">Dashboard overview</p>
                    <h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Welcome to your Store Dashboard</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-green-50 sm:text-base">Manage categories, products and stock entries from one simple workspace.</p>
                </div>
                <i class="fa-solid fa-chart-pie pointer-events-none absolute -right-4 -bottom-10 text-[180px] text-white/10"></i>
            </section>

            <!-- Summary cards -->
            <section class="mb-9 grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Master Data</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600"><i class="fa-solid fa-database text-lg"></i></span>
                    </div>
                    <p class="mt-4 text-xl font-bold text-slate-900">Categories & Products</p>
                    <p class="mt-1 text-xs text-slate-500">Organise your store catalogue</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Stock Entry</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i class="fa-solid fa-boxes-stacked text-lg"></i></span>
                    </div>
                    <p class="mt-4 text-xl font-bold text-slate-900">Store & Spend</p>
                    <p class="mt-1 text-xs text-slate-500">Track incoming and outgoing stock</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Reports</p>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600"><i class="fa-solid fa-chart-line text-lg"></i></span>
                    </div>
                    <p class="mt-4 text-xl font-bold text-slate-900">Stock Insights</p>
                    <p class="mt-1 text-xs text-slate-500">Review product stock movement</p>
                </div>
            </section>

            <!-- Quick access -->
            <section>
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-green-600">Quick access</p>
                        <h2 class="mt-1 text-2xl font-extrabold text-slate-900">What would you like to do?</h2>
                    </div>
                    <p class="text-sm text-slate-500">Choose a section to get started</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <a href='category/add-category.php' class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-700 transition group-hover:bg-green-600 group-hover:text-white"><i class="fa-solid fa-folder-plus text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Add Category</h3>
                        <p class="mt-1 text-sm text-slate-500">Create a new product category.</p>
                    </a>

                    <a href="category/category-list.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700 transition group-hover:bg-blue-600 group-hover:text-white"><i class="fa-solid fa-folder-open text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Category List</h3>
                        <p class="mt-1 text-sm text-slate-500">View and manage categories.</p>
                    </a>


                    <a href="product/add-product.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-50 text-violet-700 transition group-hover:bg-violet-600 group-hover:text-white"><i class="fa-solid fa-square-plus text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Add Product</h3>
                        <p class="mt-1 text-sm text-slate-500">Register a product in your catalogue.</p>
                    </a>

                    <a href="product/product-list.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700 transition group-hover:bg-indigo-600 group-hover:text-white"><i class="fa-solid fa-list-check text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Product List</h3>
                        <p class="mt-1 text-sm text-slate-500">Browse and update your products.</p>
                    </a>

                    <a href="store/store-product.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 transition group-hover:bg-emerald-600 group-hover:text-white"><i class="fa-solid fa-boxes-packing text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Store Product</h3>
                        <p class="mt-1 text-sm text-slate-500">Record newly received stock.</p>
                    </a>

                    <a href="spend/spend-product.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-700 transition group-hover:bg-orange-600 group-hover:text-white"><i class="fa-solid fa-dolly text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Spend Product</h3>
                        <p class="mt-1 text-sm text-slate-500">Record stock used or issued.</p>
                    </a>

                    <a href="report-page/report.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700 transition group-hover:bg-cyan-600 group-hover:text-white"><i class="fa-solid fa-chart-column text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Product Report</h3>
                        <p class="mt-1 text-sm text-slate-500">Check received, spent and available stock.</p>
                    </a>

                    <a href="/STORE_MS/admin/admin-list.php" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-pink-50 text-pink-700 transition group-hover:bg-pink-600 group-hover:text-white"><i class="fa-solid fa-users text-xl"></i></span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-300 transition group-hover:text-green-600"></i>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-slate-900">Admin List</h3>
                        <p class="mt-1 text-sm text-slate-500">View and manage system admins.</p>
                    </a>
                </div>
            </section>

            <footer class="mt-10 border-t border-slate-200 py-5 text-center text-xs text-slate-500">
                © 2026 Store Management System. All rights reserved.
            </footer>
        </main>
    </div>
</body>
</html>

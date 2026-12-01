<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="flex min-h-20 items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-green-600 text-white shadow-sm">
                    <i class="fa-brands fa-shopify text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-lg font-extrabold tracking-tight text-slate-900 sm:text-xl">Store Management</h1>
                    <p class="hidden text-xs font-medium tracking-wide text-slate-500 sm:block">INVENTORY CONTROL PANEL</p>
                </div>

            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <div class="hidden items-center gap-3 rounded-xl bg-slate-50 px-3 py-2 sm:flex">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100 text-green-700">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <div class="leading-tight">
                        <p class="text-xs text-slate-500">Welcome back</p>
                    <p class="text-sm font-bold text-slate-800">
                        <?php echo $_SESSION['admin_username']; ?>
                    </p>
                    </div>
                </div>
                <form action="/STORE_MS/auth/logout.php" method="POST">

          <button type="submit"
        class="rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-600">

        <i class="fa-solid fa-right-from-bracket mr-1"></i>
        Logout

    </button>

         </form>
            </div>
        </div>
    </header>
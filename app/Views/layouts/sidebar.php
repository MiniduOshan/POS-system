<div x-data="{ 
    openMenu: localStorage.getItem('openMenu') || '',
    toggleMenu(menu) {
        this.openMenu = this.openMenu === menu ? '' : menu;
        localStorage.setItem('openMenu', this.openMenu);
    }
}" class="hidden md:flex flex-col w-64 h-full sidebar-glass shrink-0 transition-all duration-300">
    
    <!-- Logo Section -->
    <div class="flex items-center justify-center h-20 px-6 border-b border-white/10" :class="darkMode ? 'border-white/10' : 'border-black/5'">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-600/30">
                <i data-lucide="layout-grid" class="text-white w-6 h-6"></i>
            </div>
            <span class="text-xl font-bold tracking-tight" :class="darkMode ? 'text-white' : 'text-slate-900'">POS<span class="text-blue-500">PRO</span></span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1">
        
        <!-- Dashboard -->
        <a href="/POS-system/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
            <i data-lucide="layout-dashboard" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
            <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Dashboard</span>
        </a>

        <!-- Product -->
        <div>
            <button @click="toggleMenu('product')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="package" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Product</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'product' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'product'" x-collapse class="pl-12 pr-4 py-2 space-y-1 overflow-hidden">
                <a href="/POS-system/category" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Category</a>
                <a href="/POS-system/products" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Product List</a>
                <a href="/POS-system/products/add" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Add Product</a>
                <a href="/POS-system/products/print-barcode" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Print Barcode</a>
                <a href="/POS-system/products/adjustments" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Adjustment List</a>
                <a href="/POS-system/products/adjustments/add" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Add Adjustment</a>
                <a href="/POS-system/products/stock-count" class="block py-2 text-sm text-slate-400 hover:text-white transition-colors">Stock Count</a>
            </div>
        </div>

        <!-- Purchase -->
        <div>
            <button @click="toggleMenu('purchase')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="shopping-cart" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Purchase</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'purchase' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'purchase'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Purchase List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Purchase</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Import Purchase By CSV</a>
            </div>
        </div>

        <!-- Sale -->
        <div>
            <button @click="toggleMenu('sale')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="banknote" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Sale</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'sale' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'sale'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Sale List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">POS</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Sale</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Import Sale By CSV</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Gift Card</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Coupon</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Courier</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Delivery</a>
            </div>
        </div>

        <!-- Expense -->
        <div>
            <button @click="toggleMenu('expense')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="wallet" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Expense</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'expense' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'expense'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Expense Category</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Expense List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Expense</a>
            </div>
        </div>

        <!-- Quotation -->
        <div>
            <button @click="toggleMenu('quotation')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="file-text" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Quotation</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'quotation' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'quotation'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Quotation List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Quotation</a>
            </div>
        </div>

        <!-- Transfer -->
        <div>
            <button @click="toggleMenu('transfer')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="repeat" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Transfer</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'transfer' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'transfer'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Transfer List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Transfer</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Import Transfer</a>
            </div>
        </div>

        <!-- Return -->
        <div>
            <button @click="toggleMenu('return')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="rotate-ccw" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Return</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'return' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'return'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Sale</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Purchase</a>
            </div>
        </div>

        <!-- Accounting -->
        <div>
            <button @click="toggleMenu('accounting')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="calculator" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Accounting</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'accounting' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'accounting'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Account List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Add Account</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Money Transfer</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Balance Sheet</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Account Statement</a>
            </div>
        </div>

        <!-- HRM -->
        <div>
            <button @click="toggleMenu('hrm')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="users" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">HRM</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'hrm' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'hrm'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Department</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Employee</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Attendance</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Payroll</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Holiday</a>
            </div>
        </div>

        <!-- People -->
        <div>
            <button @click="toggleMenu('people')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="user-check" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">People</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'people' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'people'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">User List</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Customer</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Biller</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Supplier</a>
            </div>
        </div>

        <!-- Reports -->
        <div>
            <button @click="toggleMenu('reports')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="pie-chart" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Reports</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'reports' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'reports'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Summary Report</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Best Seller</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Product Report</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Daily Sale</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Monthly Sale</a>
            </div>
        </div>

        <!-- Settings -->
        <div>
            <button @click="toggleMenu('settings')" class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/5 group">
                <div class="flex items-center gap-3">
                    <i data-lucide="settings" class="w-5 h-5 text-slate-400 group-hover:text-blue-400"></i>
                    <span class="font-medium group-hover:text-white" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Settings</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 transition-transform duration-200" :class="openMenu === 'settings' ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="openMenu === 'settings'" x-collapse class="pl-12 pr-4 py-2 space-y-1">
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Role Permission</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Warehouse</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Tables</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Unit</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Currency</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">Tax</a>
                <a href="#" class="block py-2 text-sm text-slate-400 hover:text-white">General Settings</a>
            </div>
        </div>

    </div>

    <!-- User Section Bottom -->
    <div class="p-4 border-t border-white/10" :class="darkMode ? 'border-white/10' : 'border-black/5'">
        <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 hover:bg-red-500/10 group">
            <i data-lucide="log-out" class="w-5 h-5 text-slate-400 group-hover:text-red-400"></i>
            <span class="font-medium group-hover:text-red-400" :class="darkMode ? 'text-slate-300' : 'text-slate-700'">Logout</span>
        </button>
    </div>
</div>

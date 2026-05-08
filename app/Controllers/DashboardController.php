<?php

namespace App\Controllers;

use Core\Controller;

class DashboardController extends Controller {
    public function index() {
        $title = 'Dashboard Overview';
        
        // Sample data for the view
        $stats = [
            'total_sales' => '12,450.00',
            'total_orders' => '154',
            'new_customers' => '28',
            'total_products' => '1,240'
        ];

        ob_start();
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="sidebar-glass p-6 rounded-2xl border border-white/5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-500/10 rounded-xl">
                        <i data-lucide="dollar-sign" class="text-blue-500 w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-emerald-500 bg-emerald-500/10 px-2 py-1 rounded-lg">+12.5%</span>
                </div>
                <h3 class="text-slate-400 text-sm font-medium">Total Sales</h3>
                <p class="text-2xl font-bold mt-1">$<?php echo $stats['total_sales']; ?></p>
            </div>

            <div class="sidebar-glass p-6 rounded-2xl border border-white/5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-purple-500/10 rounded-xl">
                        <i data-lucide="shopping-bag" class="text-purple-500 w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-emerald-500 bg-emerald-500/10 px-2 py-1 rounded-lg">+8.2%</span>
                </div>
                <h3 class="text-slate-400 text-sm font-medium">Total Orders</h3>
                <p class="text-2xl font-bold mt-1"><?php echo $stats['total_orders']; ?></p>
            </div>

            <div class="sidebar-glass p-6 rounded-2xl border border-white/5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-500/10 rounded-xl">
                        <i data-lucide="users" class="text-orange-500 w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-red-500 bg-red-500/10 px-2 py-1 rounded-lg">-2.4%</span>
                </div>
                <h3 class="text-slate-400 text-sm font-medium">New Customers</h3>
                <p class="text-2xl font-bold mt-1"><?php echo $stats['new_customers']; ?></p>
            </div>

            <div class="sidebar-glass p-6 rounded-2xl border border-white/5">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-pink-500/10 rounded-xl">
                        <i data-lucide="box" class="text-pink-500 w-6 h-6"></i>
                    </div>
                    <span class="text-xs font-medium text-slate-400 bg-slate-500/10 px-2 py-1 rounded-lg">Stable</span>
                </div>
                <h3 class="text-slate-400 text-sm font-medium">Total Products</h3>
                <p class="text-2xl font-bold mt-1"><?php echo $stats['total_products']; ?></p>
            </div>
        </div>

        <!-- Recent Sales Table -->
        <div class="mt-8 sidebar-glass rounded-2xl border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5 flex justify-between items-center">
                <h3 class="font-bold text-lg">Recent Sales</h3>
                <button class="text-blue-500 text-sm font-medium hover:underline">View All</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-400 text-sm border-b border-white/5">
                            <th class="px-6 py-4 font-medium">Reference</th>
                            <th class="px-6 py-4 font-medium">Customer</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium text-right">Grand Total</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-white/5">
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 font-medium">SL-2024-001</td>
                            <td class="px-6 py-4">John Doe</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-emerald-500/10 text-emerald-500 rounded-lg text-xs">Completed</span></td>
                            <td class="px-6 py-4 text-right font-bold">$120.00</td>
                        </tr>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4 font-medium">SL-2024-002</td>
                            <td class="px-6 py-4">Jane Smith</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-amber-500/10 text-amber-500 rounded-lg text-xs">Pending</span></td>
                            <td class="px-6 py-4 text-right font-bold">$85.50</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <?php
        $content = ob_get_clean();
        
        include 'app/Views/layouts/main.php';
    }
}

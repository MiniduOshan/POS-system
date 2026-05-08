<?php

namespace App\Controllers;

use Core\Controller;

class ProductController extends Controller {
    
    public function index() {
        $title = 'Product List';
        
        // Mock data for demonstration
        $products = [
            ['id' => 1, 'name' => 'Premium Wireless Headphones', 'code' => 'PH-001', 'category' => 'Electronics', 'cost' => 45.00, 'price' => 89.99, 'quantity' => 120, 'unit' => 'pc'],
            ['id' => 2, 'name' => 'Ergonomic Office Chair', 'code' => 'OC-442', 'category' => 'Furniture', 'cost' => 110.00, 'price' => 199.00, 'quantity' => 45, 'unit' => 'pc'],
            ['id' => 3, 'name' => 'Mechanical Keyboard RGB', 'code' => 'KB-889', 'category' => 'Accessories', 'cost' => 35.00, 'price' => 65.00, 'quantity' => 88, 'unit' => 'pc'],
        ];

        ob_start();
        ?>
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Products</h1>
            <a href="/POS-system/products/add" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl flex items-center gap-2 transition-all shadow-lg shadow-blue-600/20">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Product
            </a>
        </div>

        <div class="sidebar-glass rounded-2xl border border-white/5 overflow-hidden">
            <div class="p-6 border-b border-white/5 bg-white/5 flex flex-wrap gap-4 justify-between items-center">
                <div class="relative w-full md:w-64">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" placeholder="Search products..." class="w-full bg-slate-900 border border-white/10 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                </div>
                <div class="flex gap-2">
                    <button class="p-2 bg-slate-800 rounded-lg hover:bg-slate-700 transition-colors"><i data-lucide="filter" class="w-4 h-4"></i></button>
                    <button class="p-2 bg-slate-800 rounded-lg hover:bg-slate-700 transition-colors"><i data-lucide="download" class="w-4 h-4"></i></button>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-400 text-xs uppercase tracking-wider border-b border-white/5">
                            <th class="px-6 py-4 font-medium">Image</th>
                            <th class="px-6 py-4 font-medium">Product</th>
                            <th class="px-6 py-4 font-medium">Code</th>
                            <th class="px-6 py-4 font-medium">Category</th>
                            <th class="px-6 py-4 font-medium">Price</th>
                            <th class="px-6 py-4 font-medium">Quantity</th>
                            <th class="px-6 py-4 font-medium text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-white/5">
                        <?php foreach($products as $product): ?>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">
                                <div class="w-12 h-12 bg-slate-800 rounded-lg flex items-center justify-center border border-white/10">
                                    <i data-lucide="image" class="w-6 h-6 text-slate-500"></i>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium"><?php echo $product['name']; ?></td>
                            <td class="px-6 py-4 text-slate-400"><?php echo $product['code']; ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-blue-500/10 text-blue-400 rounded-lg text-xs font-medium"><?php echo $product['category']; ?></span>
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-400">$<?php echo number_format($product['price'], 2); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium"><?php echo $product['quantity']; ?></span>
                                    <span class="text-xs text-slate-500"><?php echo $product['unit']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button class="p-1.5 hover:text-blue-400 transition-colors"><i data-lucide="edit-3" class="w-4 h-4"></i></button>
                                    <button class="p-1.5 hover:text-red-400 transition-colors"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-6 border-t border-white/5 bg-white/5 flex justify-between items-center text-sm text-slate-400">
                <p>Showing 1 to 3 of 48 entries</p>
                <div class="flex gap-2">
                    <button class="px-3 py-1 bg-slate-800 rounded border border-white/10 hover:bg-slate-700 disabled:opacity-50">Previous</button>
                    <button class="px-3 py-1 bg-blue-600 text-white rounded border border-blue-500">1</button>
                    <button class="px-3 py-1 bg-slate-800 rounded border border-white/10 hover:bg-slate-700">2</button>
                    <button class="px-3 py-1 bg-slate-800 rounded border border-white/10 hover:bg-slate-700">Next</button>
                </div>
            </div>
        </div>
        <?php
        $content = ob_get_clean();
        
        include 'app/Views/layouts/main.php';
    }

    public function create() {
        $title = 'Add New Product';
        
        ob_start();
        ?>
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-4 mb-6">
                <a href="/POS-system/products" class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <h1 class="text-2xl font-bold">Add New Product</h1>
            </div>

            <div class="sidebar-glass p-8 rounded-2xl border border-white/5">
                <form class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Product Name *</label>
                        <input type="text" placeholder="Enter product name" class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Product Code *</label>
                        <input type="text" placeholder="Enter product code" class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Category *</label>
                        <select class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50 appearance-none">
                            <option>Select Category</option>
                            <option>Electronics</option>
                            <option>Furniture</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Product Cost *</label>
                        <input type="number" step="0.01" placeholder="0.00" class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Product Price *</label>
                        <input type="number" step="0.01" placeholder="0.00" class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-400">Alert Quantity</label>
                        <input type="number" value="10" class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    
                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-medium text-slate-400">Product Image</label>
                        <div class="border-2 border-dashed border-white/10 rounded-xl p-8 text-center hover:bg-white/5 transition-colors cursor-pointer">
                            <i data-lucide="upload-cloud" class="w-10 h-10 mx-auto text-slate-500 mb-2"></i>
                            <p class="text-sm text-slate-400">Click to upload or drag and drop</p>
                            <p class="text-xs text-slate-500 mt-1">SVG, PNG, JPG or GIF (max. 800x400px)</p>
                        </div>
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="text-sm font-medium text-slate-400">Details</label>
                        <textarea rows="4" placeholder="Enter product details..." class="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500/50"></textarea>
                    </div>

                    <div class="md:col-span-2 flex justify-end gap-3 mt-4">
                        <button type="button" class="px-6 py-3 bg-white/5 hover:bg-white/10 text-white rounded-xl transition-all">Cancel</button>
                        <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
        $content = ob_get_clean();
        
        include 'app/Views/layouts/main.php';
    }
}

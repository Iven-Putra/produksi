<?php

namespace App\Livewire\UI;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    public array $menuItems = [];

    public function mount()
    {
        $this->generateMenu();
    }

    public function generateMenu()
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        $role = $user->role;
        $items = [];

        // 1. Dashboard (Available for: super_admin, owner, manager_produksi)
        if (in_array($role, ['super_admin', 'owner', 'manager_produksi'])) {
            $items[] = [
                'name' => 'Dashboard',
                'icon' => 'layout-dashboard',
                'route' => 'dashboard',
            ];
        }

        // 2. Master Data (Available for: super_admin, manager_produksi)
        if (in_array($role, ['super_admin', 'manager_produksi'])) {
            $items[] = [
                'name' => 'Data Produk & Resep',
                'icon' => 'book-open',
                'route' => 'master.products',
            ];
            $items[] = [
                'name' => 'Bahan Baku & Supplier',
                'icon' => 'layers',
                'route' => 'master.materials',
            ];
        }

        // 3. Gudang / Stok (Available for: super_admin, owner, gudang)
        if (in_array($role, ['super_admin', 'owner', 'gudang'])) {
            $items[] = [
                'name' => 'Manajemen Gudang',
                'icon' => 'boxes',
                'route' => 'gudang.ledger',
            ];
            $items[] = [
                'name' => 'Pembelian Bahan',
                'icon' => 'shopping-bag',
                'route' => 'gudang.purchase',
            ];
            $items[] = [
                'name' => 'Stock Opname',
                'icon' => 'clipboard-check',
                'route' => 'gudang.opname',
            ];
        }

        // 4. Produksi (Available for: super_admin, owner, manager_produksi, staff_produksi)
        if (in_array($role, ['super_admin', 'owner', 'manager_produksi', 'staff_produksi'])) {
            $items[] = [
                'name' => 'Rencana Produksi',
                'icon' => 'calendar',
                'route' => 'production.planner',
            ];
            $items[] = [
                'name' => 'Wizard Produksi (WO)',
                'icon' => 'play',
                'route' => 'production.wizard',
            ];
        }

        // 5. Quality Control (Available for: super_admin, owner, quality_control)
        if (in_array($role, ['super_admin', 'owner', 'quality_control'])) {
            $items[] = [
                'name' => 'Quality Control (QC)',
                'icon' => 'shield-check',
                'route' => 'quality-control',
            ];
        }

        // 6. Produk Jadi Inventory (Available for: super_admin, owner, manager_produksi, kasir)
        if (in_array($role, ['super_admin', 'owner', 'manager_produksi', 'kasir'])) {
            $items[] = [
                'name' => 'Stok Produk Jadi',
                'icon' => 'package-check',
                'route' => 'inventory.products',
            ];
        }

        // 7. Penjualan & Pelanggan (Available for: super_admin, owner, kasir)
        if (in_array($role, ['super_admin', 'owner', 'kasir'])) {
            $items[] = [
                'name' => 'Penjualan Internal',
                'icon' => 'shopping-cart',
                'route' => 'sales',
            ];
            $items[] = [
                'name' => 'Data Pelanggan',
                'icon' => 'users',
                'route' => 'sales.customers',
            ];
        }

        // 8. Laporan & HPP (Available for: super_admin, owner, manager_produksi)
        if (in_array($role, ['super_admin', 'owner', 'manager_produksi'])) {
            $items[] = [
                'name' => 'Laporan & Biaya HPP',
                'icon' => 'file-spreadsheet',
                'route' => 'reports',
            ];
        }

        // 9. Audit Trail (Available for: super_admin, owner)
        if (in_array($role, ['super_admin', 'owner'])) {
            $items[] = [
                'name' => 'Audit Trails log',
                'icon' => 'activity',
                'route' => 'audit-trails',
            ];
        }

        $this->menuItems = $items;
    }

    public function render()
    {
        return view('livewire.ui.sidebar');
    }
}

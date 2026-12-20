<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JasaOrder;
use App\Services\LayananPricing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JasaPortofolioController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = JasaOrder::latest();
        if ($status === 'arsip') {
            $query->archived();
        } else {
            $query->notArchived();
            if ($status !== null && array_key_exists($status, JasaOrder::STATUSES)) {
                $query->where('status', $status);
            } else {
                $status = null;
            }
        }

        $counts = JasaOrder::notArchived()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.jasa.index', [
            'orders' => $query->paginate(20)->withQueryString(),
            'statuses' => JasaOrder::STATUSES,
            'activeStatus' => $status,
            'counts' => $counts,
            'archivedCount' => JasaOrder::archived()->count(),
            'totalCount' => JasaOrder::notArchived()->count(),
            'activeValue' => (int) JasaOrder::notArchived()
                ->whereIn('status', JasaOrder::ACTIVE_STATUSES)->sum('total_price'),
            'doneValue' => (int) JasaOrder::notArchived()
                ->where('status', 'selesai')->sum('total_price'),
            'packages' => LayananPricing::packages(),
            'addons' => LayananPricing::addons(),
        ]);
    }

    /** Ubah status + catatan admin satu pesanan. */
    public function update(Request $request, JasaOrder $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(JasaOrder::STATUSES))],
            'admin_note' => 'nullable|string|max:2000',
        ]);

        $order->update($data);

        return back()->with('success', 'Pesanan '.$order->name.' diperbarui: '.$order->statusLabel().'.');
    }

    /** Arsipkan / pulihkan pesanan. */
    public function archive(JasaOrder $order)
    {
        $order->update(['archived_at' => $order->archived_at ? null : now()]);

        return back()->with('success', $order->archived_at
            ? 'Pesanan '.$order->name.' diarsipkan.'
            : 'Pesanan '.$order->name.' dipulihkan dari arsip.');
    }

    public function destroy(JasaOrder $order)
    {
        $name = $order->name;
        $order->delete();

        return back()->with('success', 'Pesanan '.$name.' dihapus.');
    }

    /** Simpan harga paket & tambahan; langsung tampil di halaman jasa. */
    public function updatePrices(Request $request)
    {
        $packages = LayananPricing::packages();
        $addons = LayananPricing::addons();

        $rules = [];
        foreach ($packages as $package) {
            $rules['package_prices.'.$package['slug']] = 'required|integer|min:0|max:100000000';
        }
        foreach ($addons as $addon) {
            $rules['addon_prices.'.$addon['slug']] = 'required|integer|min:0|max:100000000';
        }
        $data = $request->validate($rules);

        foreach ($packages as $package) {
            LayananPricing::setPackagePrice($package['slug'], (int) $data['package_prices'][$package['slug']]);
        }
        foreach ($addons as $addon) {
            LayananPricing::setAddonPrice($addon['slug'], (int) $data['addon_prices'][$addon['slug']]);
        }

        return back()->with('success', 'Harga paket dan tambahan tersimpan dan langsung tampil di halaman jasa.');
    }
}

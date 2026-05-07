<?php

namespace App\Observers;

use App\Models\Minmax;
use App\Models\Sparepart;

class SparepartObserver
{
    /**
     * Handle the Sparepart "created" event.
     *
     * @param  \App\Models\Sparepart  $sparepart
     * @return void
     */
    public function created(Sparepart $sparepart)
    {
        //
    }

    /**
     * Handle the Sparepart "updated" event.
     *
     * @param  \App\Models\Sparepart  $sparepart
     * @return void
     */
    public function updated(Sparepart $spareparts)
    {
        if ($spareparts->isDirty('stok')) {
            // Ambil data Min-Max
            $minmax = Minmax::where('id_sparepart', $spareparts->id_sparepart)->first();

            if ($minmax) {
                $stok = $spareparts->stok;
                $stok_min = $minmax->stok_min;
                $stok_max = $minmax->stok_max;

                // Update status berdasarkan stok
                if ($stok < $stok_min) {
                    $status = 'restock';
                } elseif ($stok > $stok_max) {
                    $status = 'overstock';
                } else {
                    $status = 'Aman';
                }

                // Update status secara real-time
                $minmax->update([
                    'stok' => $stok,
                    'status' => $status,
                ]);

                // Kirim event real-time ke front-end
                broadcast(new \App\Events\StockUpdated($minmax));
            }
        }
    }




    /**
     * Handle the Sparepart "deleted" event.
     *
     * @param  \App\Models\Sparepart  $sparepart
     * @return void
     */
    public function deleted(Sparepart $sparepart)
    {
        //
    }

    /**
     * Handle the Sparepart "restored" event.
     *
     * @param  \App\Models\Sparepart  $sparepart
     * @return void
     */
    public function restored(Sparepart $sparepart)
    {
        //
    }

    /**
     * Handle the Sparepart "force deleted" event.
     *
     * @param  \App\Models\Sparepart  $sparepart
     * @return void
     */
    public function forceDeleted(Sparepart $sparepart)
    {
        //
    }
}

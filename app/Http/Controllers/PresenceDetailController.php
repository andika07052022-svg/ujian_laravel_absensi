<?php

namespace App\Http\Controllers;

use App\Models\PresenceDetail;

class PresenceDetailController extends Controller
{
    public function destroy($id)
    {
        $presenceDetail = PresenceDetail::findOrFail($id);
        $presenceDetail->delete();

        return redirect()->back();
    }
}

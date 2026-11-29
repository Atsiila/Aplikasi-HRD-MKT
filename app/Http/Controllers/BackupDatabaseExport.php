<?php

namespace App\Http\Controllers;

class BackupDatabaseExport extends Controller
{
    public function export()
    {
        return redirect()->route('home')->with('error', 'Fitur backup database belum tersedia.');
    }
}

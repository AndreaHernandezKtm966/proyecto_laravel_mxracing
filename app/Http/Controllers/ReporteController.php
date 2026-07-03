<?php

namespace App\Http\Controllers;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Exports\UsuariosExport;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    public function usuariosPDF()
    {
        $usuarios = User::all();

        $pdf = Pdf::loadView('reportes.usuarios_pdf', compact('usuarios'));

        return $pdf->download('usuarios.pdf');
    }

    public function usuariosExcel()
    {
        return Excel::download(new UsuariosExport, 'Usuarios_MXRacing.xlsx');
    }
}
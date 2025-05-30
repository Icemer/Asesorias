<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    public function index()
    {
        return response()->json([
            'leidas' => Auth::user()->readNotifications,
            'no_leidas' => Auth::user()->unreadNotifications,
        ]);
    }

    public function marcarLeidas()
{
    Auth::user()->unreadNotifications->markAsRead();

    return response()->json(['mensaje' => 'Notificaciones marcadas como leídas.']);
}

}




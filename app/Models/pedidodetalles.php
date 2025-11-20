<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class pedidodetalles extends Model
{
    protected $fillable = ['pedido','producto', 'nombre', 'cantidad','subtotal',];
    // Un PedidoDetalle Pertenece a un Pedido
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    // Un Producto pertenece a un PedidoDetalle
    public function producto()
    {
        return $this->belongsTo(Producto::class);     
    } 
}

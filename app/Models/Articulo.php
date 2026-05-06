<?php

// app/Models/Articulo.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Articulo extends Model
{
    use HasFactory;

    protected $table = 'articulos';

    protected $fillable = ['categoria_id', 'nombre', 'descripcion', 'precio', 'stock'];

    // Relación: un artículo pertenece a una categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}

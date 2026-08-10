<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Post extends Model
{
    use HasFactory;
    //Como la clase es post la clase supone que la tabla es el plural de la clase, es decir posts. 
    //Si la tabla se llamara de otro modo, habría que descomentar la siguiente línea
    //protected $table = 'nombre_tabla';
    protected $fillable = ['title','body'];
}

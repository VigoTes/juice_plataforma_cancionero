@extends('Layout.Plantilla')
@section('contenido')


<div class="pt-3">

  <div class="card m-0 m-sm-5">
    <div class="card-body p-3">
      <div class="row">
        <div class="col-12 col-sm-6 d-flex flex-column justify-content-center">

          <div class="titulo_error">
            ERROR
          </div>
      
          <div class="texto_error">
            {{$msj}}
          </div>
        </div>
        <div class="col-12 col-sm-6">

          <img src="img/error.svg" class="imagen_error"> 
  
        </div>
      </div>
  
    
    </div>
    
  </div>
  
</div>

@endsection

@section('estilos')

<style>
  .titulo_error{
    text-align: center;
    
    font-size: 50pt;
    color: #a10000;
    font-weight: bold;
  }

  .imagen_error{

  }

  .texto_error{
    padding: 20px;
    text-align: center;
  }
</style>
@endsection
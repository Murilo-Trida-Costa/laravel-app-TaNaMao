{{-- Comando que chama a tela layout --}}
@extends('layout')

{{-- Comando que indica em qual yield as tags vão ocupar os espaços --}}
@section('container')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
      <div class="col-md-7 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-header bg-primary">
                <h3 class="mt-2 fw-bold text-white ">Meus Materiais</h3>    
            </div>
            <div class="card-body p-4">

            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Link</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materials as $material )
                    <tr>
                        <td>{{$material->id}}</td>
                        <td>{{$material->name}}</td>
                        <th ><a href="{{$material->file_url}}">Baixar</a></th>
                        <th>
                            {{-- Quando de clica no link, ele irá redirecionar para o edit com o ID--}}
                            {{-- Cada Card tera seu proprio ID, pois na criação cada um terá um ID diferente --}}
                            <a href="/materials/edit/{{$material->id}}" class="btn btn-secondary">Editar</a>
                            
                            <!-- Button trigger modal -->
                            {{-- Utilizando o DATA- para caputuar o id do elemento --}}
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-id="{{$material->id}}" data-bs-target="#exampleModal">
                                Excluir
                            </button>
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            </div> <!--Fim do card-body-->
        </div> <!--Fim do card-->

      </div> 
    </div> <!--Fim do Row-->
</div> <!--Fim do container-->

<!-- Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          ...
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">
              {{-- Adicione o method="POST" na tag form --}}
              <form action="" method="POST">
                {{-- Proteção contra ataque de XSS --}}
                @csrf()
                {{-- Permite utilizar o método HTTP delete --}}
                @method('delete')

                {{-- Botão que irá realizar a exclusão --}}
                <button class="btn btn-danger" type="submit">Excluir</button>
            </form>
          </button>
        </div>
      </div>
    </div>
</div>

<script>
//Obter os elementos do HTML que serãm utlizados
const confirmationModal = document.getElementById('confirmationModal');
</script>
@endsection
{{-- Comando que chama a tela layout --}}
@extends('layout')

{{-- Comando que indica em qual yield as tags vão ocupar os espaços --}}
@section('container')
<div class="container">
    <div class="row justify-content-center min-vh-100 align-items-center">
      <div class="col-md-7 col-lg-6">

        <div class="card shadow-sm">
          <div class="card-body p-4">

            <div class="card-header bg-primary">
                <h3 class="mt-2 fw-bold text-white ">Cadastrar Material</h3>    
            </div>

            {{-- Exibe a div de erros caso existam --}}
            @if($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{$error}}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            
            <form action="" method="post" enctype="multipart/form-data">
              @csrf()

              {{-- Ele verifica se a veriavel do material foi passada | casa ela exista ele irá trocar a requisição de POST para PUT--}}
              {{-- No HTML ele somente aceita GET ou POST--}}
              @isset($material)
                @method("put")
              @endisset
                
              {{-- Campo: Nome do Material --}}
              <div class="mb-3">
                <label for="name" class="form-label">Nome do Material</label>
                {{-- Para exibir o valor ele utliza o operador de colacencia nula | Quando o valor é passodo ele exibe o valor, quando o valor não existe
                ele exibe o campo vazio--}}
                <input type="text" class="form-control" id="name" name="name" placeholder="Ex: Apostila de Cálculo I" value="{{$material->name ?? null}}" required>
              </div>

              {{-- Campo: Descrição --}}
              <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control" id="descricao" name="description" rows="3" placeholder="Breve resumo sobre o conteúdo..." required>{{$material->description ?? null}}</textarea>
              </div>

              {{-- Campo: Arquivo --}}
              <div class="mb-4">
                <label for="arquivo" class="form-label">Arquivo (PDF, ZIP, DOCX)</label>
                <input class="form-control" type="text" id="file_url" name="file_url" value="{{$material->file_url ?? null}}">
                <div class="form-text">Tamanho máximo permitido: 10MB.</div>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-cloud-upload"></i> Compartilhar Material
                </button>
                {{-- <a href="/materiais" class="btn btn-outline-secondary">
                  Cancelar
                </a> --}}
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
@endsection
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//Importando o Model| Utilizar a classe Material
use App\Models\Material;

class MaterialController extends Controller
{
    public function create(){
        return view ('/materials/form');
    }

    public function store(Request $request){

        //Valida os campos
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255'
        ]);

        //Instancia o objeto do material
        $Material = new Material();

        //Adiciona os valores aos atributos
        $Material->description = $request->description;
        $Material->name = $request->name;
        $Material->user_id = 1;
        $Material->file_url = "https://ia800500.us.archive.org/16/items/codigo-limpo-robert-martin/codigo-limpo-completo-pt_text.pdf";

        //Chama a ação de salvar
        $Material->save();

        //Redirecionapara a página anterior
        return redirect()->back();
    }//fim do store 

    public function index(){

        $materials = Material::all();

        return view('/materials/table', ['materials' => $materials]);
    }

    public function edit(Request $request){
        //Recebenco os valoes do ID
        $id = $request->id;

        //Realizando a busca do material 
        //Esse comando ou ele busca ou ele retorna um erro
        $material = Material::findOrFail($id);

        //Enviando os dados para o form em um array assosiativo
        return view('/materials/form', ["material" => $material]);
    }

    public function update(Request $request){
        //Verifica se o elemento existe no banco de dados | Verificação para alteração entres da alteração ou exlusão
        $material = Material::findOrFail($request->id);

        $Material->description = $request->description;
        $Material->name = $request->name;
        $Material->file_url = "https://ia800500.us.archive.org/16/items/codigo-limpo-robert-martin/codigo-limpo-completo-pt_text.pdf";

        //Chama a ação de salvar
        $Material->save();
    }

    public function destroy($id){
        //Verifica se o elemento existe entes de exluir
        $material = Material::findOrFail($id);

        //Deleta o material
        $material->delete();

        //Redireciona para material
        return redirect('/materials/table');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreMaterialRequest;
use App\Models\Material;

class cadastroMaterialController extends Controller
{
    //
    public function formCadastroMaterial (){
        return view('admin.cadastroMaterial');
    }

    public function index()
    {
        $materiais = Material::latest()->paginate(10);

        return view('admin.materiais.index', compact('materiais'));
    }

    public function create()
    {
        return view('admin.materiais.create', [
            'series' => Material::SERIES,
            'tipos'  => Material::TIPOS,
        ]);
    }

    public function store(StoreMaterialRequest $request)
    {
        $dados = $request->validated();

        // PDF vendido: disco privado (storage/app/private/materiais), sem URL pública
        $dados['arquivo'] = $request->file('arquivo')->store('materiais', 'local');

        // Prévia: disco público, porque aparece no catálogo
        if ($request->hasFile('arquivo_previa')) {
            $dados['arquivo_previa'] = $request->file('arquivo_previa')
                ->store('materiais/previas', 'public');
        }

        $dados['ativo'] = $request->boolean('ativo');

        Material::create($dados);

        return redirect()
            ->route('admin.materiais.index')
            ->with('sucesso', 'Material cadastrado com sucesso!');
    }
}

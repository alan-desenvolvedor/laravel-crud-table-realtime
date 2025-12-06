<?php

namespace App\Http\Controllers\Clientes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorias;
use Illuminate\Support\Facades\DB;
use \Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;

use App\Models\ClientesImagens;
use App\Models\Clientes;
use Illuminate\Support\Facades\Log;




class ClienteController extends Controller
{
    public function index()
    {
        $categorias = Categorias::get();
        // $clientes = Clientes::with(['categorias', 'imagemPrincipal'])->get();

        return view('clientes.vw-clientes', [
            'categorias' => $categorias
        ]);
    }

    public function datatable()
    {
        $db_clientes = DB::table('clientes')
            ->leftJoin('categorias', 'categorias.id', '=', 'clientes.categoria_id')
            ->leftJoin('clientes_imagens', 'clientes_imagens.id', '=', 'clientes.imagem_principal_id')
            ->select(
                'clientes.*',
                DB::raw("DATE_FORMAT(clientes.data_nascimento, '%d/%m/%Y') as data_nascimento"),
                'categorias.nome as categoria_nome',
                'clientes_imagens.caminho as cliente_imagem'
            )
            ->get();

        return Datatables::of($db_clientes)
            ->addColumn('categoria_nome', function ($db_clientes) {

                return '<span class="badge text-white p-2 badge_red">' . $db_clientes->categoria_nome . '</span>';

            })
            ->addColumn('cliente_imagem', function ($db_clientes) {

                return '<div class="d-flex justify-content-center">
                <img src="' . Storage::url($db_clientes->cliente_imagem) . '" alt="Imagem Banner" class="img-fluid" style="height:40px;max-height:40px">
            </div>';

            })
            ->addColumn('action', function ($db_clientes) {
                $btn_edit_sede = '<button class="bttn-material-flat bttn-xs bttn-success btn-editar-clientes" data-target="' . $db_clientes->id . '"> EDITAR</button>';
                $btn_remover_adm = '<button class="bttn-material-flat bttn-xs bttn-danger btn-excluir-clientes" data-target="' . $db_clientes->id . '"> EXCLUIR</button>';
                return $btn_edit_sede . " " . $btn_remover_adm;
            })
            ->rawColumns(['action', 'cliente_imagem', 'categoria_nome'])
            ->toJson();
    }

    public function adicionar(Request $request)
    {

        $request->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:clientes,email',
            'telefone' => [
                'required',
                'regex:/^\(?\d{2}\)?\s?\d{4,5}-\d{4}$/'
            ],
            'categoria_id' => 'required',
            'cpf' => [
                'required',
                'unique:clientes,cpf',
                'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$|^\d{11}$/'
            ],
            'data_nascimento' => 'required|date',
            'cep' => [
                'required',
                'regex:/^\d{5}-?\d{3}$/'
            ],
            'endereco' => 'required',
            'cidade' => 'required',
            'estado' => [
                'required',
                'regex:/^[A-Z]{2}$/'
            ],
            'imagem_principal' => 'required|image|mimes:jpg,jpeg,png,webp',
        ]);

        DB::beginTransaction();

        try {

            $cliente = Clientes::create(
                [
                    'nome' => $request->nome,
                    'email' => $request->email,
                    'telefone' => $request->telefone,
                    'categoria_id' => $request->categoria_id,
                    'cpf' => $request->cpf,
                    'data_nascimento' => $request->data_nascimento,
                    'cep' => $request->cep,
                    'endereco' => $request->endereco,
                    'cidade' => $request->cidade,
                    'estado' => $request->estado,
                ]
            );

            if ($request->hasFile('imagem_principal')) {

                $filePrincipal = $request->file('imagem_principal');
                $diretorio = 'clientes/' . $cliente->id . '/imagens';

                $path = $filePrincipal->storeAs(
                    $diretorio,
                    $filePrincipal->hashName(),
                    'public'
                );

                $imagemPrincipal = ClientesImagens::create([
                    'cliente_id' => $cliente->id,
                    'caminho' => $path,
                    'principal' => 1
                ]);

                $cliente->imagem_principal_id = $imagemPrincipal->id;
                $cliente->save();
            }

            DB::commit();

            event(new \App\Events\EventTable([
                'total' => Clientes::count()
            ]));

            return response()->json(
                [
                    'success' => true,
                    'message' => 'Cliente adicionado com sucesso!'
                ]
            );

        } catch (\Throwable $th) {

            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar cliente',
                'error' => $th->getMessage()
            ], 500);

        }

    }

    public function atualizar(Request $request)
    {
        $cliente = Clientes::findOrFail($request->id);

        $request->validate([
            'nome' => 'required',
            'email' => 'required|email',
            'telefone' => [
                'required',
                'regex:/^\(?\d{2}\)?\s?\d{4,5}-\d{4}$/'
            ],
            'categoria_id' => 'required',
            'cpf' => [
                'required',
                'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$|^\d{11}$/'
            ],
            'data_nascimento' => 'required|date',
            'cep' => [
                'required',
                'regex:/^\d{5}-?\d{3}$/'
            ],
            'endereco' => 'required',
            'cidade' => 'required',
            'estado' => [
                'required',
                'regex:/^[A-Z]{2}$/'
            ],
            'imagem_principal' => 'image|mimes:jpg,jpeg,png,webp',
        ]);

        DB::beginTransaction();

        try {

            $cliente->update([
                'nome' => $request->nome,
                'email' => $request->email,
                'telefone' => $request->telefone,
                'categoria_id' => $request->categoria_id,
                'cpf' => $request->cpf,
                'data_nascimento' => $request->data_nascimento,
                'cep' => $request->cep,
                'endereco' => $request->endereco,
                'cidade' => $request->cidade,
                'estado' => $request->estado,
            ]);

            if ($request->hasFile('imagem_principal')) {

                $filePrincipal = $request->file('imagem_principal');
                $diretorio = 'clientes/' . $cliente->id . '/imagens';

                $path = $filePrincipal->storeAs(
                    $diretorio,
                    $filePrincipal->hashName(),
                    'public'
                );

                if ($cliente->imagem_principal_id) {
                    ClientesImagens::where('id', $cliente->imagem_principal_id)
                        ->update(['principal' => 0]);
                }

                $novaImagem = ClientesImagens::create([
                    'cliente_id' => $cliente->id,
                    'caminho' => $path,
                    'principal' => 1
                ]);

                $cliente->imagem_principal_id = $novaImagem->id;
                $cliente->save();
            }

            DB::commit();

            event(new \App\Events\EventTable([
                'total' => Clientes::count()
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Cliente atualizado com sucesso!',
            ]);

        } catch (\Throwable $th) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar cliente',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function excluir(Request $request)
    {
        $cliente = Clientes::find($request->id);

        if (!$cliente) {
            return response()->json([
                'response' => false,
                'message' => 'Cliente não encontrado.',
            ], 404);
        }

        DB::beginTransaction();

        try {

            $imagens = ClientesImagens::where('cliente_id', $cliente->id)->get();

            foreach ($imagens as $img) {
                if ($img->caminho && Storage::disk('public')->exists($img->caminho)) {
                    Storage::disk('public')->delete($img->caminho);
                }
            }

            Storage::disk('public')->deleteDirectory('clientes/' . $cliente->id);

            ClientesImagens::where('cliente_id', $cliente->id)->delete();

            $cliente->delete();

            DB::commit();

            event(new \App\Events\EventTable([
                'total' => Clientes::count()
            ]));

            return response()->json([
                'response' => true,
                'message' => 'Cliente excluído com sucesso!',
            ]);

        } catch (\Throwable $th) {

            DB::rollback();

            return response()->json([
                'response' => false,
                'message' => 'Erro ao excluir cliente',
                'error' => $th->getMessage()
            ], 500);
        }
    }

}

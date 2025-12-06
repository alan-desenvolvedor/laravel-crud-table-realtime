<div class="modal fade" id="ModalADDClientes" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Adicionar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form class="form_add_clientes" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Telefone</label>
                            <input type="text" name="telefone" class="form-control mask_telefone" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Categoria</label>
                            <select class="form-select" name="categoria_id" required>
                                <option value=""></option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">CPF</label>
                            <input type="text" name="cpf"  class="form-control mask_cpf" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data de Nascimento</label>
                            <input type="date" name="data_nascimento" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">CEP</label>
                            <input type="text" name="cep" class="form-control mask_cep" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Endereço</label>
                            <input type="text" name="endereco" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cidade</label>
                            <input type="text" name="cidade" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>
                            <input type="text" name="estado" maxlength="2" class="form-control" required>
                        </div>


                        <div class="col-md-6 mb-3">
                            <label class="form-label">Imagem Principal</label>
                            <input type="file" name="imagem_principal" class="form-control" required>
                        </div>

                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="bttn-material-flat bttn-sm bttn-danger btn-w-100" data-bs-dismiss="modal">
                    Fechar
                </button>

                <button type="button" class="bttn-material-flat bttn-sm bttn-success btn-w-100 btn_add_clientes">
                    SALVAR
                </button>
            </div>

        </div>
    </div>
</div>
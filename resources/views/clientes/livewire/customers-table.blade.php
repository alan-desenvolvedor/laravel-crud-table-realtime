<div class="card-body">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-2">
                <button class="bttn-material-flat bttn-sm bttn-success btn-w-100 mb-2 mt-2" data-bs-toggle="modal"
                    data-bs-target="#ModalADDClientes">ADICIONAR</button>
            </div>
            <div class="container-card mt-2">
                <div class="card text-center shadow-sm" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">Total de Clientes</h5>

                        <h1 class="display-4 fw-bold" id="atualizar">
                            {{ $total }}
                        </h1>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <table id="tabelaClientes" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>

                    </th>
                    <th>Código</th>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Categoria</th>
                    <th>CPF</th>
                    <th>Data Nascimento</th>
                    <th>Endereço</th>
                    <th>Cidade</th>
                    <th>Estado</th>
                    <th>CEP</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
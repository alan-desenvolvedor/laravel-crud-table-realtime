// TABELA CLIENTES

function message_erro_validate(xhr) {
    if (xhr.status === 422) {
        const errors = xhr.responseJSON.errors;
        let html = `
            <table class="table table-bordered table-sm">
                <thead class="bg-danger text-white">
                    <tr>
                        <th>Aviso</th>
                    </tr>
                </thead>
                <tbody>
        `;

        Object.values(errors).forEach((msgArray) => {
            html += `
                <tr>
                    <td>${msgArray[0]}</td>
                </tr>
            `;
        });

        html += `
                </tbody>
            </table>
        `;

        Swal.fire({
            icon: "warning",
            title: "Aviso de validação",
            html: html,
            width: 600,
        });
    } else {
        Swal.fire({
            icon: "error",
            title: "Erro inesperado",
        });
    }
}


$(document).ready(function () {
    $("#tabelaClientes").DataTable({
        sDom: "frtip",
        processing: false,
        serverSide: true,
        responsive: true,
        sScrollX: "100%",
        language: {
            sEmptyTable: "Nenhum registro encontrado",
            sInfo: "",
            sInfoEmpty: "De 0 até 0 de 0 registros",
            sInfoFiltered: "Encontrado _TOTAL_ no total",
            sLengthMenu: "Mostrar _MENU_ resultados",
            sLoadingRecords: "Carregando...",
            sProcessing: "Processando...",
            sZeroRecords: "Nenhum registro encontrado",
            sSearch: "",
            oPaginate: {
                sNext: "Próximo",
                sPrevious: "Anterior",
                sFirst: "Primeiro",
                sLast: "Último",
            },
            select: {
                rows: {
                    _: "%d linhas selecionadas",
                    0: "",
                    1: "1 linha selecionada",
                },
            },
        },

        ajax: {
            url: "/admin/clientes/datatable",
            type: "GET",
        },

        columns: [
            { data: null, render: DataTable.render.select(), orderable: false },
            { data: "id", className: "text-center" },
            {
                data: "cliente_imagem",
                className: "text-center",
                orderable: false,
            },
            { data: "nome", className: "text-center" },
            { data: "email", className: "text-center" },
            { data: "telefone", className: "text-center" },
            { data: "categoria_nome", className: "text-center" },
            { data: "cpf", className: "text-center" },
            { data: "data_nascimento", className: "text-center" },
            { data: "endereco", className: "text-center" },
            { data: "cidade", className: "text-center" },
            { data: "estado", className: "text-center" },
            { data: "cep", className: "text-center" },
            { data: "action", className: "text-center" },
        ],

        select: {
            style: "multi",
            selector: "td:first-child",
            headerCheckbox: "select-page",
        },

        order: [[1, "desc"]],
    });
});

// FUNÇÃO ADICIONAR CLIENTE
$(".btn_add_clientes").click(function () {
    var formData = new FormData($(".form_add_clientes")[0]);

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });

    $.ajax({
        headers: {
            "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
        },
        method: "POST",
        url: "/admin/clientes/adicionar",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function () {},
        success: function (data) {
            if (data.success == true) {
                Toast.fire({
                    icon: "success",
                    title: data.message,
                });

                $("#ModalADDClientes").modal("hide");
                $(".form_add_clientes").trigger("reset");
            } else {
                Toast.fire({
                    icon: "error",
                    title: data.message,
                });
            }
        },
        error: function (xhr) {
            message_erro_validate(xhr);
        },
        complete: function () {},
    });
});

// FUNÇÃO EDITAR CLIENTE

$("#tabelaClientes tbody").on("click", ".btn-editar-clientes", function () {
    var row = $(this).closest("tr");
    var tabelaClientes = $("#tabelaClientes").DataTable().row(row).data();
    let categoriaNome = $(tabelaClientes.categoria_nome).text().trim();

    $("#ModalEditClientes").on("show.bs.modal", function () {
        $("#id_cliente").val(tabelaClientes.id);
        $("#nome").val(tabelaClientes.nome);
        $("#email").val(tabelaClientes.email);
        $("#telefone").val(tabelaClientes.telefone);

        $("#categoria_id option")
            .filter(function () {
                return $(this).text().trim() === categoriaNome;
            })
            .prop("selected", true);

        $("#cpf").val(tabelaClientes.cpf);
        $("#data_nascimento").val(
            tabelaClientes.data_nascimento.split("/").reverse().join("-")
        );
        $("#cep").val(tabelaClientes.cep);
        $("#endereco").val(tabelaClientes.endereco);
        $("#cidade").val(tabelaClientes.cidade);
        $("#estado").val(tabelaClientes.estado);
        $("#imagem_principal").val(tabelaClientes.imagem_principal);
    });
    new bootstrap.Modal(document.getElementById("ModalEditClientes")).show();
});

$("#ModalEditClientes").on("hidden.bs.modal", function () {
    $("#nome_edit").val("");
    $("#id_clientes_edit").val("");
});

$(".btn_edit_clientes").click(function () {
    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 8000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });

    var formData = new FormData($(".form_edit_clientes")[0]);

    $.ajax({
        headers: {
            "X-CSRF-Token": $('meta[name="csrf-token"]').attr("content"),
        },
        method: "POST",
        url: "/admin/clientes/atualizar",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        beforeSend: function () {},
        success: function (data) {
            if (data.success == true) {
                $("#tabelaClientes").DataTable().ajax.reload();

                Toast.fire({
                    icon: "success",
                    title: data.message,
                });

                $("#ModalEditClientes").modal("hide");
            } else {
                Toast.fire({
                    icon: "error",
                    title: data.message,
                });
            }
        },
        error: function (xhr) {
            message_erro_validate(xhr);
        },
        complete: function () {},
    });
});

// FUNÇÃO EXCLUIR CLIENTE

$("#tabelaClientes tbody").on("click", ".btn-excluir-clientes", function () {
    var row = $(this).closest("tr");
    var tabelaClientes = $("#tabelaClientes").DataTable().row(row).data();

    var id = tabelaClientes.id;

    Swal.fire({
        text: "Deseja excluir esse cliente? ",
        showCancelButton: true,
        confirmButtonText: "Sim",
        cancelButtonText: "Não",
        confirmButtonColor: "#1cbb8c",
        cancelButtonColor: "#ff3d60",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
            });

            $.ajax({
                method: "DELETE",
                url: "clientes/excluir",
                data: {
                    id: id,
                },
                beforeSend: function () {},
                success: function (data) {
                    if (data.response == true) {
                        const Toast = Swal.mixin({
                            toast: true,
                            position: "top-end",
                            showConfirmButton: false,
                            timer: 8000,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.onmouseenter = Swal.stopTimer;
                                toast.onmouseleave = Swal.resumeTimer;
                            },
                        });

                        $("#tabelaClientes").DataTable().ajax.reload();
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });

                        $("#ModalADDClientes").modal("hide");
                    }
                },
                error: function () {},
                complete: function () {},
            });
        }
    });
});

document.addEventListener("DOMContentLoaded", function() {
    // Função recursiva para percorrer todos os nós do body
    function limparNos(elemento) {
        elemento.childNodes.forEach(function(no) {
            // Se for nó de texto
            if (no.nodeType === Node.TEXT_NODE) {
                // Remove se for apenas ;, ;; ou espaços
                if (/^\s*;{1,2}\s*$/.test(no.textContent)) {
                    no.textContent = "";
                }
            } 
            // Se for nó de elemento, percorre recursivamente
            else if (no.nodeType === Node.ELEMENT_NODE) {
                limparNos(no);
            }
        });
    }

    limparNos(document.body);
});
//Funcionalidade de atualização em tempo real javascript
window.onload = function () {
    Echo.channel("laravel-crud-table").listen(".tabela.atualizada", (event) => {
        Livewire.dispatch("atualizar-total", { total: event.dados.total });

        if (window.Livewire) {
            $("#atualizar").text(event.dados.total);
            $("#tabelaClientes").DataTable().ajax.reload();
        }
    });
};
